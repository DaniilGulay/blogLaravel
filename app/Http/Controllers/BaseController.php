<?php

namespace App\Http\Controllers;

use App\service\PostService;
use Illuminate\Routing\Controller;

class BaseController extends Controller
{
    public $service;
    public function __construct(PostService $service)
    {
        $this->service = $service;
    }
}
