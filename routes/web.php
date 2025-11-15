<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\HomeController;
use App\Http\Controllers\admin\OrganizationListController;
use App\Http\Controllers\admin\CompanyEnquiriesController;
use App\Http\Controllers\admin\RolesController;

// Admin dashboard Routes
Route::get('/administrator/home', [HomeController::class, 'index'])->name('admin.dashboard.dashboard');
Route::get('/administrator/organization-list', [OrganizationListController::class, 'index'])->name('admin.dashboard.organization-list');
Route::get('/administrator/company-enquiries', [CompanyEnquiriesController::class, 'index'])->name('admin.dashboard.company-enquiries');
Route::get('/administrator/roles', [RolesController::class, 'index'])->name('admin.dashboard.roles');

// Sign-in view (if you only have a blade view for sign-in)
Route::get('/sign-in', function () {
    return view('admin.sign-in');
})->name('signin');
Route::get('/enquiry', function () {
    return view('admin.enquiry');
});

// Optional homepage / welcome
Route::get('/', function () {
    return view('welcome');
})->name('home');
