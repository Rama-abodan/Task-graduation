<?php

namespace App\Providers;

use App\Models\Section;
use App\Models\Settings;
use App\Models\User;
use App\Policies\PortfolioPolicy;
use App\Policies\SectionPolicy;
use App\Policies\SettingPolicy;
use App\Policies\UserPolicy;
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
        
    }
}
