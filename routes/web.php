<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MouvementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\BoutiqueController;
use App\Http\Controllers\MagasinController;
use App\Http\Controllers\PasswordForceController;
use App\Http\Controllers\PDFExportController;
use App\Http\Controllers\ExcelExportController;
use App\Http\Controllers\RegisterRoleController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\InventaireController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\ComptableVenteController;
use App\Http\Controllers\ComptableSecondaireController;
use App\Http\Controllers\ComptablePilotageController;
use App\Http\Controllers\BoutiqueManagementController;
use App\Http\Controllers\StocksController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/register', [RegisterRoleController::class,'show'])
    ->name('register');
Route::post('/register', [RegisterRoleController::class,'store'])
    ->name('register.store');

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.update');
});

Route::middleware('auth')->group(function () {
    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');  //Vue Blade
    Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data'); // JSON
    Route::get('/dashboard/metrics', [DashboardController::class, 'metrics'])->name('dashboard.metrics'); // JSON pour l’auto-refresh
    
    Route::get('/email/verify', [EmailVerificationPromptController::class, '__invoke'])
        ->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
        
    Route::get('/comptabilite', [DashboardController::class,'comptableDashboard'])
        ->name('compta.dashboard');

    // Lecture (ok pour comptable) liste des mouvements
    Route::get('/mouvements', [MouvementController::class,'index'])
        ->name('mouvements.index');

    Route::get('/mouvements/create', [MouvementController::class,'createRouter'])
    ->name('mouvements.create');

    // Pages spécifiques
    Route::get('/mouvements/create/admin',      [MouvementController::class,'createAdmin'])
        ->middleware('can:create,App\Models\Mouvement')
        ->name('mouvements.create_admin');

    Route::get('/mouvements/create/comptable',  [MouvementController::class,'createComptable'])
        ->middleware('role:comptable') // lecture / formulaire dédié, pas de store si tu interdis
        ->name('mouvements.create_comptable');

    Route::get('/mouvements/create/employe',    [MouvementController::class,'create'])
        ->middleware('can:create,App\Models\Mouvement')
        ->name('mouvements.create_employe');

    // Enregistrements
    Route::post('/mouvements',                  [MouvementController::class,'store'])
        ->middleware('can:create,App\Models\Mouvement')
        ->name('mouvements.store');
    Route::post('/mouvements/admin',            [MouvementController::class,'storeAdmin'])
        ->middleware('can:create,App\Models\Mouvement')
        ->name('mouvements.store_admin');
    Route::post('/mouvements/comptable',        [MouvementController::class,'storeComptable'])
        ->middleware('role:comptable')
        ->name('mouvements.store_comptable');

    // Édition / Suppression (admin seulement)
    Route::get('/mouvements/{mouvement}/edit', [MouvementController::class,'edit'])
        ->middleware('can:update,mouvement')
        ->name('mouvements.edit');
    Route::put('/mouvements/{mouvement}', [MouvementController::class,'update'])
        ->middleware('can:update,mouvement')
        ->name('mouvements.update');
    Route::delete('/mouvements/{mouvement}',   [MouvementController::class,'destroy'])
        ->middleware('can:delete,mouvement')
        ->name('mouvements.destroy');

    Route::delete('/mouvements/{mouvement}', [MouvementController::class,'destroy'])
        ->middleware('can:delete,mouvement')
        ->name('mouvements.destroy');


    // Exports/impressions
    Route::get('/mouvements/export/pdf',   [PDFExportController::class,'mouvements'])
        ->middleware('can:export,App\Models\Mouvement')
        ->name('mouvements.export.pdf');

    Route::get('/mouvements/export/excel', [ExcelExportController::class,'mouvements'])
        ->middleware('can:export,App\Models\Mouvement')
        ->name('mouvements.export.excel');

    Route::get('/mouvements/print', [MouvementController::class,'print'])
        ->middleware('can:export,App\Models\Mouvement')
        ->name('mouvements.print');

    Route::get('/inventaires', [InventaireController::class, 'index'])
        ->name('inventaires.index');
    Route::resource('inventaires', InventaireController::class)
        ->only(['index','create','store','show','edit','update']);

    // Vue pour les articles
    Route::get('/articles',  [ArticleController::class,  'index'])->name('articles.index');
    Route::resource('articles',  ArticleController::class)->except(['show']);
    // Vue pour les employés 
    Route::get('/employes',  [EmployeController::class, 'index'])->name('employes.index');
    Route::resource('employes',  EmployeController::class)->except(['show']);
    // Vue pour les boutiques
    Route::get('/boutiques', [BoutiqueController::class,'index'])->name('boutiques.index');
    Route::resource('boutiques', BoutiqueController::class)->except(['show']);
    // Magasins CRUD
    Route::resource('magasins', MagasinController::class)->except(['show']);
    // Forcer le changement de mot de passe
    Route::get('/mot-de-passe/changer-obligatoire', [PasswordForceController::class,'showForm'])
        ->name('password.force.form')
        ->middleware('auth');
    Route::post('/mot-de-passe/changer-obligatoire', [PasswordForceController::class,'update'])
        ->name('password.force.update')
        ->middleware('auth');
    // Exports (réutilisent les filtres passés en query string)
    Route::get('/mouvements/export/pdf',   [PDFExportController::class,   'mouvements'])
        ->name('mouvements.export.pdf');
    Route::get('/mouvements/export/excel', [ExcelExportController::class, 'mouvements'])
        ->name('mouvements.export.excel');

    // Version imprimable (HTML)
    Route::get('/mouvements/print', [MouvementController::class, 'print'])
        ->name('mouvements.print');

    Route::resource('mouvements', MouvementController::class)->except(['show']);

    // MessagesRoute
    Route::get('/messages',             [MessageController::class, 'index'])
        ->name('messages.index');
    Route::get('/messages/nouveau',  [MessageController::class, 'create'])
        ->name('messages.create');
    Route::post('/messages',         [MessageController::class, 'store'])
        ->name('messages.store');
    Route::get('/messages/{message}',[MessageController::class, 'show'])
        ->name('messages.show');
    Route::delete('/messages/{message}',[MessageController::class,'destroy'])
        ->name('messages.destroy');

    // Ventes (admin + employé)
    Route::resource('ventes', VenteController::class)->only(['index','create','store','show']);
    Route::get('/ventes/{vente}/print', [VenteController::class,'print'])
        ->name('ventes.print');

    // Espace comptable (lecture seule multi-boutiques)
    Route::get('comptable/ventes', [ComptableVenteController::class,'index'])
        ->name('comptable.ventes.index')
        ->middleware('role:comptable'); // ton RoleMiddleware

    Route::get('/role',  [RoleController::class, 'edit'])->name('role.edit')->middleware('role:admin');
    Route::post('/role', [RoleController::class, 'update'])->name('role.update')->middleware('role:admin');
    Route::post('/role/clear', [\App\Http\Controllers\RoleController::class, 'clear'])->name('role.clear')->middleware('role:admin');
    
    Route::get('/profil', [ProfileController::class, 'show'])->name('profil.show');
    Route::post('/profil/avatar', [ProfileController::class, 'updateAvatar'])->name('profil.avatar.update');
    Route::get('/preferences', [ProfileController::class, 'preferences'])->name('profil.preferences');
    Route::post('/preferences', [ProfileController::class, 'updatePreferences'])->name('profil.preferences.update');
});

