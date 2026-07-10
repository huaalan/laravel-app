<?php

use App\Http\Controllers\Api\AttendController;
use App\Http\Controllers\Api\EventCategoryController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\EventSubcategoryController;
use App\Http\Controllers\Api\RoleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::name('api.v1.')->prefix('v1')->group(function () {
	Route::get('/user', function (Request $request) {
			return $request->user();
	})->middleware('auth:sanctum');

	Route::apiResources([
		'attendance' => AttendController::class,
		'events' => EventController::class,
		'categories' => EventCategoryController::class,
		'subcategories' => EventSubcategoryController::class,
		'roles' => RoleController::class
	]);

});