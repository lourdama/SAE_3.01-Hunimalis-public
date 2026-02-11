<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfessionnelController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\PosteController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\PrestationController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ProValidationController;
use App\Http\Controllers\AdminValidationController;
use App\Http\Controllers\ServiceClienteleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\Client\SearchController;
use App\Http\Controllers\PlanningEtablissementController;
use App\Http\Controllers\PlanningEmployeController;
use App\Http\Controllers\VitrineController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BiController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\Client\EtablissementController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\CodePromoController;
use App\Http\Controllers\Client\MesAnimauxController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\SecretaireCommandeController;
use App\Http\Controllers\SecretaireProduitController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\SecretaireRgpdController;
use App\Http\Controllers\Client\GuideController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\ProSecurityController;
use App\Http\Controllers\DpoController;


Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');

Route::get('/', function () {
    return view('welcome'); })->name('welcome');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/mfa', [AuthController::class, 'showMfaForm'])->name('mfa.form');
Route::post('/mfa', [AuthController::class, 'verifyMfa'])->name('mfa.verify');
Route::post('/mfa/resend', [AuthController::class, 'resendMfa'])->name('mfa.resend');

Route::get('/client/login', [AuthController::class, 'showClientLoginForm'])->name('client.login');
Route::post('/client/login', [AuthController::class, 'clientLogin'])->name('client.login.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/inscription-pro', [ProfessionnelController::class, 'create'])->name('professionnel.create');
Route::post('/inscription-pro', [ProfessionnelController::class, 'store'])->name('professionnel.store');

