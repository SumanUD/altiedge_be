@extends('adminlte::page')

@section('title', 'Add Blog')

@section('content_header')
    <h1>Add Blog</h1>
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

        <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                @error('title')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label>Banner Image</label>
                <input type="file" name="banner_image" class="form-control @error('banner_image') is-invalid @enderror">
                @error('banner_image')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label>Tags</label>
                <input type="text" name="tags" class="form-control" value="{{ old('tags') }}" placeholder="e.g. marketing, business">
            </div>

            <div class="form-group mb-3">
                <label>Location</label>
                <input type="text" name="location" class="form-control" value="{{ old('location') }}">
            </div>

            <div class="form-group mb-3">
                <label>Description</label>
                <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Create Blog</button>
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
