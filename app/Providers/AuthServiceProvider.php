<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Employe;
use App\Policies\EmployePolicy;
use APP\Policies\MouvementPolicy;
use App\Models\Mouvement;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
        Mouvement::class => MouvementPolicy::class,
        Message::class => MessagePolicy::class,
        Employe::class => EmployePolicy::class,
        Vente::class => VentePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        //
        Gate::define('manage-users', function ($user) {
            return $user->role === 'admin';
        });
    }
}
