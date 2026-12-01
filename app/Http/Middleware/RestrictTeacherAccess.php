<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\Roles;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestrictTeacherAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && $user->hasRole(Roles::TEACHER)) {
            abort_unless(in_array($request->route()?->getName(), Roles::TEACHER_ROUTES, true), 403);
        }

        return $next($request);
    }
}
