@extends("layouts.app")
@section("content")

<div class="container">

    @if(session('info'))
        <div class="alert alert-info">
            {{ session('info') }}
        </div>
    @endif

    {{ $articles->links() }}

    @foreach($articles as $article)
        <div class="card mb-2">
            <div class="card-body">
                <h5 class="card-title">{{ $article->title }}</h5>

                <div>
                    <b>Author: </b>
                    {{ $article->user->name }}
                </div>

                <div>
                    <b>Category: </b>
                    {{ $article->category->name }}
                </div>

                <div>
                    <b>Comments: </b>
                    {{ count($article->comments) }}
                </div>

                <div class="card-subtitle mb-2 text-muted small">
                    <b>Published at: </b>
                    {{ $article->created_at->diffForHumans() }}
                </div>

                <p class="card-text">{{ $article->body }}</p>
                <a class="card-link" href="{{ url("/articles/detail/$article->id") }}">
                    View Detail &raquo;
                </a>
            </div>
        </div>
    @endforeach
</div>
@endsection