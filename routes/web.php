<?php
/**
 * Web Routes for Login Management System
 * 
 * This file defines all the HTTP routes for the application.
 * Routes map URLs to controller actions that handle requests.
 * 
 * Route syntax: Route::METHOD('path', [ControllerClass::class, 'method'])->name('route-name');
 * - METHOD: HTTP method (GET, POST, PUT, DELETE, etc.)
 * - 'path': The URL path
 * - [ControllerClass::class, 'method']: The controller and method that handles this route
 * - ->name(): Optional route name used in views to generate URLs
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

/**
 * HOME PAGE - Welcome/Login Form
 * GET / displays the welcome page with the login form
 * This is the first page users see
 */
Route::get('/', function () {
    // Return the 'welcome' view (resources/views/welcome.blade.php)
    return view('welcome');
});

/**
 * STORE NEW LOGIN - Create
 * POST /login receives form data from the welcome page
 * Sends data to LoginController@store method which validates and saves to database
 * ->name('login') creates a named route so we can use route('login') in views
 */
Route::post("login", [LoginController::class, "store"])->name("login");

/**
 * LIST ALL LOGINS - Read
 * GET /list displays all logins in a table
 * Calls LoginController@index which fetches all records from the database
 * ->name('list') allows us to use route('list') in views and redirects
 */
Route::get('list', [LoginController::class, 'index'])->name('list');

/**
 * SHOW EDIT FORM - Edit Page
 * GET /logins/{id}/edit displays the edit form for a specific login
 * {id} is a route parameter (placeholder) that captures the login ID from the URL
 * Example: /logins/1/edit passes id=1 to the edit method
 * Calls LoginController@edit to fetch that login and show the form
 */
Route::get('logins/{id}/edit', [LoginController::class, 'edit'])->name('logins.edit');

/**
 * UPDATE LOGIN - Update
 * PUT /logins/{id} receives updated data from the edit form
 * PUT is the HTTP method for updating existing resources
 * {id} specifies which login record to update
 * Calls LoginController@update to validate and save changes to the database
 */
Route::put('logins/{id}', [LoginController::class, 'update'])->name('logins.update');

/**
 * DELETE LOGIN - Delete
 * DELETE /logins/{id} removes a login record from the database
 * DELETE is the HTTP method for removing resources
 * {id} specifies which login record to delete
 * Calls LoginController@destroy to find and delete the record
 */
Route::delete('logins/{id}', [LoginController::class, 'destroy'])->name('logins.destroy');