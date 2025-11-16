<?php

namespace App\Http\Controllers;

use App\Helpers\TwigHelper;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Widok wiadomości #1 - powiadomienie pocztowe
     */
    public function notification()
    {
        $data = [
            'event_name' => 'Konferencja Technologiczna 2025',
            'event_date' => '2025-12-15 10:00',
            'event_location' => 'Centrum Konferencyjne, ul. Przykładowa 123, Warszawa',
            'first_name' => 'Jan',
            'last_name' => 'Kowalski'
        ];

        return response(TwigHelper::render('messages/notification', $data));
    }

    /**
     * Widok wiadomości #2 - odnośnik dostępowy
     */
    public function accessLink()
    {
        $data = [
            'access_to' => 'Panel administracyjny systemu',
            'link' => 'https://example.com/admin/access?token=abc123xyz',
            'first_name' => 'Anna',
            'last_name' => 'Nowak'
        ];

        return response(TwigHelper::render('messages/access_link', $data));
    }
}

