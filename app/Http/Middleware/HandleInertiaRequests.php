<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\Roles;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $user,
            ],
            'can' => [
                'manageSchools' => $user instanceof User && $user->hasRole(Roles::DIVISION_ADMIN),
                'manageUsers' => $user instanceof User && $user->hasRole(Roles::DIVISION_ADMIN),
                'teacher' => $user instanceof User && $user->hasRole(Roles::TEACHER),
                'filterClusters' => $user instanceof User && $user->seesEverySchool(),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
