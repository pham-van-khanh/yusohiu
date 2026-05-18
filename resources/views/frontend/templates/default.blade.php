<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->seo_title ?: $post->title }}</title>
    <meta name="description" content="{{ $post->seo_description ?: $post->excerpt }}">
</head>
<body>
<main>
    @yield('content')
</main>
</body>
</html>
