<?php

namespace App\Services\Rendering;

use App\Models\Template;
use Illuminate\Support\Facades\View;

class TemplateResolver
{
    public function resolveView(Template $template): string
    {
        $candidate = 'frontend.templates.' . $template->slug;

        return View::exists($candidate)
            ? $candidate
            : 'frontend.templates.default';
    }

    public function resolveTokens(Template $template): array
    {
        return $template->design_tokens ?? [];
    }
}
