<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\AdminRequest;
use App\Http\Requests\TagAdminRequest;
use App\Http\Requests\PostAdminRequest;
use Illuminate\Support\Facades\Storage;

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

    public function posts()
    {
        $posts = Post::all();
        return view('admin.post.index', compact('posts'));
    }

    public function createTag()
    {
        return view('admin.tag.create');
    }

    public function createCategories()
    {
        return view('admin.categories.create');
    }

    public function createPost()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.post.create', compact('categories', 'tags'));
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

    public function storePost(PostAdminRequest $request)
    {
        try {
            $token = $request->session()->token();
            $token = csrf_token();
            $data = $request->validated();
            $tagIds = $data['tag_ids'];
            unset($data['tag_ids']);

            $data['preview_image'] = Storage::disk('public')->put('/images', $data['preview_image']);
            $data['main_image'] = Storage::disk('public')->put('/images', $data['main_image']);

            $post = Post::firstOrcreate($data);
            $post->tags()->attach($tagIds);
        } catch (\Exception $exception) {
            abort(404);
        }
        return redirect()->route('admin.post.index');
    }
}
