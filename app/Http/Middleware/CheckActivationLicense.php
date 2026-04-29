<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ActivationLicense;

class CheckActivationLicense
{
    public function handle(Request $request, Closure $next)
    {
        // تخطي التحقق للمسارات المحددة
        $skipPaths = [
            'activation',
            'activation/check',
        ];

        foreach ($skipPaths as $path) {
            if ($request->is($path) || $request->is($path . '*')) {
                return $next($request);
            }
        }

        // تحقق من وجود ترخيص نشط وغير منتهي الصلاحية
        $activeLicense = ActivationLicense::where('is_active', true)
            ->where('expires_at', '>', now())
            ->first();

        if (!$activeLicense) {
            // إعادة التوجيه لصفحة التفعيل
            return redirect('/activation')->with('error', 'الموقع يتطلب تفعيل. يرجى إدخال كود التفعيل.');
        }

        return $next($request);
    }
}
