<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $hours = [
            ['number' => 1, 'start' => '7:50', 'end' => '8:35'],
            ['number' => 2, 'start' => '8:40', 'end' => '9:25'],
            ['number' => 3, 'start' => '9:40', 'end' => '10:25'],
            ['number' => 4, 'start' => '10:30', 'end' => '11:15'],
            ['number' => 5, 'start' => '11:30', 'end' => '12:15'],
            ['number' => 6, 'start' => '12:20', 'end' => '13:05'],
            ['number' => 7, 'start' => '13:10', 'end' => '13:55'],
            ['number' => 8, 'start' => '14:00', 'end' => '14:45'],
            ['number' => 9, 'start' => '14:50', 'end' => '15:35'],
        ];

        $headers = [
            'PN' => 'Poniedziałek',
            'WT' => 'Wtorek',
            'ŚR' => 'Środa',
            'CZ' => 'Czwartek',
            'PT' => 'Piątek',
        ];

        $lessons = [
            'PN' => [
                1 => 'TAI 2td g2',
                2 => 'PG 3tp g2',
                3 => 'wolne',
                4 => 'konsultacje',
                5 => 'TAI 2td g2',
                6 => 'wolne',
                7 => 'PG 3tp g2',
                8 => 'wolne',
                9 => 'wolne',
            ],
            'WT' => [
                1 => 'wolne',
                2 => 'TAI 2td g2',
                3 => 'PG 3tp g2',
                4 => 'wolne',
                5 => 'konsultacje',
                6 => 'TAI 2td g2',
                7 => 'wolne',
                8 => 'PG 3tp g2',
                9 => 'wolne',
            ],
            'ŚR' => [
                1 => 'PG 3tp g2',
                2 => 'wolne',
                3 => 'TAI 2td g2',
                4 => 'konsultacje',
                5 => 'wolne',
                6 => 'PG 3tp g2',
                7 => 'TAI 2td g2',
                8 => 'wolne',
                9 => 'wolne',
            ],
            'CZ' => [
                1 => 'wolne',
                2 => 'PG 3tp g2',
                3 => 'wolne',
                4 => 'TAI 2td g2',
                5 => 'konsultacje',
                6 => 'wolne',
                7 => 'PG 3tp g2',
                8 => 'TAI 2td g2',
                9 => 'wolne',
            ],
            'PT' => [
                1 => 'TAI 2td g2',
                2 => 'wolne',
                3 => 'PG 3tp g2',
                4 => 'wolne',
                5 => 'konsultacje',
                6 => 'TAI 2td g2',
                7 => 'wolne',
                8 => 'PG 3tp g2',
                9 => 'wolne',
            ],
        ];

        $config = [
            'showHours' => $request->get('show_hours', true),
            'showLessonNumbers' => $request->get('show_lesson_numbers', true),
            'swappedLayout' => $request->get('swapped', false),
            'currentLesson' => $this->getCurrentLesson($hours),
        ];

        return view('schedule', compact('hours', 'headers', 'lessons', 'config'));
    }

    private function getCurrentLesson($hours)
    {
        $currentTime = date('H:i');
        $currentDay = date('N');
        
        if ($currentDay < 1 || $currentDay > 5) {
            return null;
        }

        foreach ($hours as $hour) {
            if ($currentTime >= $hour['start'] && $currentTime <= $hour['end']) {
                return $hour['number'];
            }
        }

        return null;
    }
}