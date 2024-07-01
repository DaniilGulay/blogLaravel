<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\AdminRequest;
use App\Http\Requests\UpdateRequest;

class CategoryController extends Controller
{
    public function categories()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }


    public function create()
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

    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateRequest $request, Category $category)
    {
        $token = $request->session()->token();
        $token = csrf_token();
        $data = $request->validated();
        $category->update($data);
        return view('admin.categories.show', compact('category'));
    }

    public function delete(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index');
    }
}
