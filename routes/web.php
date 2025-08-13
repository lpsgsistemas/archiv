<?php

use App\Http\Controllers\Site\BlogController;
use App\Http\Controllers\Site\HomeController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\{
    ClientsController as AdminClientsController,
    AppointmentsController as AdminAppointmentsController
};

use App\Http\Controllers\Site\{
    HelpEsController as SiteHelpEsController,
    TrainingsController as SiteTrainingsController,
    CheckoutHelpEsController as SiteCheckoutHelpEsController,
    CheckoutTrainingsController as SiteCheckoutTrainingsController,
    AppointmentsController as SiteAppointmentsController,
    PoliciesController as SitePoliciesController,
};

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

Route::group(['prefix' => '/admin', 'middleware' => ['auth', 'acl']], function () {
    Route::group(['prefix' => '/agendamentos'], function () {
        Route::get('/', [AdminAppointmentsController::class, 'index'])->name('admin.appointments.index');
        Route::get('/novo', [AdminAppointmentsController::class, 'create'])->name('admin.appointments.create');
        Route::get('/editar/{id}', [AdminAppointmentsController::class, 'edit'])->name('admin.appointments.edit');
        Route::get('/detalhes/{id}', [AdminAppointmentsController::class, 'details'])->name('admin.appointments.details');
    });
    Route::group(['prefix' => '/clientes'], function () {
        Route::get('/', [AdminClientsController::class, 'index'])->name('admin.clients.index');
        Route::get('/novo', [AdminClientsController::class, 'create'])->name('admin.clients.create');
        Route::get('/editar/{id}', [AdminClientsController::class, 'edit'])->name('admin.clients.edit');
    });
});

Route::group(['prefix' => '/', 'middleware' => ['cow_seo_tools', 'cow_redirect_tools', 'cow_trailing_slash']], function () {
    Route::get('/helpes', [SiteHelpEsController::class, 'index'])->name('site.help_es.index');
    Route::get('/treinamentos', [SiteTrainingsController::class, 'index'])->name('site.trainings.index');
    Route::get('/politica-de-privacidade', [SitePoliciesController::class, 'index'])->name('site.policies.index');

    Route::get('/checkout/help-es', [SiteCheckoutHelpEsController::class, 'index'])->name('site.checkout_help_es.index');
    Route::get('/checkout/treinamento', [SiteCheckoutTrainingsController::class, 'index'])->name('site.checkout_trainings.index');

    Route::get('/checkout/agendamento', [SiteAppointmentsController::class, 'index'])->name('site.appointments.index');

    //redirect temporário da home
    Route::get('/', function () {
        return redirect(null, 301)->route('site.trainings.index');
    });
});
