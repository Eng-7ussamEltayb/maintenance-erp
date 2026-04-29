<?php

namespace App\Http\Controllers;

use App\Models\ActivationCode;
use App\Models\ActivationLicense;
use App\Models\Owner;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivationController extends Controller
{
    public function show()
    {
        $activeLicense = ActivationLicense::where('is_active', true)
            ->where('expires_at', '>', now())
            ->with('code')
            ->latest('expires_at')
            ->first();

        // عند وجود ترخيص نشط: لا نسمح بعرض صفحة التفعيل
        if ($activeLicense) {
            if (Auth::check()) {
                if (Auth::user()->role === 'engineer') {
                    return redirect()->route('engineer.dashboard')
                        ->with('success', 'الترخيص نشط بالفعل.');
                }

                return redirect('/manager/dashboard')
                    ->with('success', 'الترخيص نشط بالفعل.');
            }

            return redirect()->route('login')
                ->with('success', 'الترخيص نشط بالفعل. يمكنك تسجيل الدخول مباشرة.');
        }

        $settings = Setting::first();
        $owner = Owner::query()->first();

        return view('activation', compact('settings', 'owner', 'activeLicense'));
    }

    public function activate(Request $request)
    {
        $alreadyActive = ActivationLicense::where('is_active', true)
            ->where('expires_at', '>', now())
            ->first();

        if ($alreadyActive) {
            if (Auth::check() && Auth::user()->role === 'engineer') {
                return redirect()->route('engineer.dashboard')->with('success', 'الترخيص نشط بالفعل.');
            }

            if (Auth::check()) {
                return redirect('/manager/dashboard')->with('success', 'الترخيص نشط بالفعل.');
            }

            return redirect()->route('login')->with('success', 'الترخيص نشط بالفعل. يمكنك تسجيل الدخول مباشرة.');
        }

        $request->validate([
            'code' => 'required|string',
        ], [
            'code.required' => 'الكود مطلوب',
            'code.string' => 'الكود يجب أن يكون نصاً',
        ]);

        $code = strtoupper(trim($request->code));

        // البحث عن الكود
        $activationCode = ActivationCode::where('code', $code)->first();

        if (!$activationCode) {
            return back()->withErrors(['code' => 'الكود غير صحيح أو غير موجود']);
        }

        if ($activationCode->is_used) {
            return back()->withErrors(['code' => 'هذا الكود مستخدم مسبقاً ولا يمكن إعادة تفعيله.']);
        }

        ActivationLicense::where('is_active', true)->update(['is_active' => false]);

        // تفعيل الكود
        $now = now();
        $expiresAt = $now->copy()->addDays($activationCode->days_valid);

        ActivationLicense::create([
            'code_id' => $activationCode->id,
            'activated_at' => $now,
            'expires_at' => $expiresAt,
            'is_active' => true,
        ]);

        // تحديث حالة الكود
        $activationCode->update(['is_used' => true]);

        $successMessage = 'تم التفعيل بنجاح! الموقع مفعل حتى ' . $expiresAt->format('Y-m-d H:i:s');

        if (Auth::check()) {
            if (Auth::user()->role === 'engineer') {
                return redirect()->route('engineer.dashboard')->with('success', $successMessage);
            }

            return redirect('/manager/dashboard')->with('success', $successMessage);
        }

        return redirect()->route('login')->with('success', $successMessage);
    }

    public function check()
    {
        $activeLicense = ActivationLicense::where('is_active', true)
            ->where('expires_at', '>', now())
            ->with('code')
            ->first();

        if ($activeLicense) {
            $daysRemaining = $activeLicense->daysRemaining();
            return response()->json([
                'is_active' => true,
                'days_remaining' => $daysRemaining,
                'expires_at' => $activeLicense->expires_at->format('Y-m-d H:i:s'),
                'message' => "الموقع مفعل - {$daysRemaining} يوم متبقي",
            ]);
        }

        return response()->json([
            'is_active' => false,
            'message' => 'الموقع يتطلب تفعيل',
        ]);
    }
}