Route::get('/comptable-secondaire/suivi', [ComptableSecondaireController::class,'index'])
    ->middleware('role:comptable_secondaire')
    ->name('compta2.suivi');
Route::get('/comptable/pilotage', [ComptablePilotageController::class,'index'])
    ->middleware('role:comptable')
    ->name('comptable.pilotage');

Route::get('/export', function () {
    return view('export');
})->middleware('auth')->name('export');

// Si tes routes d'auth génèrent /register, on les neutralise :
Route::match(['get','post'], '/register', function () {
    abort(403, 'Création de compte désactivée. Contactez l’administrateur.');
})->name('register');

Route::get('/search', [SearchController::class, 'index'])->name('search.index');
Route::get('/search/json', [SearchController::class, 'json'])->name('search.json');


// Employé : sa boutique (lecture)
Route::get('/ma-boutique', [BoutiqueController::class,'mine'])
    ->name('boutiques.mine')
    ->middleware('auth');

// Comptable : classement employés (lecture seule)
Route::get('/employes/ranking', [EmployeController::class,'ranking'])
    ->name('employes.ranking')
    ->middleware(['auth']); // policy interne limite aux comptables

// Gestion Boutiques (déjà en place) : index + show (Lecture); actions d’édition seulement pour admin
Route::prefix('management/boutiques')->name('mgmt.boutiques.')
    ->middleware('auth')->group(function () {
        Route::get('/', [MgmtBoutiqueController::class,'index'])->name('index');
        Route::get('{boutique}', [MgmtBoutiqueController::class,'show'])->name('show');
        // pas de create/store ici
    });


