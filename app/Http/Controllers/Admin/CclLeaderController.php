<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CclLeader;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class CclLeaderController extends Controller
{
    public function index(Request $request)
    {
        $query = CclLeader::withCount('disciples');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('campus', 'like', "%{$search}%");
            });
        }

        $leaders = $query->latest()->paginate(10)->withQueryString();

        return view('admin.ccl-leaders.index', compact('leaders'));
    }

    public function create()
    {
        return view('admin.ccl-leaders.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:ccl_leaders,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'campus' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        CclLeader::create($data);

        return redirect()
            ->route('admin.ccl-leaders.index')
            ->with('success', 'CCL Leader created successfully.');
    }

    
    public function weeklyMonitoring(Request $request)
    {
        $request->validate([
            'week' => ['nullable', 'date_format:Y-m-d'],
            'disciple' => ['nullable', 'string', 'max:100'],
            'leader' => ['nullable', 'integer', 'exists:ccl_leaders,id'],
            'status' => ['nullable', 'in:approved,pending,rejected,not_required'],
            'campus' => ['nullable', 'string', 'max:100'],
        ]);

        $selectedDate = Carbon::parse(
            $request->input('week', now('Asia/Manila')->toDateString()),
            'Asia/Manila'
        );

        $weekStart = $selectedDate->copy()
            ->startOfWeek(Carbon::MONDAY)
            ->startOfDay();

        $weekEnd = $selectedDate->copy()
            ->endOfWeek(Carbon::SUNDAY)
            ->endOfDay();

        $leaders = CclLeader::with([
            'disciples.cclSessions' => function ($query) use ($weekStart, $weekEnd) {
                $query->whereBetween('session_date', [
                    $weekStart->toDateString(),
                    $weekEnd->toDateString(),
                ]);
            },
        ])->orderBy('name')->get();

        $totalDisciples = 0;
        $totalAttended = 0;
        $totalSessions = 0;
        $totalApprovedLessons = 0;
        $totalPendingApprovals = 0;
        $totalNoAttendance = 0;

        foreach ($leaders as $leader) {
            $leader->total_disciples = $leader->disciples->count();
            $leader->disciples_attended = 0;
            $leader->sessions_conducted = 0;
            $leader->lessons_approved = 0;
            $leader->pending_approvals = 0;
            $leader->no_attendance_disciples = collect();

            foreach ($leader->disciples as $disciple) {
                $conductedSessions = $disciple->cclSessions
                    ->where('session_conducted', true);

                if ($conductedSessions->isNotEmpty()) {
                    $leader->disciples_attended++;
                } else {
                    $leader->no_attendance_disciples->push($disciple);
                }

                $leader->sessions_conducted += $conductedSessions->count();

                $leader->lessons_approved += $conductedSessions
                    ->where('lesson_completed', true)
                    ->where('approval_status', 'approved')
                    ->count();

                $leader->pending_approvals += $conductedSessions
                    ->where('lesson_completed', true)
                    ->where('approval_status', 'pending')
                    ->count();
            }

            $leader->disciples_no_attendance =
                $leader->no_attendance_disciples->count();

            $totalDisciples += $leader->total_disciples;
            $totalAttended += $leader->disciples_attended;
            $totalSessions += $leader->sessions_conducted;
            $totalApprovedLessons += $leader->lessons_approved;
            $totalPendingApprovals += $leader->pending_approvals;
            $totalNoAttendance += $leader->disciples_no_attendance;
        }

        // Calculate overall attendance percentage.
        $attendancePercentage = $totalDisciples > 0
            ? ($totalAttended / $totalDisciples) * 100
            : 0;

        // Prepare individual weekly session records.
        $weeklySessionRows = collect();

        foreach ($leaders as $leader) {
            foreach ($leader->disciples as $disciple) {
                foreach ($disciple->cclSessions as $session) {
                    $weeklySessionRows->push([
                        'leader' => $leader,
                        'disciple' => $disciple,
                        'session' => $session,
                    ]);
                }
            }
        }

        // Filter by disciple name.
        if ($request->filled('disciple')) {
            $search = strtolower(trim($request->disciple));

            $weeklySessionRows = $weeklySessionRows->filter(
                fn ($row) => str_contains(
                    strtolower($row['disciple']->name),
                    $search
                )
            );
        }

        // Filter by CCL Leader.
        if ($request->filled('leader')) {
            $weeklySessionRows = $weeklySessionRows->filter(
                fn ($row) => $row['leader']->id == (int) $request->leader
            );
        }

        // Filter by approval status.
        if ($request->filled('status')) {
            $weeklySessionRows = $weeklySessionRows->filter(
                fn ($row) => $row['session']->approval_status === $request->status
            );
        }

        // Filter by campus.
        if ($request->filled('campus')) {
            $weeklySessionRows = $weeklySessionRows->filter(
                fn ($row) => $row['disciple']->campus === $request->campus
            );
        }

        // Available campus options.
        $campuses = $leaders->flatMap(
            fn ($leader) => $leader->disciples->pluck('campus')
        )->filter()->unique()->sort()->values();

        // Preserve selected filter values.
        $filters = $request->only([
            'disciple',
            'leader',
            'status',
            'campus',
        ]);

        return view('admin.ccl-leaders.weekly-monitoring', compact(
            'leaders',
            'weekStart',
            'weekEnd',
            'totalDisciples',
            'totalAttended',
            'totalSessions',
            'totalApprovedLessons',
            'totalPendingApprovals',
            'totalNoAttendance',
            'attendancePercentage',
            'weeklySessionRows',
            'campuses',
            'filters'
        ));
    }

    
    public function show(CclLeader $cclLeader)
    {
        // Load all assigned disciples and their valid completed CCL sessions.
        $allDisciples = $cclLeader->disciples()
            ->with(['cclSessions' => function ($query) {
                $query->where('approval_status', 'approved')
                    ->where('session_conducted', true)
                    ->where('lesson_completed', true);
            }])
            ->get();

        // Calculate each disciple's CCL progress.
        foreach ($allDisciples as $disciple) {
            $approvedLessons = $disciple->cclSessions
                ->pluck('lesson_number')
                ->unique()
                ->sort()
                ->values();

            $disciple->completed_lessons = $approvedLessons->count();
            $disciple->progress_percentage = ($approvedLessons->count() / 10) * 100;
            $disciple->ccl5_decision = $approvedLessons->contains(5);
            $disciple->ccl10_graduated = $approvedLessons->contains(10);
        }

        // Leader-level monitoring statistics.
        $totalDisciples = $allDisciples->count();

        $totalCompletedLessons = $allDisciples->sum(
            fn ($disciple) => $disciple->completed_lessons
        );

        $overallProgress = $totalDisciples > 0
            ? ($totalCompletedLessons / ($totalDisciples * 10)) * 100
            : 0;

        $ccl5Decisions = $allDisciples->where('ccl5_decision', true)->count();

        $ccl10Graduates = $allDisciples->where('ccl10_graduated', true)->count();

        // Paginated disciples for the monitoring table.
        $disciples = $cclLeader->disciples()
            ->with(['cclSessions' => function ($query) {
                $query->where('approval_status', 'approved')
                    ->where('session_conducted', true)
                    ->where('lesson_completed', true);
            }])
            ->latest()
            ->paginate(10);

        foreach ($disciples as $disciple) {
            $approvedLessons = $disciple->cclSessions
                ->pluck('lesson_number')
                ->unique()
                ->sort()
                ->values();

            $disciple->completed_lessons = $approvedLessons->count();
            $disciple->progress_percentage = ($approvedLessons->count() / 10) * 100;
            $disciple->ccl5_decision = $approvedLessons->contains(5);
            $disciple->ccl10_graduated = $approvedLessons->contains(10);
        }

        return view('admin.ccl-leaders.show', compact(
            'cclLeader',
            'disciples',
            'totalDisciples',
            'totalCompletedLessons',
            'overallProgress',
            'ccl5Decisions',
            'ccl10Graduates'
        ));
    }

    public function edit(CclLeader $cclLeader)
    {
        return view('admin.ccl-leaders.form', compact('cclLeader'));
    }

    public function update(Request $request, CclLeader $cclLeader)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('ccl_leaders', 'email')->ignore($cclLeader->id),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
            'campus' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        $cclLeader->update($data);

        return redirect()
            ->route('admin.ccl-leaders.index')
            ->with('success', 'CCL Leader updated successfully.');
    }

    public function destroy(CclLeader $cclLeader)
    {
        // Prevent deleting a leader who is currently assigned to a disciple.
        if (\App\Models\Discipleship::where('ccl_leader_id', $cclLeader->id)->exists()) {
            return redirect()
                ->route('admin.ccl-leaders.index')
                ->with('error', 'This leader is assigned to a disciple. Deactivate the leader instead.');
        }

        $cclLeader->delete();

        return redirect()
            ->route('admin.ccl-leaders.index')
            ->with('success', 'CCL Leader deleted successfully.');
    }
}
