@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="grid">
            
            <form action="{{ route('posts.update',['id' => $post->id]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="formGroupExampleInput" class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" id="formGroupExampleInput" placeholder="Enter title" value="{{ $post->title }}">
                </div>
                <div class="mb-3">
                    <label for="formGroupExampleInput2" class="form-label">Content</label>
                    <input type="text" name="content" class="form-control" id="formGroupExampleInput2"
                        placeholder="Enter Content" value="{{ $post->content }}">
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
                
        </div>
    </div>
@endsection