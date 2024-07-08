<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index(Request $request)
    {
        return redirect()->route('post.index');
    }
}
