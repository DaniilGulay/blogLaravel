<?php

namespace App\Http\Controllers;

use App\Models\Category;

class PostController extends Controller
{
    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }
}
