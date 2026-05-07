@extends("layouts.app")
@section("content")

    <div class="container">

        @if(session('info'))
            <div class="alert alert-info">
                {{ session('info') }}
            </div>
        @endif

        <div class="card mb-2">
            <div class="card-body">
                <h5 class="card-title">{{ $article->title }}</h5>

                <div class="card-subtitle mb-2 text-muted small">
                    {{ $article->created_at->diffForHumans() }}
                </div>
                
                <div>
                    <b>Author: </b>
                    {{ $article->user->name }}
                </div>

                <div>
                    <b>Category: </b>
                    {{ $article->category->name }}
                </div>
                
                <p class="card-text">{{ $article->body }}</p>

                @can('edit-article', $article)
                <a class="btn btn-secondary" href="{{ url("/articles/edit/$article->id") }}">
                    Edit
                </a>
                @endcan

                @can('delete-article', $article)
                    <a class="btn btn-warning" href="{{ url("/articles/delete/$article->id") }}">
                        Delete
                    </a>
                @endcan
            </div>
        </div>

        <ul class="list-group">
            <li class="list-group-item active">Comments ({{ count($article->comments) }})</li>
            @foreach($article->comments as $comment)
                <li class="list-group-item">

                    @can('delete-comment', $comment)
                    <a href="{{ url("/comments/delete/$comment->id") }}" class="btn-close float-end"></a>
                    @endcan

                    <b>{{ $comment->user->name }}:</b>
                    {{ $comment->content }}
                </li>
            @endforeach
        </ul>

        @auth
            <form action="{{ url("/comments/add") }}" method="post">
                @csrf
                <input type="hidden" name="article_id" value="{{ $article->id }}">
                <textarea name="content" class="form-control"></textarea>
                <input type="submit" value="Add Comment" class="btn btn-secondary">
            </form>
        @endauth
    </div>
@endsection