// GROUPE ADMIN / PRO (auth:web)
Route::middleware(['auth:web'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pro/validation', [ProValidationController::class, 'create'])->name('pro.validation.rendezvous.create');
    Route::post('/pro/validation', [ProValidationController::class, 'store'])->name('pro.validation.rendezvous.store');
    Route::resource('employes', EmployeController::class);
    Route::resource('postes', PosteController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('animaux', AnimalController::class);
    Route::get('/clients/{idclient}/animaux/create', [AnimalController::class, 'createForClient'])->name('clients.animaux.create');
    Route::post('/clients/{idclient}/animaux', [AnimalController::class, 'store'])->name('clients.animaux.store');
    Route::resource('prestations', PrestationController::class);
    Route::resource('produits', ProduitController::class);
    Route::get('/planning', [PlanningEtablissementController::class, 'index'])->name('planning.index');
    Route::get('/planning/edit', [PlanningEtablissementController::class, 'edit'])->name('planning.edit');
    Route::post('/planning', [PlanningEtablissementController::class, 'update'])->name('planning.update');
    Route::get('/employes/{id}/planning', [PlanningEmployeController::class, 'edit'])->name('employes.planning.edit');
    Route::post('/employes/{id}/planning', [PlanningEmployeController::class, 'update'])->name('employes.planning.update');
    Route::get('/dpo/anonymisation', [DpoController::class, 'index'])->name('dpo.index');
    Route::post('/dpo/anonymisation', [DpoController::class, 'store'])->name('dpo.anonymize');

    Route::resource('categories', CategoryController::class);

    Route::get('/agenda', [AgendaController::class, 'index'])->name('pro.agenda.index');
    Route::post('/agenda', [AgendaController::class, 'store'])->name('pro.agenda.store');
    Route::put('/agenda/update-reservation', [AgendaController::class, 'updateReservation'])->name('pro.agenda.update');
    Route::get('/pro/agenda/client/{id}/animaux', [AgendaController::class, 'getAnimaux']);

    Route::get('/alertes/par-race', [AnimalController::class, 'alertRaceForm'])->name('pro.alertes.race.form');
    Route::post('/alertes/preview', [AnimalController::class, 'previewAlert'])->name('pro.alertes.preview');
    Route::post('/alertes/send', [AnimalController::class, 'sendAlert'])->name('pro.alertes.send');
    Route::get('/animaux/races-autocomplete', [AnimalController::class, 'autocompleteRace'])->name('animaux.races.autocomplete');
    Route::resource('codespromo', CodePromoController::class);
    Route::get('/pro/securite', [ProSecurityController::class, 'edit'])
        ->name('pro.security.edit');

    Route::post('/pro/securite', [ProSecurityController::class, 'update'])
        ->name('pro.security.update');

    Route::post('/pro/securite/phone/send', [ProSecurityController::class, 'sendPhoneCode'])
        ->name('pro.security.phone.send');

    Route::post('/pro/securite/phone/verify', [ProSecurityController::class, 'verifyPhoneCode'])
        ->name('pro.security.phone.verify');
});

// GROUPE SECRÉTAIRE (auth:employe)
Route::middleware(['auth:employe'])->prefix('secretaire')->name('secretaire.')->group(function () {
    Route::get('/', [AgendaController::class, 'index'])->name('dashboard');
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda');
    Route::post('/agenda', [AgendaController::class, 'store'])->name('agenda.store');

    Route::put('/agenda/update-reservation', [AgendaController::class, 'updateReservation'])->name('agenda.update');
    Route::get('/agenda/client/{id}/animaux', [AgendaController::class, 'getAnimaux']);

    Route::get('/commandes', [SecretaireCommandeController::class, 'index'])->name('commandes.index');
    Route::get('/commandes/create', [SecretaireCommandeController::class, 'create'])->name('commandes.create');
    Route::post('/commandes', [SecretaireCommandeController::class, 'store'])->name('commandes.store');
    Route::get('/commandes/{id}', [SecretaireCommandeController::class, 'show'])->name('commandes.show');
    Route::get('/commandes/{id}/edit', [SecretaireCommandeController::class, 'edit'])->name('commandes.edit');
    Route::post('/commandes/{id}/produit', [SecretaireCommandeController::class, 'ajouterProduit'])->name('commandes.add_product');
    Route::delete('/commandes/{id}/produit/{produit}', [SecretaireCommandeController::class, 'supprimerProduit'])->name('commandes.remove_product');
    Route::post('/commandes/{id}/promo', [SecretaireCommandeController::class, 'appliquerCodePromo'])->name('commandes.apply_promo');
    Route::post('/commandes/{id}/valider', [SecretaireCommandeController::class, 'validerCommande'])->name('commandes.validate');
    Route::post('/commandes/{id}/livrer', [SecretaireCommandeController::class, 'marquerLivree'])->name('commandes.livrer');

    Route::resource('produits', SecretaireProduitController::class)->only(['index', 'edit', 'update']);

    // --- ROUTES RGPD  ---
    Route::get('/rgpd-requests', [App\Http\Controllers\SecretaireRgpdController::class, 'index'])->name('rgpd.index');
    Route::post('/rgpd-requests/{id}/delete', [App\Http\Controllers\SecretaireRgpdController::class, 'delete'])->name('rgpd.delete');
    Route::post('/rgpd-requests/{id}/reject', [App\Http\Controllers\SecretaireRgpdController::class, 'reject'])->name('rgpd.reject');
});

// GROUPE CLIENT (auth:client)
Route::middleware(['auth:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', function () {
        return view('clients.dashboard'); })->name('dashboard');

    Route::get('/details', [EtablissementController::class, 'show'])->name('details');
    Route::post('/details/dispo', [EtablissementController::class, 'checkDisponibility'])->name('details.dispo');
    Route::post('/details/reservation', [EtablissementController::class, 'storeReservation'])->name('details.reservation.store');

    Route::get('/mes-rendez-vous', [RendezVousController::class, 'index'])->name('rendezvous.index');

    Route::get('/creneaux', function () {
        return "Page Créneaux Disponibles (À venir)"; })->name('creneaux');
    Route::get('/recherche', [SearchController::class, 'index'])->name('search');
    Route::get('/villes-autocomplete', [SearchController::class, 'autocomplete'])->name('villes.autocomplete');
    Route::get('/toiletteur/{id}/reserver', [RendezVousController::class, 'create'])->name('reservation.create');
    Route::post('/reservation/save', [RendezVousController::class, 'store'])->name('reservation.store');

    Route::get('/boutique', [PanierController::class, 'shop'])->name('shop');
    Route::get('/boutique/autocomplete', [PanierController::class, 'autocomplete'])->name('shop.autocomplete');

    Route::get('/panier', [PanierController::class, 'index'])->name('cart.index');
    Route::get('/panier/ajouter/{id}', [PanierController::class, 'addToCart'])->name('cart.add');
    Route::post('/panier/update', [PanierController::class, 'update'])->name('cart.update');
    Route::delete('/panier/supprimer', [PanierController::class, 'remove'])->name('cart.remove');

    Route::post('/paiement', [PanierController::class, 'checkout'])->name('cart.checkout');
    Route::get('/paiement-succes', [PanierController::class, 'success'])->name('payment.success');
    Route::get('/mes-commandes', [PanierController::class, 'history'])->name('orders.index');
    Route::get('/mes-commandes/{id}', [PanierController::class, 'showOrder'])->name('orders.show');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profil.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::post('/profil/photo', [ProfileController::class, 'updatePhoto'])->name('profil.photo.update');

    Route::post('/profil/photos', [ProfileController::class, 'storePhotos'])->name('profil.photos.store');
    Route::delete('/profil/photos/{idphotoclient}', [ProfileController::class, 'destroyPhoto'])->name('profil.photos.destroy');
    Route::get('/profil/photos', function () {
        return redirect()->route('client.profil.show'); });

    Route::get('/profil/export-donnees', [ProfileController::class, 'exportData'])->name('profil.export');

    Route::post('/profil/demande-suppression', [App\Http\Controllers\Client\ProfileController::class, 'requestDelete'])->name('profil.request_delete');

    Route::get('/animaux', [MesAnimauxController::class, 'index'])->name('animaux.index');

    Route::get('/animaux/{idanimal}/edit', [MesAnimauxController::class, 'edit'])->name('animaux.edit');
    Route::put('/animaux/{idanimal}', [MesAnimauxController::class, 'update'])->name('animaux.update');
    Route::delete('/animaux/{idanimal}', [MesAnimauxController::class, 'destroy'])->name('animaux.destroy');

    Route::get('/guide-utilisation', [GuideController::class, 'index'])->name('guide.index');
});

