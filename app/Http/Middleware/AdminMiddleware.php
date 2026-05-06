<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // لو المستخدم مسجل دخول ودوره "أدمن" .. عّديه
        if (Auth::check() && Auth::user()->role == 'admin') {
            return $next($request);
        }

        // لو مش أدمن، اطرده لصفحة الهوم وقوله معلش مخلصتش
        return redirect('/')->with('error', 'عفواً، هذه الصفحة للمديرين فقط.');
    }
}