@extends('adminlte::page')

@section('title', 'Edit Blog')

@section('content_header')
    <h1>Edit Blog</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        {{-- Display validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                <h5>Validation Errors:</h5>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label>Title</label>
                <input type="text" name="title" value="{{ old('title', $blog->title) }}" class="form-control @error('title') is-invalid @enderror" required>
                @error('title')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label>Banner Image</label><br>
                @if($blog->banner_image)
                    <img src="{{ asset('storage/' . $blog->banner_image) }}" width="120" class="mb-2 rounded">
                @endif
                <input type="file" name="banner_image" class="form-control @error('banner_image') is-invalid @enderror">
                @error('banner_image')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label>Tags</label>
                <input type="text" name="tags" value="{{ old('tags', $blog->tags) }}" class="form-control">
            </div>

            <div class="form-group mb-3">
                <label>Location</label>
                <input type="text" name="location" value="{{ old('location', $blog->location) }}" class="form-control">
            </div>

            <div class="form-group mb-3">
                <label>Description</label>
                <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror">{{ old('description', $blog->description) }}</textarea>
                @error('description')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Update Blog</button>
            <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@stop
@section('js')
    <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
    <script>
        let editorInstance;
        
        CKEDITOR.replace('description', {
            height: 300,
            removeButtons: 'PasteFromWord',
        }, function(editor) {
            editorInstance = editor;
        });

        // Update textarea with CKEditor content before form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            if (editorInstance) {
                editorInstance.updateElement(); // Sync CKEditor content to textarea
            }
        });
    </script>
@stop
