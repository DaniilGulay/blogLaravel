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

        $previewImageFile = $this->base64ToImage(
            $data['preview_image_base64'],
//            storage_path('app/public/images/preview_image_' . uniqid() . '.jpg')
        );

        $mainImageFile = $this->base64ToImage(
            $data['main_image_base64'],
//            storage_path('app/public/images/main_image_' . uniqid() . '.jpg')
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

        $previewImageFile = $this->base64ToImage($data['preview_image_base64']);

        $mainImageFile = $this->base64ToImage($data['main_image_base64']);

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

    protected function base64ToImage($base64_string)
    {
        $data = explode(',', substr($base64_string, 5), 2);
        $encoded_data = $data[1];

        $bin = base64_decode($encoded_data);

        $size = getImageSizeFromString($bin);
        if (empty($size['mime']) || !str_starts_with($size['mime'], 'image/')) {
            die('Base64 value is not a valid image');
        }

        $ext = substr($size['mime'], 6);


        if (!in_array($ext, ['png', 'jpeg' ,'jpg'])) {
            die('Неподдерживаемый тип изображения');
        }
        $storagePath = storage_path('app/public/images/' . uniqid() .'.'. basename($ext));


        file_put_contents($storagePath, $bin);

        return $storagePath;
    }

}
