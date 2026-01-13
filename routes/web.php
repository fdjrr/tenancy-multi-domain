<?php

use Illuminate\Support\Facades\Route;

$centralDomains = config('tenancy.central_domains');

foreach ($centralDomains as $domain) {
    Route::middleware('web')
        ->domain($domain)
        ->group(function () {
            Route::get('/', function () {
                return view('welcome');
            })->name('home');

            Route::middleware(['auth', 'verified'])->group(function () {
                Route::view('dashboard', 'dashboard')->name('dashboard');

                Route::prefix('tenant')->group(function () {
                    Route::get('', \App\Livewire\Tenant\Index::class)->name('tenant.index');
                    Route::get('create', \App\Livewire\Tenant\Create::class)->name('tenant.create');
                    Route::get('{tenant}/edit', \App\Livewire\Tenant\Edit::class)->name('tenant.edit');
                });
            });

            require __DIR__ . '/settings.php';
        });
}

