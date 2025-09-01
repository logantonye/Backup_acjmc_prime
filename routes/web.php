<?php

use App\Livewire\About;
use App\Livewire\App\Dashboard;
use App\Livewire\Contact;
use App\Livewire\Login;
use App\Livewire\Members;
use App\Livewire\Practices;
use App\Livewire\Report;
use App\Livewire\Welcome;
use Illuminate\Support\Facades\Route;

Route::get('/', Welcome::class)->name('welcome');
Route::get('about', About::class)->name('about');
Route::get('contact', Contact::class)->name('contact');
Route::get('practices', Practices::class)->name('practices');
Route::get('report', Report::class)->name('report');
Route::get('members', Members::class)->name('members');
Route::get('login', Login::class)
    ->middleware('guest')
    ->name('login');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
});
