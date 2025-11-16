<?php

namespace App\Helpers;

use Twig\Environment;

class TwigHelper
{
    public static function render(string $template, array $data = []): string
    {
        $twig = app('twig');
        return $twig->render($template . '.twig', $data);
    }
}

