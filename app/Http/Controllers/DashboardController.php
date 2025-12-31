<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Redirect dashboard berdasarkan role user
     */
    public function index()
    {
        $role = auth()->user()->role;

        return match ($role) {
            'super_admin' => redirect('/super-admin'),
            'admin'       => redirect('/admin'),
            default       => redirect('/user'),
        };
    }
}
