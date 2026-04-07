<?php
namespace App\Http\Controllers\admin\Dashboard;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    public function index()
    {
        return view('admin.dashboard.index');
    }
}