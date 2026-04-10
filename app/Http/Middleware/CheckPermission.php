<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $permission)
    {
        if (!auth()->check()) {
            return redirect()->route('login.form')
                ->with('error', 'Please login first');
        }

        if (!auth()->user()->hasPermission($permission)) {

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission'
                ], 403);
            }

            return redirect()->back()
                ->with('error', 'You do not have permission to access this page');
        }

        return $next($request);
    }
}
