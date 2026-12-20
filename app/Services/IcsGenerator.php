<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class IcsGenerator
{
    private const DAY_MAP = [
        'Poniedziałek' => ['byday' => 'MO', 'offset' => 0],
        'Wtorek'       => ['byday' => 'TU', 'offset' => 1],
        'Środa'        => ['byday' => 'WE', 'offset' => 2],
        'Czwartek'     => ['byday' => 'TH', 'offset' => 3],
        'Piątek'       => ['byday' => 'FR', 'offset' => 4],
    ];

    public static function generate(Collection $zajecia, string $calendarName = 'Plan Zajęć'): string
    {
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Schedule System//Plan Zajec//PL',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'X-WR-CALNAME:' . self::escape($calendarName),
            'X-WR-TIMEZONE:Europe/Warsaw',
        ];

        $nowStamp = Carbon::now('UTC')->format('Ymd\THis\Z');

        foreach ($zajecia as $z) {
            $dayInfo = self::DAY_MAP[$z->dzien] ?? null;
            if (!$dayInfo) {
                continue;
            }

            $baseDate = ($z->semestr && $z->semestr->data_rozpoczecia)
                ? Carbon::parse($z->semestr->data_rozpoczecia)
                : Carbon::now()->startOfWeek();

            // Znajdź pierwszy pasujący dzień tygodnia >= data_rozpoczecia
            $targetIsoDay = $dayInfo['offset'] + 1; // 1 = Monday .. 5 = Friday
            $eventDate = $baseDate->copy();
            $daysToAdd = ($targetIsoDay - $eventDate->dayOfWeekIso + 7) % 7;
            $eventDate->addDays($daysToAdd);

            $odTime = Carbon::parse($z->od)->format('His');
            $doTime = Carbon::parse($z->do)->format('His');

            $dtStart = $eventDate->format('Ymd') . 'T' . $odTime;
            $dtEnd = $eventDate->format('Ymd') . 'T' . $doTime;

            $rrule = 'RRULE:FREQ=WEEKLY;BYDAY=' . $dayInfo['byday'];
            if ($z->semestr && $z->semestr->data_zakonczenia) {
                $until = Carbon::parse($z->semestr->data_zakonczenia)->endOfDay()->utc()->format('Ymd\THis\Z');
                $rrule .= ';UNTIL=' . $until;
            }

            $summary = $z->nazwa . ' (' . $z->typ . ')';
            if ($z->status === 'Odwołane') {
                $summary = '[ODWOŁANE] ' . $summary;
            } elseif ($z->status === 'Zastępstwo') {
                $summary = '[ZASTĘPSTWO] ' . $summary;
            }

            $descParts = [];
            if ($z->wykladowca) {
                $descParts[] = 'Wykładowca: ' . $z->wykladowca->imie . ' ' . $z->wykladowca->nazwisko;
            }
            if ($z->status === 'Zastępstwo' && $z->zastepca) {
                $descParts[] = 'Zastępca: ' . $z->zastepca->imie . ' ' . $z->zastepca->nazwisko;
            }
            if ($z->grupa) {
                $descParts[] = 'Grupa: ' . $z->grupa->nazwa;
            }
            if ($z->semestr) {
                $descParts[] = 'Semestr: ' . $z->semestr->nazwa;
            }
            if ($z->uwagi) {
                $descParts[] = 'Uwagi: ' . $z->uwagi;
            }

            $location = $z->sala ? ('Sala ' . $z->sala->nazwa) : '';

            $lines[] = 'BEGIN:VEVENT';
            $lines[] = 'UID:przedmiot-' . $z->id . '@schedule-system.local';
            $lines[] = 'DTSTAMP:' . $nowStamp;
            $lines[] = 'DTSTART;TZID=Europe/Warsaw:' . $dtStart;
            $lines[] = 'DTEND;TZID=Europe/Warsaw:' . $dtEnd;
            $lines[] = $rrule;
            $lines[] = 'SUMMARY:' . self::escape($summary);
            if ($location !== '') {
                $lines[] = 'LOCATION:' . self::escape($location);
            }
            if (!empty($descParts)) {
                $lines[] = 'DESCRIPTION:' . self::escape(implode("\n", $descParts));
            }
            if ($z->status === 'Odwołane') {
                $lines[] = 'STATUS:CANCELLED';
            } else {
                $lines[] = 'STATUS:CONFIRMED';
            }
            $lines[] = 'END:VEVENT';
        }

        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", $lines) . "\r\n";
    }

    private static function escape(string $text): string
    {
        $text = str_replace('\\', '\\\\', $text);
        $text = str_replace(["\r\n", "\r", "\n"], '\\n', $text);
        $text = str_replace(',', '\\,', $text);
        $text = str_replace(';', '\\;', $text);

        return $text;
    }
}
