<?php

namespace App\Providers;

use App\Http\Controllers\ContactInfoController;
use App\Models\Contact_info;
use App\Models\Project;
use App\Models\Section;
use App\Models\Service;
use App\Models\Settings;
use App\Models\User;
use App\Policies\ContactInfoPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\SectionPolicy;
use App\Policies\ServicePolicy;
use App\Policies\SettingPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;


class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        
    }
    protected $policies = [
        User::class => UserPolicy::class,
        Settings::class => SettingPolicy::class,
        Section::class => SectionPolicy::class,
        Service::class => ServicePolicy::class,
        Contact_info::class => ContactInfoPolicy::class,
        Project::class => ProjectPolicy::class,
    ];
    

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
