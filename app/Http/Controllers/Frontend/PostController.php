<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\PostVisibility;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\Rendering\TemplateResolver;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show(string $slug, TemplateResolver $templateResolver)
    {
        $post = Post::query()
            ->with(['template', 'sections'])
            ->visibleToPublic()
            ->where('slug', $slug)
            ->firstOrFail();

        $templateView = $templateResolver->resolveView($post->template);
        $tokens = $templateResolver->resolveTokens($post->template);

        return view('frontend.posts.show', compact('post', 'templateView', 'tokens'));
    }

    public function unlisted(string $token, TemplateResolver $templateResolver)
    {
        $post = Post::query()
            ->with(['template', 'sections'])
            ->published()
            ->where('visibility', PostVisibility::Unlisted)
            ->where('unlisted_token', $token)
            ->firstOrFail();

        $templateView = $templateResolver->resolveView($post->template);
        $tokens = $templateResolver->resolveTokens($post->template);

        return view('frontend.posts.show', compact('post', 'templateView', 'tokens'));
    }

    public function index(Request $request)
    {
        $posts = Post::query()
            ->with(['template', 'coverMedia', 'category', 'tags'])
            ->visibleToPublic()
            ->search($request->string('q')->toString())
            ->byCategory($request->input('category'))
            ->byTemplate($request->input('template'))
            ->byTag($request->input('tag'))
            ->latest('published_at')
            ->paginate(12);

        return response()->json($posts);
    }
}
