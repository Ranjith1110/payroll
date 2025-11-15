<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

class OrganizationListController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.organization-list'); // create this Blade file next
    }
}