// Admin uniquement
Route::middleware(['auth','force.password', 'role:admin'])->group(function () {
    Route::resource('articles',  ArticleController::class)->except(['show']);
    Route::resource('boutiques', BoutiqueController::class)->except(['show']);
    Route::resource('magasins',  MagasinController::class)->except(['show']);
    // L’admin gère les employés (création compte incluse)
    Route::resource('employes',  EmployeController::class)->except(['show']);

    // Mouvements (tout voir / créer)
    Route::get('/mouvements',               [MouvementController::class, 'index'])
        ->name('mouvements.index');
    Route::get('/mouvements/create',        [MouvementController::class, 'createAdmin'])
        ->name('mouvements.create');
    Route::post('/mouvements',              [MouvementController::class, 'storeAdmin'])
        ->name('mouvements.store');
    Route::get('/mouvements/{mouvement}/edit', [MouvementController::class, 'edit'])
        ->middleware('can:update,mouvement')
        ->name('mouvements.edit');
    Route::put('/mouvements/{mouvement}',      [MouvementController::class, 'update'])
        ->middleware('can:update,mouvement')
        ->name('mouvements.update');
    Route::delete('/mouvements/{mouvement}',   [MouvementController::class, 'destroy'])
        ->middleware('can:delete,mouvement')
        ->name('mouvements.destroy');
    // ... autres routes admin (destroy, etc.)
});

// Espace employé
Route::middleware(['auth','force.password', 'role:employe'])->group(function () 
{
    // L’employé ne voit que SES mouvements
    Route::get('/mes-mouvements',        [MouvementController::class, 'index'])
        ->name('employe.mouvements');
    Route::get('/mes-mouvements/nouveau',[MouvementController::class, 'create'])
        ->name('employe.mouvements.create');
    Route::post('/mes-mouvements',       [MouvementController::class, 'store'])
        ->name('employe.mouvements.store');

    // Sa boutique d’affectation
    Route::get('/ma-boutique', function () {
        $emp = auth()->user()->employe;
        return view('employes.ma-boutique', [
            'employe'=>$emp, 
            'boutique'=>optional($emp)->boutique,
        ]);
    })->name('employe.boutique');
});

// Ex. multi-rôles
Route::get('/rapports', fn() => 'ok')->middleware('role:admin,employe');

// COMPTABLE
Route::middleware(['auth','force.password','role:comptable'])->group(function () {
    Route::get('/compta/mouvements',             [MouvementController::class,'index'])->name('comptable.mouvements');
    Route::get('/compta/mouvements/nouveau',     [MouvementController::class,'createComptable'])->name('comptable.mouvements.create');
    Route::post('/compta/mouvements',            [MouvementController::class,'storeComptable'])->name('comptable.mouvements.store');
});

