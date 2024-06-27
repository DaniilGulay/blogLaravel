<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\AdminRequest;
use App\Http\Requests\TagAdminRequest;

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
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function tags()
    {
        $tags = Tag::all();
        return view('admin.tag.index', compact('tags'));
    }

    public function createTag()
    {
        return view('admin.tag.create');
    }

    public function createCategories()
    {
        return view('admin.categories.create');
    }

    public function store(AdminRequest $request)
    {
        $token = $request->session()->token();
        $token = csrf_token();
        $data = $request->validated();
        Category::firstOrcreate($data);
        return redirect()->route('admin.categories.index');
    }

    public function storeTag(TagAdminRequest $request)
    {
        $token = $request->session()->token();
        $token = csrf_token();
        $data = $request->validated();
        Tag::firstOrcreate($data);
        return redirect()->route('admin.tag.index');
    }


}
