@extends('frontend.templates.default')

@section('content')
    @include($templateView, ['post' => $post, 'tokens' => $tokens])
@endsection
