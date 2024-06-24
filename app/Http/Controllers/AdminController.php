<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\AdminRequest;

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

    public function create()
    {
        return view('admin.categories.create');
    }
    public function store(AdminRequest $request)
    {
        $data = $request->validated();
        Category::firstOrcreate($data);
        return redirect()->route('admin.categories.index');
    }

}
