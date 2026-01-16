<?php

namespace App\Livewire\Posts;

use App\Models\Post;
use Livewire\Component;

class PostsPage extends Component
{
    public function render()
    {
        $posts = Post::all();
        return view('livewire.posts.posts-page', compact('posts'));
    }
}
