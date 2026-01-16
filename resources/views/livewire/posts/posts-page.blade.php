<div class="row">

    @foreach ($posts as $post)
        <div class="col-lg-4">
            <div class="card">
                <img src="{{ asset($post->image) }}" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">{{ $post->title }}</h5>

                    @dump($post->gallery)
                </div>
            </div>
        </div>
    @endforeach

</div>
