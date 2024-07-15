<?php

namespace App\service;

use App\Models\Post;
use Intervention\Image\Image;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PostService
{
    public function store($data)
    {
//        try {
//            $previewImage = $data['preview_image'];
//            $mainImage = $data['main_image'];
////
//            $data['preview_image'] = Storage::disk('public')->put('/images', $previewImage);
//            $data['main_image'] = Storage::disk('public')->put('/images', $mainImage);
//
//
//            $post = Post::firstOrcreate($data);
//            DB::commit();
//        } catch (\Exception $exception) {
//            DB::rollBack();
//            abort(500);
//        }
    }

    public function update($data, $post)
    {
        try {
            $previewImage = $data['preview_image'];
            $mainImage = $data['main_image'];

            if (isset($data['preview_image'])) {
                $data['preview_image'] = Storage::disk('public')->put('/images', $previewImage);
            }
            if (isset($data['preview_image'])) {
                $data['main_image'] = Storage::disk('public')->put('/images', $mainImage);
            }
            $post->update($data);

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            abort(500);
        }

        return $post;
    }
}
