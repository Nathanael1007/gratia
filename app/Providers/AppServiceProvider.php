<?php

namespace App\Providers;

use App\Models\Achievement;
use App\Models\ContactPerson;
use App\Models\GalleryItem;
use App\Models\OrgMember;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Models\User;
use App\Observers\AdminActivityObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([
            Achievement::class,
            GalleryItem::class,
            Profile::class,
            OrgMember::class,
            ContactPerson::class,
            SiteSetting::class,
            User::class,
        ] as $model) {
            $model::observe(AdminActivityObserver::class);
        }
    }
}