Route::middleware(['auth','role:admin,comptable'])->group(function () {
    Route::resource('ventes', VenteController::class)->except(['destroy']); 
    // ...
    Route::get('/inventaires', [InventaireController::class, 'index'])
        ->name('inventaires.index');
    Route::prefix('management/boutiques')->name('mgmt.boutiques.')->group(function () {
        Route::get('/', [BoutiqueManagementController::class,'index'])->name('index');
        Route::get('/{boutique}', [BoutiqueManagementController::class,'show'])->name('show');

        // Sous-panneau (onglets) côté comptable : mouvements / articles / ventes
        Route::get('/{boutique}/mouvements', [BoutiqueManagementController::class,'tabMouvements'])->name('tab.mouvements');
        Route::get('/{boutique}/articles',   [BoutiqueManagementController::class,'tabArticles'])->name('tab.articles');
        Route::get('/{boutique}/ventes',     [BoutiqueManagementController::class,'tabVentes'])->name('tab.ventes');

        Route::get('/magasins',            [MagasinController::class, 'index'])->name('magasins.index');
        Route::get('/magasins/{magasin}',  [MagasinController::class, 'show'])->name('magasins.show');
    });
});

// Stocks (Comptable)
Route::middleware(['auth','role:comptable'])->group(function () {
    Route::resource('stocks', StocksController::class)->only(['index','create','store']);
    // Endpoint AJAX : articles par magasin (pour les formulaires de mouvements)
    Route::get('/api/magasins/{magasin}/articles', [StocksController::class,'articlesByMagasin'])
        ->name('api.magasin.articles');
    Route::get('/magasins/create',            [MagasinController::class, 'create'])
        ->name('magasins.create');
    Route::post('/magasins',                   [MagasinController::class, 'store'])
        ->name('magasins.store');
    Route::get('/magasins/{magasin}/edit',     [MagasinController::class, 'edit'])
        ->name('magasins.edit');
    Route::put('/magasins/{magasin}',          [MagasinController::class, 'update'])
        ->name('magasins.update');
    Route::delete('/magasins/{magasin}',       [MagasinController::class, 'destroy'])
        ->name('magasins.destroy');

    // exemples d’actions “stock” pilotées par le comptable :
    Route::post('/magasins/{magasin}/entrees',  [MagasinController::class, 'entree'])
        ->name('magasins.entree');
    Route::post('/magasins/{magasin}/sorties',  [MagasinController::class, 'sortie'])
        ->name('magasins.sortie');
    Route::post('/magasins/{magasin}/transfer', [MagasinController::class, 'transfer'])
        ->name('magasins.transfer');
    Route::post('/magasins/stocks',  [MagasinController::class, 'storeStock'])->name('magasins.stocks.store');
    Route::post('/magasins/mouvts',  [MagasinController::class, 'storeMouvement'])->name('magasins.mouvements.store');
});

// Employé (vendeur) + Admin + Comptable : Mouvements simples, Messages, etc.
Route::middleware(['auth','role:admin,comptable,employe'])->group(function () {
    Route::resource('mouvements', MouvementController::class)->only(['index','create','store']);
    Route::get('/messages', [MessageController::class,'index'])->name('messages.index');
    // ...
});

// Accès générique (tous rôles connectés)
Route::middleware(['auth','role:admin,comptable,employe,directeur'])->group(function () {
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
});


Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('/login');
})->name('logout');

Route::middleware(['auth','ensure.primary.boutique'])->group(function () {
    // routes admin : dashboard, articles, boutiques (sauf create/store), etc.
});

Route::middleware(['auth','can:manage-users'])->group(function () {
    Route::patch('/admin/users/{user}/role', [\App\Http\Controllers\Admin\UserRoleController::class,'update'])
        ->name('admin.users.role.update');
});

Route::get('/role', [RoleController::class, 'edit'])->name('role.edit');

// routes/web.php (dans le groupe auth)
Route::get('/ventes/export/pdf',   [VenteController::class,'exportPdf'])->name('ventes.export.pdf');
Route::get('/ventes/export/excel', [VenteController::class,'exportExcel'])->name('ventes.export.excel');
Route::get('/ventes/{vente}/print',[VenteController::class,'print'])->name('ventes.print');



require __DIR__.'/auth.php';

