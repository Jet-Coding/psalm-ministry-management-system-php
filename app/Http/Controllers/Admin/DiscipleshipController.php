<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discipleship;
use Illuminate\Http\Request;
use App\Models\CclLeader;

class DiscipleshipController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Discipleship::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('campus', 'like', "%{$search}%");
            });
        }

        $disciples = $query->latest()->paginate(10)->withQueryString();

        return view('admin.discipleship.index', compact('disciples'));
    }

    public function create()
    {
        $leaders = CclLeader::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.discipleship.form', compact('leaders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:discipleship,email',
            'phone' => 'required|string',
            'campus' => 'nullable|string',
            'address' => 'nullable|string',
            'ccl_leader_id' => ['nullable', 'exists:ccl_leaders,id'],
        ]);

        Discipleship::create($data);

        return redirect()->route('admin.discipleship.index')
            ->with('success', 'Discipleship created successfully.');
    }

    public function show(Discipleship $discipleship)
    {
        $discipleship->load('cclLeader');

        $sessions = $discipleship->cclSessions()
            ->with(['submitter', 'reviewer'])
            ->latest('session_date')
            ->get();

        $approvedLessons = $sessions
            ->where('approval_status', 'approved')
            ->where('session_conducted', true)
            ->where('lesson_completed', true)
            ->pluck('lesson_number')
            ->unique()
            ->sort()
            ->values();

        $completedLessons = $approvedLessons->count();

        $progressPercentage = ($completedLessons / 10) * 100;

        $ccl5Decision = $approvedLessons->contains(5);

        $ccl10Graduated = $completedLessons === 10;

        return view('admin.discipleship.show', compact(
            'discipleship',
            'sessions',
            'approvedLessons',
            'completedLessons',
            'progressPercentage',
            'ccl5Decision',
            'ccl10Graduated'
        ));
    }

    public function edit(Discipleship $discipleship)
    {
        $leaders = CclLeader::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.discipleship.form', compact(
            'discipleship',
            'leaders'
        ));
    }

    public function update(Request $request, Discipleship $discipleship)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:discipleship,email,' . $discipleship->id,
            'phone' => 'required|string',
            'campus' => 'nullable|string',
            'address' => 'nullable|string',
            'ccl_leader_id' => ['nullable', 'exists:ccl_leaders,id'],
        ]);

        $discipleship->update($data);

        return redirect()->route('admin.discipleship.index')
            ->with('success', 'Discipleship updated successfully.');
    }

    public function destroy(Discipleship $discipleship)
    {
        $discipleship->delete();

        return back()->with('success', 'Discipleship deleted successfully.');
    }
}
