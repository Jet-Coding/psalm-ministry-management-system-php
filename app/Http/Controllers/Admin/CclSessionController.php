<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CclSession;
use App\Models\Discipleship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CclSessionController extends Controller
{
    /**
     * Display all CCL sessions for a disciple.
     */
    public function index(Discipleship $discipleship)
    {
        $sessions = $discipleship->cclSessions()
            ->with(['submitter', 'reviewer'])
            ->latest('session_date')
            ->paginate(10);

        return view(
            'admin.discipleship.ccl-sessions.index',
            compact('discipleship', 'sessions')
        );
    }

    /**
     * Show the CCL session recording form.
     */
    public function create(Discipleship $discipleship)
    {
        return view(
            'admin.discipleship.ccl-sessions.create',
            compact('discipleship')
        );
    }

    /**
     * Save a CCL session.
     */
    public function store(Request $request, Discipleship $discipleship)
    {
        $data = $request->validate([
            'lesson_number' => ['required', 'integer', 'between:1,10'],
            'session_date' => ['required', 'date'],
            'session_conducted' => ['required', 'boolean'],
            'lesson_completed' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        if (
            !$data['session_conducted'] &&
            $data['lesson_completed']
        ) {
            throw ValidationException::withMessages([
                'lesson_completed' =>
                    'A lesson cannot be completed if the session was not conducted.',
            ]);
        }

        $completed = (bool) $data['lesson_completed'];

        $discipleship->cclSessions()->create([
            'lesson_number' => $data['lesson_number'],
            'session_date' => $data['session_date'],
            'session_conducted' => $data['session_conducted'],
            'lesson_completed' => $completed,
            'approval_status' => $completed ? 'pending' : 'not_required',
            'submitted_by' => Auth::id(),
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.discipleship.ccl-sessions.index', $discipleship)
            ->with(
                'success',
                $completed
                    ? 'CCL session recorded. Lesson completion is pending approval.'
                    : 'CCL session recorded successfully.'
            );
    }
    
    public function edit(Discipleship $discipleship, int $session)
    {
        $cclSession = $discipleship->cclSessions()
            ->whereKey($session)
            ->firstOrFail();

        if ($cclSession->approval_status === 'approved') {
            return redirect()
                ->route('admin.discipleship.ccl-sessions.index', $discipleship)
                ->with('error', 'Approved sessions cannot be edited.');
        }

        return view(
            'admin.discipleship.ccl-sessions.edit',
            compact('discipleship', 'cclSession')
        );
    }

    public function update(Request $request, Discipleship $discipleship, int $session)
    {
        $data = $request->validate([
            'lesson_number' => ['required', 'integer', 'between:1,10'],
            'session_date' => ['required', 'date'],
            'session_conducted' => ['required', 'boolean'],
            'lesson_completed' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        if (!$data['session_conducted'] && $data['lesson_completed']) {
            throw ValidationException::withMessages([
                'lesson_completed' =>
                    'A lesson cannot be completed if the session was not conducted.',
            ]);
        }

        $cclSession = $discipleship->cclSessions()
            ->whereKey($session)
            ->firstOrFail();

        if ($cclSession->approval_status === 'approved') {
            return redirect()
                ->route('admin.discipleship.ccl-sessions.index', $discipleship)
                ->with('error', 'Approved sessions cannot be edited.');
        }

        $completed = (bool) $data['lesson_completed'];

        $cclSession->update([
            'lesson_number' => $data['lesson_number'],
            'session_date' => $data['session_date'],
            'session_conducted' => $data['session_conducted'],
            'lesson_completed' => $completed,
            'approval_status' => $completed ? 'pending' : 'not_required',
            'reviewed_by' => null,
            'reviewed_at' => null,
            'rejection_reason' => null,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.discipleship.ccl-sessions.index', $discipleship)
            ->with('success', 'CCL session updated successfully.');
    }

    public function destroy(Discipleship $discipleship, int $session)
    {
        $cclSession = $discipleship->cclSessions()
            ->whereKey($session)
            ->firstOrFail();

        if ($cclSession->approval_status === 'approved') {
            return redirect()
                ->route('admin.discipleship.ccl-sessions.index', $discipleship)
                ->with('error', 'Approved sessions cannot be deleted.');
        }

        $cclSession->delete();

        return redirect()
            ->route('admin.discipleship.ccl-sessions.index', $discipleship)
            ->with('success', 'CCL session deleted successfully.');
    }

    public function approve(Discipleship $discipleship, int $session)
    {
        DB::transaction(function () use ($discipleship, $session) {

            $cclSession = $discipleship->cclSessions()
                ->whereKey($session)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cclSession->approval_status !== 'pending') {
                throw ValidationException::withMessages([
                    'approval' => 'Only pending CCL sessions can be approved.',
                ]);
            }

            if (!$cclSession->session_conducted || !$cclSession->lesson_completed) {
                throw ValidationException::withMessages([
                    'approval' => 'Only conducted sessions with completed lessons can be approved.',
                ]);
            }

            $alreadyApproved = $discipleship->cclSessions()
                ->where('lesson_number', $cclSession->lesson_number)
                ->where('approval_status', 'approved')
                ->where('id', '!=', $cclSession->id)
                ->exists();

            if ($alreadyApproved) {
                throw ValidationException::withMessages([
                    'approval' => 'This disciple already has an approved completion for this lesson.',
                ]);
            }

            $cclSession->update([
                'approval_status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);
        });

        return redirect()
            ->route('admin.discipleship.ccl-sessions.index', $discipleship)
            ->with('success', 'CCL lesson completion approved successfully.');
    }

    public function reject(Request $request, Discipleship $discipleship, int $session)
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($discipleship, $session, $data) {

            $cclSession = $discipleship->cclSessions()
                ->whereKey($session)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cclSession->approval_status !== 'pending') {
                throw ValidationException::withMessages([
                    'approval' => 'Only pending CCL sessions can be rejected.',
                ]);
            }

            $cclSession->update([
                'approval_status' => 'rejected',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => $data['rejection_reason'],
            ]);
        });

        return redirect()
            ->route('admin.discipleship.ccl-sessions.index', $discipleship)
            ->with('success', 'CCL lesson completion rejected.');
    }

}
