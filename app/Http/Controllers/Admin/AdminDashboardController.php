<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function dashboardIndex(){
        return view ('Admin_Panel.Dashboard.admin-dashboard');
    }
}
