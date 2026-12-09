<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\EventController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;

use Inertia\Inertia;

Route::get('/', function () {
	return Inertia::render('Welcome', [
		'canLogin' => Route::has('login'),
		'canRegister' => Route::has('register'),
		'laravelVersion' => Application::VERSION,
		'phpVersion' => PHP_VERSION,
	]);
})
	->name('home');

Route::get('/dashboard', function () {
	return Inertia::render('Dashboard', [
		'breadcrumbs' => session('app_breadcrumbs', [])
	]);
})
	->middleware(['auth', 'verified'])
	->name('dashboard')
	->defaults('crumb', [
		'title' => 'Dashboard',
		'parent' => 'home'
	]);

Route::middleware('auth')->group(function () {
	Route::get('/events', [EventController::class, 'index'])
		->name('events.index')
		->defaults('crumb', [
			'title' => 'Events',
			'parent' => 'dashboard',
		]);

	Route::get('/events/create', [EventController::class, 'create'])
		->name('events.create');

	Route::get('/events/{event}', [EventController::class, 'show'])
		->name('events.show')
		->defaults('crumb', [
			'title' => 'Event Details',
			'parent' => 'events.index',
		]);

	Route::get('/events/{event}/edit', [EventController::class, 'edit'])
		->name('events.edit');

	Route::patch('/events/{event}', [EventController::class, 'update'])
		->name('events.update');

	Route::delete('/events/{event}', [EventController::class, 'delete'])
		->name('events.delete');


	Route::get('/profile', [ProfileController::class, 'edit'])
		->name('profile.edit');

	Route::patch('/profile', [ProfileController::class, 'update'])
		->name('profile.update');

	Route::delete('/profile', [ProfileController::class, 'destroy'])
		->name('profile.destroy');
});

require __DIR__ . '/auth.php';



/***
 * 
Route::get('/dashboard', [DashboardController::class, 'index'])
->name('dashboard')
->metadata(['title' => 'Main Dashboard']); // Handled by Laravel 13 Route Metadata API

Route::get('/products', [ProductController::class, 'index'])
->name('products.index')
->metadata(['title' => 'Product Catalog']);

Route::get('/products/{product}', [ProductController::class, 'show'])
->name('products.show'); // Falls back cleanly to "Products Show" or handled dynamically below


 * 
 */