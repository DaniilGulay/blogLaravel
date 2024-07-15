<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\PostAdminRequest;
use App\Http\Requests\PostUpdateRequest;

class PostsController extends Controller
{
    public function posts()
    {
        $posts = Post::all();
        return view('admin.post.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.post.create', compact('categories'));
    }

    public function store(PostAdminRequest $request)
    {
        $data = $request->validated();

        $previewImageFile = $this->base64ToPath(
            $data['preview_image_base64'],
            storage_path('app/public/images/preview_image_' . uniqid() . '.jpg')
        );

        $mainImageFile = $this->base64ToPath(
            $data['main_image_base64'],
            storage_path('app/public/images/main_image_' . uniqid() . '.jpg')
        );

        $post = new Post();
        $post->title = $data['title'];
        $post->content = $data['content'];
        $post->preview_image = '/storage/images/' . basename($previewImageFile);
        $post->main_image = '/storage/images/' . basename($mainImageFile);
        $post->category_id = $data['category_id'];

        $post->save();
        return redirect()->route('admin.post.index');
    }

    public function show(Request $request, Post $post)
    {
        return view('admin.post.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('admin.post.edit', compact('post', 'categories'));
    }

    public function update(PostUpdateRequest $request, Post $post)
    {
        $data = $request->validated();

        $previewImageFile = $this->base64ToPath(
            $data['preview_image_base64'],
            storage_path('app/public/images/preview_image_' . uniqid() . '.jpg')
        );

        $mainImageFile = $this->base64ToPath(
            $data['main_image_base64'],
            storage_path('app/public/images/main_image_' . uniqid() . '.jpg')
        );

        $post->fill([
            'title' => $data['title'],
            'content' => $data['content'],
            'preview_image' => '/storage/images/' . basename($previewImageFile),
            'main_image' => '/storage/images/' . basename($mainImageFile),
            'category_id' => $data['category_id'],
        ]);

        $post->save();

        return view('admin.post.show', compact('post'));
    }

    public function delete(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.post.index');
    }

    protected function base64ToPath($base64_string, $output_file)
    {
        $data = explode(',', substr($base64_string, 5), 2);
        $encoded_data = $data[1];

        file_put_contents($output_file, base64_decode($encoded_data));

        return $output_file;
    }

}
