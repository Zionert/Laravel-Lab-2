@extends('layouts.app')

@section('title','Plan zajęć')

@push('styles')
<style>
    .schedule-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    .schedule-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #e2e8f0;
    }
    .schedule-header h1 {
        margin: 0 0 10px 0;
        color: #2d3748;
        font-size: 2rem;
    }
    .schedule-controls {
        background: #f7fafc;
        padding: 20px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 30px;
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: center;
    }
    .control-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .control-group label {
        font-weight: 500;
        color: #2d3748;
        cursor: pointer;
    }
    .control-group input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }
    .btn-swap {
        background: #4F46E5;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: 500;
        transition: background 0.2s;
    }
    .btn-swap:hover {
        background: #4338CA;
    }
    .schedule-table-wrapper {
        overflow-x: auto;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 20px;
    }
    .schedule-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    .schedule-table th,
    .schedule-table td {
        padding: 12px;
        text-align: center;
        border: 1px solid #cbd5e0;
    }
    .schedule-table th {
        background: #4F46E5;
        color: white;
        font-weight: 600;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .schedule-table th.time-header {
        background: #2d3748;
    }
    .schedule-table td.time-cell {
        background: #f7fafc;
        font-weight: 500;
        color: #2d3748;
    }
    .schedule-table td.lesson-cell {
        background: white;
        min-width: 120px;
    }
    .schedule-table td.lesson-cell.free {
        background: #f0f0f0;
        color: #718096;
        font-style: italic;
    }
    .schedule-table td.lesson-cell.consultation {
        background: #FEF3C7;
        color: #92400E;
        font-weight: 500;
    }
    .schedule-table td.lesson-cell.current {
        background: #DBEAFE;
        border: 2px solid #3B82F6;
        font-weight: 600;
    }
    .schedule-table td.lesson-number {
        background: #EDF2F7;
        font-weight: 600;
        color: #2d3748;
    }
    .current-indicator {
        background: #DBEAFE;
        padding: 10px 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 4px solid #3B82F6;
        color: #1E40AF;
        font-weight: 500;
    }
    .no-current-lesson {
        background: #F3F4F6;
        padding: 10px 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        color: #6B7280;
    }
</style>
@endpush

@section('content')
<div class="schedule-container">
    <div class="schedule-header">
        <h1>Plan zajęć</h1>
        <p>Plan lekcji, dn. {{ date('Y-m-d') }}, g. {{ date('H:i') }}</p>
    </div>

    @if($config['currentLesson'])
        <div class="current-indicator">
            🎯 Aktualna lekcja: {{ $config['currentLesson'] }} 
            ({{ $hours[$config['currentLesson'] - 1]['start'] }} - {{ $hours[$config['currentLesson'] - 1]['end'] }})
        </div>
    @else
        <div class="no-current-lesson">
            Obecnie nie ma lekcji w toku.
        </div>
    @endif

    <div class="schedule-controls">
        <div class="control-group">
            <input type="checkbox" id="showHours" {{ $config['showHours'] ? 'checked' : '' }} 
                   onchange="updateSchedule()">
            <label for="showHours">Pokaż godziny</label>
        </div>
        <div class="control-group">
            <input type="checkbox" id="showLessonNumbers" {{ $config['showLessonNumbers'] ? 'checked' : '' }} 
                   onchange="updateSchedule()">
            <label for="showLessonNumbers">Pokaż numery lekcji</label>
        </div>
        <button class="btn-swap" onclick="swapLayout()">Zamień układ tabeli</button>
    </div>

    <div class="schedule-table-wrapper">
        @if($config['swappedLayout'])
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th class="time-header">{{ $config['showLessonNumbers'] ? 'Lekcja' : 'Dzień' }}</th>
                        @foreach($hours as $hour)
                            <th>
                                @if($config['showLessonNumbers'])
                                    {{ $hour['number'] }}
                                @endif
                                @if($config['showHours'])
                                    <br><small>{{ $hour['start'] }}-{{ $hour['end'] }}</small>
                                @endif
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($headers as $dayKey => $dayName)
                        <tr>
                            <th class="time-header">{{ $dayName }}</th>
                            @foreach($hours as $hour)
                                @php
                                    $lesson = $lessons[$dayKey][$hour['number']] ?? 'wolne';
                                    $dayNumber = array_search($dayKey, array_keys($headers)) + 1;
                                    $isCurrent = ($config['currentLesson'] == $hour['number'] && date('N') == $dayNumber);
                                    $isFree = ($lesson == 'wolne');
                                    $isConsultation = ($lesson == 'konsultacje');
                                @endphp
                                <td class="lesson-cell {{ $isFree ? 'free' : '' }} {{ $isConsultation ? 'consultation' : '' }} {{ $isCurrent ? 'current' : '' }}">
                                    {{ $lesson }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <table class="schedule-table">
                <thead>
                    <tr>
                        @if($config['showLessonNumbers'])
                            <th class="time-header">Lekcja</th>
                        @endif
                        @if($config['showHours'])
                            <th class="time-header">Godziny</th>
                        @endif
                        @foreach($headers as $dayKey => $dayName)
                            <th>{{ $dayName }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($hours as $hour)
                        <tr>
                            @if($config['showLessonNumbers'])
                                <td class="lesson-number">{{ $hour['number'] }}</td>
                            @endif
                            @if($config['showHours'])
                                <td class="time-cell">
                                    {{ $hour['start'] }}<br>{{ $hour['end'] }}
                                </td>
                            @endif
                            @foreach($headers as $dayKey => $dayName)
                                @php
                                    $lesson = $lessons[$dayKey][$hour['number']] ?? 'wolne';
                                    $dayNumber = array_search($dayKey, array_keys($headers)) + 1;
                                    $isCurrent = ($config['currentLesson'] == $hour['number'] && date('N') == $dayNumber);
                                    $isFree = ($lesson == 'wolne');
                                    $isConsultation = ($lesson == 'konsultacje');
                                @endphp
                                <td class="lesson-cell {{ $isFree ? 'free' : '' }} {{ $isConsultation ? 'consultation' : '' }} {{ $isCurrent ? 'current' : '' }}">
                                    {{ $lesson }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateSchedule() {
        const showHours = document.getElementById('showHours').checked;
        const showLessonNumbers = document.getElementById('showLessonNumbers').checked;
        const swapped = new URLSearchParams(window.location.search).get('swapped') === '1';
        
        const params = new URLSearchParams(window.location.search);

        params.set('show_hours', showHours ? '1' : '0');
        params.set('show_lesson_numbers', showLessonNumbers ? '1' : '0');
  
        window.location.href = '{{ route("schedule") }}?' + params.toString();
    }

    function swapLayout() {
        const params = new URLSearchParams(window.location.search);
        
        const currentSwapped = params.get('swapped') === '1';
        params.set('swapped', currentSwapped ? '0' : '1');
        
        
        window.location.href = '{{ route("schedule") }}?' + params.toString();
    }
</script>
@endpush
