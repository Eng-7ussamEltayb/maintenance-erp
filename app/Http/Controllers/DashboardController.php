<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\MapLocation;
use App\Models\Setting;
use App\Models\Site;
use App\Models\Task;
use App\Models\User;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $year = $now->year;

        // ── أساسيات ──────────────────────────────────────────────
        $customersCount  = Customer::count();
        $sitesCount      = Site::count();
        $totalVisits     = Visit::count();
        $activeContracts = Site::whereNotNull('contract_end')->where('contract_end', '>=', $now->format('Y-m-d'))->count();

        // ── العقود ────────────────────────────────────────────────
        $contractStats = [
            'new'      => Site::where('contract_start', '>', $now->copy()->subMonth())->count(),
            'active'   => Site::where('contract_end', '>', $now->copy()->addMonth())->count(),
            'expiring' => Site::whereBetween('contract_end', [$now->format('Y-m-d'), $now->copy()->addMonth()->format('Y-m-d')])->count(),
            'expired'  => Site::where('contract_end', '<', $now->format('Y-m-d'))->count(),
        ];

        // ── الزيارات القادمة ──────────────────────────────────────
        $upcomingVisits = Visit::with('site.customer')
            ->where('scheduled_date', '>=', $now->format('Y-m-d'))
            ->where('is_completed', false)
            ->orderBy('scheduled_date', 'asc')
            ->take(5)
            ->get();

        // ── بيانات الرسوم الشهرية ─────────────────────────────────
        $visitsData    = [];
        $contractsData = [];
        for ($m = 1; $m <= 12; $m++) {
            $visitsData[]    = Visit::whereMonth('scheduled_date', $m)->whereYear('scheduled_date', $year)->where('is_completed', true)->count();
            $contractsData[] = Site::whereMonth('contract_start', $m)->whereYear('contract_start', $year)->count();
        }

        // ── إحصائيات المهام ───────────────────────────────────────
        $taskStats = [
            'total'       => Task::count(),
            'done'        => Task::where('status', 'done')->count(),
            'progress'    => Task::where('status', 'progress')->count(),
            'pending'     => Task::where('status', 'pending')->count(),
            'urgent'      => Task::where('priority_level', 'urgent')->where('status', '!=', 'done')->count(),
            'this_month'  => Task::whereMonth('created_at', $now->month)->whereYear('created_at', $year)->count(),
            'done_month'  => Task::where('status', 'done')->whereMonth('completed_at', $now->month)->whereYear('completed_at', $year)->count(),
        ];

        // آخر 7 أيام - مهام مكتملة
        $weeklyTasksDone = [];
        $weeklyLabels    = [];
        for ($d = 6; $d >= 0; $d--) {
            $day = $now->copy()->subDays($d);
            $weeklyLabels[]    = $day->translatedFormat('D');
            $weeklyTasksDone[] = Task::where('status', 'done')
                ->whereDate('completed_at', $day->format('Y-m-d'))
                ->count();
        }

        // نسبة الإنجاز حسب المهندس (أفضل 5)
        $engineerStats = User::where('role', 'engineer')
            ->withCount([
                'tasks as tasks_total',
                'tasks as tasks_done' => fn($q) => $q->where('status', 'done'),
            ])
            ->orderByDesc('tasks_done')
            ->take(5)
            ->get(['id', 'name']);

        // آخر 5 مهام مكتملة
        $recentDoneTasks = Task::with(['engineer', 'site.customer'])
            ->where('status', 'done')
            ->orderByDesc('completed_at')
            ->take(5)
            ->get();

        // المهام العاجلة المفتوحة
        $urgentTasks = Task::with(['engineer', 'site.customer'])
            ->where('priority_level', 'urgent')
            ->where('status', '!=', 'done')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // ── تتبع المهندسين ────────────────────────────────────────
        $hasTrackingColumn  = Schema::hasColumn('settings', 'engineer_tracking_enabled');
        $settings           = Setting::first();
        $trackingEnabled    = $hasTrackingColumn && (bool) ($settings->engineer_tracking_enabled ?? false);
        $engineerTrackingData = $trackingEnabled ? $this->buildEngineerTrackingData() : [];
        $sitesMapData       = $this->buildSitesMapData();

        return view('manager.dashboard', compact(
            'customersCount', 'sitesCount', 'totalVisits', 'activeContracts',
            'contractStats', 'upcomingVisits', 'visitsData', 'contractsData',
            'taskStats', 'weeklyTasksDone', 'weeklyLabels',
            'engineerStats', 'recentDoneTasks', 'urgentTasks',
            'trackingEnabled', 'engineerTrackingData', 'sitesMapData'
        ));
    }

    public function engineersMap()
    {
        $hasTrackingColumn = Schema::hasColumn('settings', 'engineer_tracking_enabled');
        $settings = Setting::first();
        $trackingEnabled = $hasTrackingColumn && (bool) ($settings->engineer_tracking_enabled ?? false);
        $engineerTrackingData = $trackingEnabled ? $this->buildEngineerTrackingData() : [];
        $sitesMapData = $this->buildSitesMapData();

        return view('manager.engineers_map', compact('trackingEnabled', 'engineerTrackingData', 'sitesMapData'));
    }

    private function buildSitesMapData(): array
    {
        $sites = Site::with('customer')
            ->whereNotNull('google_maps_link')
            ->where('google_maps_link', '!=', '')
            ->get(['id', 'site_name', 'google_maps_link', 'customer_id', 'contract_end']);

        $result = [];
        foreach ($sites as $site) {
            $coords = $this->extractCoordsFromMapsLink($site->google_maps_link);
            if ($coords === null) continue;

            $now = Carbon::now();
            $contractEnd = $site->contract_end ? Carbon::parse($site->contract_end) : null;
            $contractStatus = 'active';
            if (!$contractEnd) {
                $contractStatus = 'unknown';
            } elseif ($contractEnd->lt($now)) {
                $contractStatus = 'expired';
            } elseif ($contractEnd->lt($now->copy()->addMonth())) {
                $contractStatus = 'expiring';
            }

            $result[] = [
                'id'              => $site->id,
                'key'             => 'site-'.$site->id,
                'name'            => $site->site_name,
                'customer'        => $site->customer?->name ?? '',
                'latitude'        => $coords[0],
                'longitude'       => $coords[1],
                'contract_status' => $contractStatus,
                'contract_end'    => $site->contract_end,
                'maps_link'       => $site->google_maps_link,
                'site_type'       => 'customer',
                'icon'            => 'pin',
            ];
        }

        if (Schema::hasTable('map_locations')) {
            $customLocations = MapLocation::query()
                ->orderBy('name')
                ->get(['id', 'name', 'icon', 'latitude', 'longitude', 'maps_link']);

            foreach ($customLocations as $location) {
                $result[] = [
                    'id'              => $location->id,
                    'key'             => 'custom-'.$location->id,
                    'name'            => $location->name,
                    'customer'        => 'موقع ثابت',
                    'latitude'        => (float) $location->latitude,
                    'longitude'       => (float) $location->longitude,
                    'contract_status' => 'custom',
                    'contract_end'    => null,
                    'maps_link'       => $location->maps_link ?: ('https://www.google.com/maps?q='.$location->latitude.','.$location->longitude),
                    'site_type'       => 'custom',
                    'icon'            => $location->icon ?: 'pin',
                ];
            }
        }

        return $result;
    }

    public function storeMapLocation(Request $request): JsonResponse
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        if (!Schema::hasTable('map_locations')) {
            return response()->json([
                'success' => false,
                'message' => 'جدول المواقع الثابتة غير موجود. نفّذ الترحيلات أولاً.',
            ], 422);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'icon' => ['required', 'string', 'in:pin,house,office,warehouse,camp,service'],
            'maps_link' => ['nullable', 'string', 'max:1500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $latitude = $data['latitude'] ?? null;
        $longitude = $data['longitude'] ?? null;

        if (($latitude === null || $longitude === null) && !empty($data['maps_link'])) {
            $coords = $this->extractCoordsFromMapsLink($data['maps_link']);
            if ($coords) {
                $latitude = $coords[0];
                $longitude = $coords[1];
            }
        }

        if ($latitude === null || $longitude === null) {
            return response()->json([
                'success' => false,
                'message' => 'تعذّر قراءة الإحداثيات من الرابط. الصق رابط خرائط Google يحتوي على lat,lng.',
            ], 422);
        }

        $mapsLink = !empty($data['maps_link']) ? $data['maps_link'] : ('https://www.google.com/maps?q='.$latitude.','.$longitude);

        $location = MapLocation::create([
            'name' => $data['name'],
            'icon' => $data['icon'],
            'latitude' => $latitude,
            'longitude' => $longitude,
            'maps_link' => $mapsLink,
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم حفظ الموقع بنجاح.',
            'location' => [
                'id' => $location->id,
                'key' => 'custom-'.$location->id,
                'name' => $location->name,
                'customer' => 'موقع ثابت',
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
                'contract_status' => 'custom',
                'contract_end' => null,
                'maps_link' => $location->maps_link,
                'site_type' => 'custom',
                'icon' => $location->icon,
            ],
        ]);
    }

    public function destroyMapLocation(int $location): JsonResponse
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        if (!Schema::hasTable('map_locations')) {
            return response()->json([
                'success' => false,
                'message' => 'جدول المواقع الثابتة غير موجود.',
            ], 422);
        }

        $model = MapLocation::query()->find($location);
        if (!$model) {
            return response()->json([
                'success' => false,
                'message' => 'الموقع غير موجود أو تم حذفه مسبقاً.',
            ], 404);
        }

        $model->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الموقع بنجاح.',
            'id' => $location,
        ]);
    }

    private function extractCoordsFromMapsLink(?string $url): ?array
    {
        if (!$url) return null;

        // @-lat,lng pattern (most common in share links)
        if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $m)) {
            return [(float)$m[1], (float)$m[2]];
        }
        // ?q=lat,lng or &q=lat,lng
        if (preg_match('/[?&]q=(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $m)) {
            return [(float)$m[1], (float)$m[2]];
        }
        // place/lat,lng
        if (preg_match('/place\/(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $m)) {
            return [(float)$m[1], (float)$m[2]];
        }
        // ll=lat,lng
        if (preg_match('/ll=(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $m)) {
            return [(float)$m[1], (float)$m[2]];
        }
        return null;
    }

    public function engineerLocations(Request $request): JsonResponse
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        $hasTrackingColumn = Schema::hasColumn('settings', 'engineer_tracking_enabled');
        $settings = Setting::first();
        if (!$hasTrackingColumn || !(bool) ($settings->engineer_tracking_enabled ?? false)) {
            return response()->json([
                'success' => true,
                'tracking_enabled' => false,
                'engineers' => [],
            ]);
        }

        return response()->json([
            'success' => true,
            'tracking_enabled' => true,
            'engineers' => $this->buildEngineerTrackingData(),
        ]);
    }

    private function buildEngineerTrackingData(): array
    {
        if (!Schema::hasColumns('users', ['last_latitude', 'last_longitude', 'last_location_at', 'last_location_status'])) {
            return [];
        }

        $engineers = User::query()
            ->where('role', 'engineer')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'phone',
                'last_latitude',
                'last_longitude',
                'last_location_at',
                'last_location_status',
            ]);

        return $engineers->map(function (User $engineer) {
            $lastAt = $engineer->last_location_at;
            $status = $engineer->last_location_status ?: 'unknown';

            if ($status === 'active' && $lastAt && Carbon::parse($lastAt)->lt(now()->subMinutes(10))) {
                $status = 'stale';
            }

            return [
                'id' => $engineer->id,
                'name' => $engineer->name,
                'phone' => $engineer->phone,
                'latitude' => $engineer->last_latitude !== null ? (float) $engineer->last_latitude : null,
                'longitude' => $engineer->last_longitude !== null ? (float) $engineer->last_longitude : null,
                'last_location_at' => $lastAt ? Carbon::parse($lastAt)->toDateTimeString() : null,
                'last_location_human' => $lastAt ? Carbon::parse($lastAt)->diffForHumans() : 'لا يوجد تحديث',
                'status' => $status,
            ];
        })->values()->all();
    }
}
