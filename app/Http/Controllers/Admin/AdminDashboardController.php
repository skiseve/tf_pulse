<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // You can pass stats to your dashboard here later
        $userCount = User::count();
        return view('admin.dashboard', compact('userCount'));
    }
}
