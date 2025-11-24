<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\VarDumper\VarDumper;
use App\Models\Message;
use App\Models\Article;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        //
        \Carbon\Carbon::setLocale(app()->getLocale());

        // Voir la page des magasins
        Gate::define('magasins.view', function (User $user) {
            return in_array($user->role, ['admin', 'comptable'], true);
        });

    // Gérer les stocks/mouvements côté magasins
    Gate::define('magasins.manage', function (User $user) {
        return $user->role === 'comptable';
    });

        View::composer('layouts.app_modern', function($view) {
            // ----- 1) Messages non lus -----
            $unreadMessagesCount = 0;
            $latestUnreadMessages = collect();

            if (auth()->check()) {
                $user = auth()->user();

                $unreadQuery = Message::where('destinataire_id', $user->id)
                    ->whereNull('lu_at')
                    ->orderByDesc('created_at');

                $unreadMessagesCount = $unreadQuery->count();
                $latestUnreadMessages = $unreadQuery->limit(5)->get();
            }

            // ----- 2) Articles vieux de plus de 10 mois -----
            $oldArticlesCount = 0;
            $oldArticlesPreview = collect();

            $limitDate = now()->subMonths(10);

            $oldArticlesQuery = Article::whereDate('created_at', '<=', $limitDate)
                ->where(function($q) {
                    $q->where('stock_initial', '>', 0)
                        ->orWhereNull('stock_initial');
                });

            $oldArticlesCount   = $oldArticlesQuery->count();
            $oldArticlesPreview = $oldArticlesQuery->limit(5)->get();

            if (app()->environment(['local', 'development'])) {
                VarDumper::setHandler(function () { /* no-op */ });
            }

            // Partager avec la vue layout
            $view->with([
                'unreadMessagesCount' => $unreadMessagesCount,
                'latestUnreadMessages'=> $latestUnreadMessages,
                'oldArticlesCount'    => $oldArticlesCount,
                'oldArticlesPreview'  => $oldArticlesPreview,
            ]);
        });
    }
}
