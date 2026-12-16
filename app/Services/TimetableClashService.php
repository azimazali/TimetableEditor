<?php

namespace App\Services;

use App\Models\Hall;
use App\Models\Subject;
use App\Models\Timetable;
use Illuminate\Support\Collection;

class TimetableClashService
{
    /**
     * Find hall, group, and lecturer schedule clashes for a proposed timetable entry.
     *
     * @param  array{day_id:int|string, subject_id:int|string, hall_id:int|string, group_id:int|string, time_from:string, time_to:string}  $data
     * @return array<int, string>
     */
    public function findClashes(array $data, ?int $ignoreTimetableId = null): array
    {
        $newFrom = $this->normalizeTime($data['time_from']);
        $newTo = $this->normalizeTime($data['time_to']);

        $newSubject = Subject::with('lecturer')->find($data['subject_id']);
        $newLecturerId = $newSubject?->lecturer_id;
        $newLecturerName = $this->normalizeName($newSubject?->lecturer_display_name);

        $overlapping = $this->getOverlappingForDay(
            (int) $data['day_id'],
            $newFrom,
            $newTo,
            $ignoreTimetableId
        );

        $clashes = [];

        foreach ($overlapping as $existing) {
            $slotLabel = sprintf(
                '%s–%s',
                $this->normalizeTime($existing->time_from),
                $this->normalizeTime($existing->time_to)
            );
            $subjectCode = $existing->subject?->subject_code ?? 'Subject';
            $hallName = $existing->hall?->lecture_hall_name ?? 'Hall';
            $groupName = $existing->group?->name ?? 'Group';

            // 1. Hall clash
            if ((int) $existing->hall_id === (int) $data['hall_id']) {
                $clashes[] = "Hall clash: {$hallName} is already booked by {$subjectCode} ({$groupName}) from {$slotLabel}.";
            }

            // 2. Group clash
            if ((int) $existing->group_id === (int) $data['group_id']) {
                $clashes[] = "Group clash: {$groupName} already has {$subjectCode} in {$hallName} from {$slotLabel}.";
            }

            // 3. Lecturer clash (by lecturer_id if both assigned, otherwise by normalized lecturer name)
            $existingLecturerId = $existing->subject?->lecturer_id;
            $existingLecturerName = $this->normalizeName($existing->subject?->lecturer_display_name);

            $sameLecturerById = $newLecturerId && $existingLecturerId && (int) $newLecturerId === (int) $existingLecturerId;
            $sameLecturerByName = (!$newLecturerId || !$existingLecturerId)
                && $newLecturerName !== ''
                && $existingLecturerName !== ''
                && $newLecturerName === $existingLecturerName;

            if ($sameLecturerById || $sameLecturerByName) {
                $displayLecturer = $existing->subject?->lecturer_display_name ?? 'Lecturer';
                $clashes[] = "Lecturer clash: {$displayLecturer} is already teaching {$subjectCode} in {$hallName} from {$slotLabel}.";
            }
        }

        return array_values(array_unique($clashes));
    }

    /**
     * Return all halls annotated with availability for a given day and time window.
     */
    public function getAvailableHalls(int $dayId, string $timeFrom, string $timeTo, ?int $ignoreTimetableId = null): Collection
    {
        $overlapping = $this->getOverlappingForDay(
            $dayId,
            $this->normalizeTime($timeFrom),
            $this->normalizeTime($timeTo),
            $ignoreTimetableId
        )->keyBy('hall_id');

        return Hall::orderBy('lecture_hall_name')->get()->map(function (Hall $hall) use ($overlapping) {
            $booking = $overlapping->get($hall->id);

            return [
                'id' => $hall->id,
                'name' => $hall->lecture_hall_name,
                'place' => $hall->lecture_hall_place,
                'is_available' => $booking === null,
                'occupied_by' => $booking ? sprintf(
                    '%s (%s–%s)',
                    $booking->subject?->subject_code ?? 'Booked',
                    $this->normalizeTime($booking->time_from),
                    $this->normalizeTime($booking->time_to)
                ) : null,
            ];
        });
    }

    /**
     * Fetch all timetables on the given day that overlap [newFrom, newTo).
     */
    private function getOverlappingForDay(int $dayId, string $newFrom, string $newTo, ?int $ignoreTimetableId = null): Collection
    {
        $query = Timetable::with(['subject.lecturer', 'hall', 'group'])
            ->where('day_id', $dayId);

        if ($ignoreTimetableId !== null) {
            $query->where('id', '!=', $ignoreTimetableId);
        }

        return $query->get()->filter(function (Timetable $existing) use ($newFrom, $newTo) {
            $existingFrom = $this->normalizeTime($existing->time_from);
            $existingTo = $this->normalizeTime($existing->time_to);

            if ($existingFrom === '' || $existingTo === '') {
                return false;
            }

            // Half-open interval overlap: [existingFrom, existingTo) intersects [newFrom, newTo)
            return $existingFrom < $newTo && $existingTo > $newFrom;
        })->values();
    }

    private function normalizeTime(?string $time): string
    {
        if (!$time) {
            return '';
        }

        return substr(trim($time), 0, 5);
    }

    private function normalizeName(?string $name): string
    {
        if (!$name || trim($name) === '—') {
            return '';
        }

        return mb_strtolower(trim($name));
    }
}