// GROUPE ADMIN BASIQUE
Route::middleware(['admin.basic'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/validation', [AdminValidationController::class, 'index'])->name('validation.index');
    Route::post('/validation/rdv/{id}/confirm', [AdminValidationController::class, 'confirmDate'])->name('validation.date.confirm');
    Route::post('/validation/rdv/{id}/reject', [AdminValidationController::class, 'rejectDate'])->name('validation.date.reject');
    Route::post('/validation/pro/{id}/accept', [AdminValidationController::class, 'acceptPro'])->name('validation.pro.accept');
    Route::post('/validation/pro/{id}/refuse', [AdminValidationController::class, 'refusePro'])->name('validation.pro.refuse');
});

// SERVICE CLIENTÈLE
Route::middleware(['admin.basic'])
    ->prefix('service-clientele')
    ->name('sc.')
    ->group(function () {
        Route::get('/validation-comptes', [ServiceClienteleController::class, 'index'])
            ->name('validation.index');
        Route::post('/validation-comptes/{id}/valider', [ServiceClienteleController::class, 'valider'])
            ->name('validation.valider');
        Route::post('/validation-comptes/{id}/refuser', [ServiceClienteleController::class, 'refuser'])
            ->name('validation.refuser');
    });

// AUTRES ROUTES
Route::get("/animal", [AnimalController::class, "index"])->name('animal.list');
Route::get("/animal/add", [AnimalController::class, "create"])->name('animal.create');
Route::post("/animal/store", [AnimalController::class, "store"])->name('animal.store');
Route::get('/animal/{id}', [AnimalController::class, 'show'])->name('animal.show');
Route::post('/animal/{id}/sante', [AnimalController::class, 'updateSante'])->name('animal.updateSante');
Route::post('/animal/{id}/update', [AnimalController::class, 'update'])->name('animal.update');
Route::get('/animaux/races-autocomplete', [App\Http\Controllers\AnimalController::class, 'autocompleteRace'])->name('animaux.races.autocomplete');

Route::get('/modules', [ModuleController::class, 'index'])->name('modules.index');
Route::post('/modules', [ModuleController::class, 'store'])->name('modules.store');
Route::post('/modules/subscribe', [App\Http\Controllers\ModuleController::class, 'subscribe'])->name('modules.subscribe');
Route::delete('/modules/{idmodule}/unsubscribe', [App\Http\Controllers\ModuleController::class, 'unsubscribe'])->name('modules.unsubscribe');

