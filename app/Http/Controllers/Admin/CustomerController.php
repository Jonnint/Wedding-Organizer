<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        // Get all users with role 'user'
        $customers = User::where('role', 'user')->latest()->get();
        return view('admin.customer.index', compact('customers'));
    }
}
