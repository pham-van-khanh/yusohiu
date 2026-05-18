<?php

namespace App\Enums;

enum PostVisibility: string
{
    case Private = 'private';
    case Public = 'public';
    case Unlisted = 'unlisted';
}
