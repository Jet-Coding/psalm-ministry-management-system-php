<?php

namespace App\Exports;

use App\Models\CclLeader;
use App\Models\Discipleship;
use App\Models\CclSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Enumerable;

class WeeklyCclMonitoringExport implements FromCollection, WithHeadings
{
    protected $week;
    protected $filters;

    public function __construct($week, $filters = [])
    {
        $this->week = $week;
        $this->filters = $filters;
    }
    
    public function collection(): Enumerable
    {
        $weekStart = \Carbon\Carbon::parse($this->week)
            ->startOfWeek(\Carbon\Carbon::MONDAY);

        $weekEnd = $weekStart->copy()
            ->endOfWeek(\Carbon\Carbon::SUNDAY);

        $query = \App\Models\CclSession::with([
            'disciple.cclLeader',
            'reviewer',
        ])->whereBetween('session_date', [
            $weekStart->toDateString(),
            $weekEnd->toDateString(),
        ]);

        // Filter by disciple name.
        if (!empty($this->filters['disciple'])) {
            $search = $this->filters['disciple'];

            $query->whereHas('disciple', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Filter by CCL Leader.
        if (!empty($this->filters['leader'])) {
            $leaderId = $this->filters['leader'];

            $query->whereHas('disciple.cclLeader', function ($q) use ($leaderId) {
                $q->where('id', $leaderId);
            });
        }

        // Filter by approval status.
        if (!empty($this->filters['status'])) {
            $query->where('approval_status', $this->filters['status']);
        }

        // Filter by campus.
        if (!empty($this->filters['campus'])) {
            $campus = $this->filters['campus'];

            $query->whereHas('disciple', function ($q) use ($campus) {
                $q->where('campus', $campus);
            });
        }

        return $query->get()->map(function ($session) use ($weekStart, $weekEnd) {
            $disciple = $session->disciple;

            return [
                $weekStart->format('M d, Y') . ' - ' . $weekEnd->format('M d, Y'),
                $disciple?->cclLeader?->name ?? 'N/A',
                $disciple?->name ?? 'N/A',
                $disciple?->campus ?? 'N/A',
                $session->session_date?->format('Y-m-d') ?? '',
                $session->lesson_number,
                $session->session_conducted ? 'Yes' : 'No',
                $session->lesson_completed ? 'Yes' : 'No',
                ucfirst(str_replace('_', ' ', $session->approval_status ?? '')),
                $session->reviewer?->name ?? 'N/A',
                $session->notes ?? '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Week',
            'CCL Leader',
            'Disciple',
            'Campus',
            'Session Date',
            'Lesson Number',
            'Session Conducted',
            'Lesson Completed',
            'Approval Status',
            'Reviewed By',
            'Notes',
        ];
    }
}
