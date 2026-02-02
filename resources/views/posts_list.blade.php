<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Blog - Posts</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<h1>Posts con autor y comentarios (Eager Loading)</h1>

@foreach($posts as $post)
    <hr>
    <h2>{{ $post->title }}</h2>
    <p><strong>Autor:</strong> {{ $post->user->name }}</p>
    <p>{{ $post->body }}</p>

    <h4>Comentarios ({{ $post->comments->count() }})</h4>
    <ul>
        @forelse($post->comments as $comment)
            <li>
                <strong>{{ $comment->author_name }}:</strong>
                {{ $comment->body }}
            </li>
        @empty
        @endforelse
    </ul>
@endforeach

</body>
</html>
