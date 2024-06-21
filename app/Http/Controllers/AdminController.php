<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index(Request $request)
    {
        return view('admin.main.index');
    }

    public function categories()
    {
        return view('admin.categories.index');
    }
}
