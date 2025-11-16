<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\TwigHelper;

/**
 * Kontroler testowy do wyświetlania wszystkich widoków Twig z przykładowymi danymi
 */
class TestController extends Controller
{
    /**
     * Wyświetl wszystkie widoki Twig
     */
    public function index()
    {
        $views = [
            'login' => route('login'),
            'logout' => '/logout?test=1',
            'notification' => route('messages.notification'),
            'access_link' => route('messages.access-link'),
            'directory' => route('directory'),
        ];

        return view('test.index', compact('views'));
    }
}

