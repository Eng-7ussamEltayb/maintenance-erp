<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use App\Models\UpgradeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class UpgradeController extends Controller
{
    public function index()
    {
        $owner = Owner::first() ?? new Owner();
        $requests = Schema::hasTable('upgrade_requests')
            ? UpgradeRequest::with('user')->latest()->take(20)->get()
            : collect();

        return view('manager.upgrade', compact('owner', 'requests'));
    }

    public function requestUpgrade(Request $request)
    {
        $requestType = $request->input('request_type', 'service');

        if (!Schema::hasTable('upgrade_requests')) {
            return back()->with('error', 'جدول الطلبات غير موجود بعد. يرجى تشغيل التحديث المطلوب أولاً.');
        }

        if ($requestType === 'improvement') {
            $validated = $request->validate([
                'message' => 'required|string|max:5000',
            ], [
                'message.required' => 'يرجى كتابة طلب التحسين أولاً.',
            ]);

            UpgradeRequest::create([
                'user_id' => auth()->id(),
                'request_type' => 'improvement',
                'message' => $validated['message'],
                'status' => 'new',
            ]);

            return back()->with('success', 'تم حفظ طلب التحسين  بنجاح.');
        }

        $validated = $request->validate([
            'plan_name' => 'required|string|max:120',
            'plan_price' => 'required|string|max:120',
        ], [
            'plan_name.required' => 'يرجى اختيار الباقة أولاً.',
        ]);

        UpgradeRequest::create([
            'user_id' => auth()->id(),
            'request_type' => 'service',
            'plan_name' => $validated['plan_name'],
            'plan_price' => $validated['plan_price'],
            'status' => 'new',
        ]);

        return back()->with('success', 'تم حفظ طلب الخدمة  بنجاح.');
    }
}