Route::get('/modules/payment-success', [App\Http\Controllers\ModuleController::class, 'success'])->name('modules.success');

Route::get('/clients/{id}/factures/create', [App\Http\Controllers\FactureController::class, 'create'])->name('factures.create');
Route::post('/factures', [App\Http\Controllers\FactureController::class, 'store'])->name('factures.store');
Route::post('/facture/ajouter-ligne', [App\Http\Controllers\FactureController::class, 'ajouterLigne'])->name('facture.ajouterLigne');
Route::get('/facture/vider', [App\Http\Controllers\FactureController::class, 'viderPanier'])->name('facture.vider');
Route::get('/facture/supprimer-ligne/{index}', [App\Http\Controllers\FactureController::class, 'supprimerLigne'])->name('facture.supprimerLigne');
Route::get('/factures', [App\Http\Controllers\FactureController::class, 'index'])->name('factures.index');
Route::get('/factures/{id}', [App\Http\Controllers\FactureController::class, 'show'])->name('factures.show');
Route::post('/factures/{id}/payer', [App\Http\Controllers\FactureController::class, 'validerPaiement'])->name('factures.payer');
Route::get('/factures/entete/edit', [FactureController::class, 'editHeader'])->name('factures.header.edit');
Route::put('/factures/entete/update', [FactureController::class, 'updateHeader'])->name('factures.header.update');
Route::get('/autocomplete/adresses', [FactureController::class, 'autocompleteAddress'])->name('autocomplete.adresses');
Route::get('/autocomplete/sirets', [FactureController::class, 'autocompleteSiret'])->name('autocomplete.sirets');

Route::post('/factures/{id}/annuler', [App\Http\Controllers\FactureController::class, 'annuler'])->name('factures.annuler');
Route::get('/factures/{id}/pdf', [App\Http\Controllers\FactureController::class, 'genererPdf'])->name('factures.pdf');

Route::get('/toiletteur/{id}', [VitrineController::class, 'show'])->name('professionnel.show');




Route::get('/planning-rendez-vous', [PlanningController::class, 'index'])->name('planning.rdv');
Route::post('/planning/absent', [PlanningController::class, 'genererFactureAbsence'])->name('planning.absent');
Route::post('/planning/annuler', [PlanningController::class, 'annulerRdvIntervenant'])->name('planning.annuler');
Route::post('/planning/facturer-rdv', [PlanningController::class, 'genererFactureRdv'])
    ->name('planning.facturer.rdv');
Route::post('/planning/facturer-jour', [PlanningController::class, 'genererFacturesJour'])
    ->name('planning.facturer.jour');

Route::post('/planning/reservation/update-statut', [PlanningController::class, 'updateRdvStatut'])
    ->name('planning.reservation.update.statut');

Route::get('/bi-reports', [BiController::class, 'index'])->name('bi.index');

Route::post('/facture/appliquer-code', [App\Http\Controllers\FactureController::class, 'appliquerCodePromo'])->name('facture.appliquerCode');
Route::get('/facture/enlever-code', [App\Http\Controllers\FactureController::class, 'enleverCodePromo'])->name('facture.enleverCode');

Route::get('password/reset', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [PasswordResetController::class, 'reset'])->name('password.update');

// Route pour les Conditions Générales / Politique de Confidentialité
Route::get('/conditions-generales', function () {
    return view('legal.conditions');
})->name('legal.conditions');

// --- Routes Légales & RGPD ---
Route::prefix('legal')->name('legal.')->group(function () {
    Route::get('/confidentialite', function () {
        return view('legal.conditions');
    })->name('conditions');

    Route::get('/cgv-cgu', function () {
        return view('legal.cgv');
    })->name('cgv');
});

Route::get('/conditions-generales', function () {
    return redirect()->route('legal.conditions');
});

// --- Routes pour l'authentification Google ---
// Routes Google Auth
Route::controller(GoogleController::class)->group(function () {
    // Route appelée par le bouton "Espace Pro"
    Route::get('auth/google/pro', 'redirectPro')->name('auth.google.pro');

    // Route appelée par le bouton "Espace Client"
    Route::get('auth/google/client', 'redirectClient')->name('auth.google.client');

    // Route de retour UNIQUE (à configurer dans la console Google)
    Route::get('auth/google/callback', 'handleGoogleCallback');
});
