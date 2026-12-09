<?php

namespace App\Providers;

use App\Models\Conversation;
use App\Models\Destination;
use App\Models\Package;
use App\Models\User;
use App\Observers\ConversationObserver;
use App\Observers\DestinationObserver;
use App\Observers\PackageObserver;
use App\Policies\Convo\ConversationPolicy;
use App\Policies\User\UserPolicy;
use App\Support\Authorizations\ManagementGates;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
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
        $this->getLimit('packages');
        $this->getLimit('countries', 120);
        $this->getLimit('tours');
        $this->getLimit('destinations');
        $this->getLimit('badges');
        $this->getObserver();
        $this->getPolicy();
    }



    private function getLimit(string $key, int $maxAttempts = 60)
    {
        RateLimiter::for($key, function (Request $request) use ($maxAttempts) {
            return Limit::perMinute($maxAttempts)
                ->by($request->ip());
        });
    }


    private function getObserver()
    {
        Destination::observe(DestinationObserver::class);
        Package::observe(PackageObserver::class);
        Conversation::observe(ConversationObserver::class);
    }


    private function getPolicy()
    {
        Gate::policy(Conversation::class, ConversationPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
