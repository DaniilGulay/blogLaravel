<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\UpdateRequest;

class PostController extends Controller
{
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
