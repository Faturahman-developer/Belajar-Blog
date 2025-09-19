<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Homepage Blog</title>
</head>
<body>
    <h1>Daftar Blog</h1>

    @if($blogs->isEmpty())
        <p>Tidak ada blog.</p>
    @else
        <ul>
        @foreach($blogs as $blog)
            <li style="margin-bottom: 1.2rem;">
                <h2>
                    <a href="{{ route('blog.show', $blog->id) }}">
                        {{ $blog->title }}
                    </a>
                </h2>
                <p>{{ \Illuminate\Support\Str::limit($blog->content, 200) }}</p>
                <small>Dipost pada {{ $blog->created_at->format('d M Y') }}</small>
            </li>
        @endforeach
        </ul>
    @endif
</body>
</html>
