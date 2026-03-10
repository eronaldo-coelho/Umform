<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Painel\FormBuilderController;
use App\Http\Controllers\Painel\PagamentoController;
use App\Http\Controllers\PublicFormController;
use App\Http\Controllers\Webhook\MercadoPagoController;
use App\Models\Plan;

Route::get('/painel/pagamentos/{id}/check', [\App\Http\Controllers\Painel\PagamentoController::class, 'checkStatus'])
    ->name('painel.pagamentos.check');

Route::get('/faturas/{id}/check', [PagamentoController::class, 'checkStatus'])->name('faturas.check');


Route::get('/f/{token}', [PublicFormController::class, 'show'])->name('forms.public.show');
Route::post('/f/{token}/submit', [PublicFormController::class, 'submit'])->name('forms.public.submit');

// Webhook for MercadoPago (public endpoint)
Route::post('/webhook/mercadopago', [MercadoPagoController::class, 'handle']);

Route::middleware(['auth','check.subscription'])->group(function () {
    Route::post('/forms/create', [FormBuilderController::class, 'store'])->name('forms.store');
    Route::get('/forms/{id}/edit', [FormBuilderController::class, 'edit'])->name('forms.edit');
    Route::put('/forms/{id}/update', [FormBuilderController::class, 'update'])->name('forms.update');
    Route::patch('/forms/{id}/status', [FormBuilderController::class, 'updateStatus'])->name('forms.update-status');
    Route::delete('/forms/{id}', [FormBuilderController::class, 'destroy'])->name('forms.destroy');

    Route::get('/forms/{id}/responses', [App\Http\Controllers\Painel\ResponseController::class, 'index'])->name('forms.responses');
    Route::get('/forms/{id}/responses/export/{type}', [App\Http\Controllers\Painel\ResponseController::class, 'export'])->name('forms.responses.export');
    Route::get('/responses/{id}', [App\Http\Controllers\Painel\ResponseController::class, 'show'])->name('responses.show');
    Route::get('/responses/{id}/pdf', [App\Http\Controllers\Painel\ResponseController::class, 'downloadSinglePdf'])->name('responses.pdf');
    Route::delete('/responses/{id}', [App\Http\Controllers\Painel\ResponseController::class, 'destroy'])->name('responses.destroy');

    Route::get('/planos', [App\Http\Controllers\Painel\PlanController::class, 'index'])->name('plans.index');
    Route::post('/planos/assinar/{id}', [App\Http\Controllers\Painel\PlanController::class, 'subscribe'])->name('plans.subscribe');
    
    // Pagamentos
    Route::get('/pagamentos', [App\Http\Controllers\Painel\PagamentoController::class, 'index'])->name('pagamentos.index');
    Route::get('/pagamentos/{id}', [App\Http\Controllers\Painel\PagamentoController::class, 'show'])->name('pagamentos.show');
    // Faturas (user-facing invoices)
    Route::get('/faturas', [App\Http\Controllers\Painel\FaturaController::class, 'index'])->name('faturas.index');
    Route::get('/faturas/{id}', [App\Http\Controllers\Painel\FaturaController::class, 'show'])->name('faturas.show');
    Route::post('/faturas/{id}/refresh', [App\Http\Controllers\Painel\FaturaController::class, 'refresh'])->name('faturas.refresh');

    Route::get('/forms/{id}/print', [App\Http\Controllers\Painel\FormPrintController::class, 'print'])->name('forms.print');
});

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login/google', [GoogleController::class, 'redirectToGoogle'])->name('login.google');
    Route::get('/login/google/callback', [GoogleController::class, 'handleGoogleCallback']);
    Route::get('/register/google/password', [GoogleController::class, 'showPasswordForm'])->name('register.google.password');
    Route::post('/register/google/complete', [GoogleController::class, 'completeRegistration'])->name('register.google.complete');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/dashboard', function () {
    $forms = App\Models\Form::where('user_id', auth()->id())
        ->withCount('responses') 
        ->latest()
        ->get();
    return view('painel.dashboard', compact('forms'));
})->name('dashboard')->middleware(['auth','check.subscription']);

Route::view('/offline', 'offline');


Route::get('/', function () {
    $plans = Plan::orderBy('price', 'asc')->get();
    return view('welcome', compact('plans'));
});