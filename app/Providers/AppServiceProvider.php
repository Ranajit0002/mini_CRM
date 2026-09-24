<?php

namespace App\Providers;

use App\Models\FollowUp;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                $pendingQuery = FollowUp::where('status', 'pending');

                if (optional($user)->role !== 'admin') {
                    $pendingQuery->where('user_id', $user->id);
                }

                $view->with('globalPendingFollowUpsCount', $pendingQuery->count());
            }
        });
    }
}