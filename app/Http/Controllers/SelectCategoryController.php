<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class SelectCategoryController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index(Request $request)
    {
        $categories = Category::all();
        return view('category.index', compact('categories'));
    }

    public function show(Category $category)
    {
        $posts = $category->posts()->paginate(6);
        return view('category.post.index', compact('posts'));
    }
}
