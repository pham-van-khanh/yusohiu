<?php

namespace App\Services\Rendering;

use App\Models\PostSection;
use App\Models\Template;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class SectionRenderer
{
    public function resolveView(PostSection $section): string
    {
        $type = Str::kebab($section->type ?: 'unknown-section');
        $variant = $section->variant ? Str::kebab($section->variant) : null;

        if ($variant) {
            $variantView = "frontend.sections.variants.{$type}.{$variant}";
            if (View::exists($variantView)) {
                return $variantView;
            }
        }

        $typeView = "frontend.sections.{$type}";
        if (View::exists($typeView)) {
            return $typeView;
        }

        return 'frontend.sections.unknown-section';
    }

    public function payload(PostSection $section, Template $template): array
    {
        return [
            'section' => $section,
            'data' => $section->data ?? [],
            'style' => $section->style ?? [],
            'settings' => $section->settings ?? [],
            'templateTokens' => $template->design_tokens ?? [],
        ];
    }
}
