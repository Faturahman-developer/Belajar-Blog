<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $blog->title }}</title>
</head>
<body>
    <a href="{{ route('home') }}">← Kembali ke Home</a>
    <h1>{{ $blog->title }}</h1>
    <p>{{ $blog->content }}</p>
    <small>Dipost pada {{ $blog->created_at->format('d M Y H:i') }}</small>
</body>
</html>
