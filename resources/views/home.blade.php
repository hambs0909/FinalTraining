@extends('layouts.app')

@section('content')
    <div class="container">

        <h1>All Posts</h1>

        @auth
            <a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">Create Post</a>

        @endauth

        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Published</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($posts as $key => $post)
                    <tr>
                        <th>{{ $key + 1 }}</th>
                        <td>{{ $post->title }}</td>
                        <td>{{ Str::limit($post->content, 150) }}</td>
                        <td>{{ $post->published_at }}</td>
                        <td><a href="{{ route('posts.edit', $post->id) }}">Edit</a></td>
                        <td><button class="btn btn-danger delete-post" data-id="{{ $post->id }}">Delete</button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
