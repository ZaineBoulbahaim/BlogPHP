<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $postModel = new Post();
        $posts = $postModel->getAll();

        $content = $this->renderView('home/index', [
            'posts' => $posts
        ]);

        $this->renderLayout('layouts/app', [
            'content' => $content,
            'title' => 'Inicio'
        ]);
    }
}
