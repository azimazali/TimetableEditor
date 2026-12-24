<?php

namespace App\Services;

use App\Models\Timetable;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class IcsExportService
{
    private const DAY_MAP = [
        'monday' => ['byday' => 'MO', 'carbon' => Carbon::MONDAY],
        'tuesday' => ['byday' => 'TU', 'carbon' => Carbon::TUESDAY],
        'wednesday' => ['byday' => 'WE', 'carbon' => Carbon::WEDNESDAY],
        'thursday' => ['byday' => 'TH', 'carbon' => Carbon::THURSDAY],
        'friday' => ['byday' => 'FR', 'carbon' => Carbon::FRIDAY],
        'saturday' => ['byday' => 'SA', 'carbon' => Carbon::SATURDAY],
        'sunday' => ['byday' => 'SU', 'carbon' => Carbon::SUNDAY],
    ];

    /**
     * Build an RFC 5545 iCalendar (.ics) string for a collection of timetables.
     *
     * @param  Collection<int, Timetable>  $timetables
     */
    public function generate(Collection $timetables, string $calendarName = 'TimetableEditor Schedule'): string
    {
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//TimetableEditor//Schedule Export//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'X-WR-CALNAME:' . $this->escapeText($calendarName),
        ];

        $dtStamp = Carbon::now('UTC')->format('Ymd\THis\Z');
        $weekStart = Carbon::now()->startOfWeek(Carbon::MONDAY);

        foreach ($timetables as $entry) {
            $dayKey = strtolower(trim($entry->day?->day_name ?? ''));
            if (!isset(self::DAY_MAP[$dayKey]) || !$entry->time_from || !$entry->time_to) {
                continue;
            }

            $dayMeta = self::DAY_MAP[$dayKey];
            $offsetDays = ($dayMeta['carbon'] === Carbon::SUNDAY) ? 6 : ($dayMeta['carbon'] - 1);
            $eventDate = $weekStart->copy()->addDays($offsetDays);

            $startTime = substr($entry->time_from, 0, 5);
            $endTime = substr($entry->time_to, 0, 5);

            $dtStart = $eventDate->format('Ymd') . 'T' . str_replace(':', '', $startTime) . '00';
            $dtEnd = $eventDate->format('Ymd') . 'T' . str_replace(':', '', $endTime) . '00';

            $summary = trim(sprintf(
                '%s - %s',
                $entry->subject?->subject_code ?? 'Class',
                $entry->subject?->subject_name ?? ''
            ), ' -');

            $hallName = $entry->hall?->lecture_hall_name ?? '';
            $hallPlace = $entry->hall?->lecture_hall_place ?? '';
            $location = trim($hallPlace ? "{$hallName} ({$hallPlace})" : $hallName);

            $descriptionParts = [];
            if ($entry->group) {
                $descriptionParts[] = 'Group: ' . trim($entry->group->name . ' ' . $entry->group->part);
            }
            $lecturerName = $entry->subject?->lecturer_display_name;
            if ($lecturerName && $lecturerName !== '—') {
                $descriptionParts[] = 'Lecturer: ' . $lecturerName;
            }

            $lines[] = 'BEGIN:VEVENT';
            $lines[] = "UID:timetable-{$entry->id}@timetableeditor.local";
            $lines[] = "DTSTAMP:{$dtStamp}";
            $lines[] = "DTSTART:{$dtStart}";
            $lines[] = "DTEND:{$dtEnd}";
            $lines[] = 'RRULE:FREQ=WEEKLY;BYDAY=' . $dayMeta['byday'];
            $lines[] = 'SUMMARY:' . $this->escapeText($summary);
            if ($location !== '') {
                $lines[] = 'LOCATION:' . $this->escapeText($location);
            }
            if (!empty($descriptionParts)) {
                $lines[] = 'DESCRIPTION:' . $this->escapeText(implode(' | ', $descriptionParts));
            }
            $lines[] = 'END:VEVENT';
        }

        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", $lines) . "\r\n";
    }

    private function escapeText(string $text): string
    {
        return str_replace(
            ['\\', ';', ',', "\r\n", "\n", "\r"],
            ['\\\\', '\;', '\,', '\n', '\n', '\n'],
            $text
        );
    }
}
