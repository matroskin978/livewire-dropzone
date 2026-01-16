<div class="row">
    <div class="col-md-6 offset-md-3">

        <form wire:submit="createPost">

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input wire:model="title" type="text" class="form-control" id="title" placeholder="Title">
                @error('title')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <livewire:dropzone
                wire:model="image"
                :rules="['image','mimes:png,jpeg,jpg','max:1024']"
                :key="'dropzone-image'" />

            <livewire:dropzone
                wire:model="gallery"
                :rules="['image','mimes:png,jpeg,jpg','max:1024']"
                :multiple="true"
                :key="'dropzone-gallery'" />

            <button class="btn btn-primary mt-3">Save</button>
            <div wire:loading class="spinner-border text-primary spinner-border-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>

        </form>

    </div>
</div>
