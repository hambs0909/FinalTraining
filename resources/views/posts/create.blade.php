@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="grid">
            <form action="{{ route('posts.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="formGroupExampleInput" class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" id="formGroupExampleInput" placeholder="Enter title">
                </div>
                <div class="mb-3">
                    <label for="formGroupExampleInput2" class="form-label">Content</label>
                    <input type="text" name="content" class="form-control" id="formGroupExampleInput2"
                        placeholder="Enter content">
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
                
        </div>
    </div>
@endsection