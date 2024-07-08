<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCommentUpdateRequest;

class SingleLikesController extends Controller
{
    /**
     * Handle the incoming request.
     */

    public function store(Post $post)
    {

        auth()->user()->likedPosts()->toggle($post->id);
        return redirect()->back();
    }
}
