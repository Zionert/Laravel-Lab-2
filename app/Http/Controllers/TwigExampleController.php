<?php

namespace App\Http\Controllers;

use App\Helpers\TwigHelper;
use Illuminate\Http\Request;

class TwigExampleController extends Controller
{
    /**
     * Przykład użycia Twig
     */
    public function index()
    {
        $data = [
            'title' => 'Przykład Twig',
            'heading' => 'Witaj w Twig!',
            'items' => ['Element 1', 'Element 2', 'Element 3']
        ];

        $html = TwigHelper::render('example', $data);
        return response($html);
    }
}

