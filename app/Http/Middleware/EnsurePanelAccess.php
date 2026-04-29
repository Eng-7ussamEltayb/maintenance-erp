<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePanelAccess
{
    /**
     * منع الوصول المتبادل بين لوحة الإدارة ولوحة المهندس.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }



        $user = Auth::user();
        $routeName = $request->route()?->getName();

        $managerRoutePrefixes = [
            'manager.',
            'users.',
            'tasks.',
            'settings.',
            'attachments.',
            'work_areas.',
            'customers.',
            'sites.',
            'contracts.',
            'visits.',
        ];

        // أي مسار يبدأ بـ /manager مخصص للإدارة فقط
        if ($request->is('manager') || $request->is('manager/*')) {
            if ($user->role !== 'admin') {
                return redirect()->route('engineer.dashboard')
                    ->with('error', 'غير مصرح لك بالوصول إلى لوحة الإدارة.');
            }
        }

        // بعض صفحات الإدارة ليست تحت /manager لكنها تحمل أسماء مسارات إدارية
        if ($user->role !== 'admin' && $routeName) {
            foreach ($managerRoutePrefixes as $prefix) {
                if (str_starts_with($routeName, $prefix)) {
                    return redirect()->route('engineer.dashboard')
                        ->with('error', 'غير مصرح لك بالوصول إلى صفحات الإدارة.');
                }
            }

            if (in_array($routeName, ['dashboard', 'contact', 'manager.users', 'manager.tasks', 'manager.work_areas'], true)) {
                return redirect()->route('engineer.dashboard')
                    ->with('error', 'غير مصرح لك بالوصول إلى صفحات الإدارة.');
            }
        }

        // أي مسار يبدأ بـ /engineer مخصص للمهندس فقط
        if ($request->is('engineer') || $request->is('engineer/*')) {
            if ($user->role !== 'engineer') {
                return redirect('/manager/dashboard')
                    ->with('error', 'غير مصرح لك بالوصول إلى لوحة المهندس.');
            }
        }

        return $next($request);
    }
}
