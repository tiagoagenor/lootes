<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\Project;
use App\Models\Lot;
use App\Models\Broker;
use App\Models\Sale;
use App\Policies\CompanyPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\LotPolicy;
use App\Policies\BrokerPolicy;
use App\Policies\SalePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Company::class => CompanyPolicy::class,
        Project::class => ProjectPolicy::class,
        Lot::class => LotPolicy::class,
        Broker::class => BrokerPolicy::class,
        Sale::class => SalePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        //
    }
}
