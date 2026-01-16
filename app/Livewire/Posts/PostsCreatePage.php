<?php

namespace App\Livewire\Posts;

use App\Models\Post;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class PostsCreatePage extends Component
{

    public $title;
    public $image;
    public $gallery;

    public function createPost()
    {
        $validated = $this->validate([
            'title' => 'required|max:255',
        ]);

        if (isset($this->image[0])) {
            $validated['image'] = Storage::putFile('uploads/posts', new File($this->image[0]['path']));
        }

        if (isset($this->gallery[0])) {
            foreach ($this->gallery as $key => $image) {
                $validated['gallery'][$key] = Storage::putFile('uploads/posts', new File($image['path']));
            }
        }

        Post::query()->create($validated);
        $this->js("alert('Post created!');");
        $this->reset();
    }

    public function render()
    {
        return view('livewire.posts.posts-create-page');
    }
}
