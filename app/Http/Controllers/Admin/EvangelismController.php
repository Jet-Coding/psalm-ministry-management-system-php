<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evangelism;
use Illuminate\Http\Request;

class EvangelismController extends Controller
{
    public function index()
    {
        $evangelism = Evangelism::latest()->paginate(10);

        $totalReached = Evangelism::count();

        $followUps = Evangelism::where(
            'follow_up_status',
            'pending'
        )->count();

        $attended = Evangelism::where(
            'follow_up_status',
            'attended'
        )->count();

        $totalActivities = Evangelism::distinct()
            ->count('activity_name');

        return view('admin.evangelism.index', compact(
            'evangelism',
            'totalReached',
            'followUps',
            'attended',
            'totalActivities'
        ));
    }

    public function create()
    {
        return view('admin.evangelism.form');
    }

    public function store(Request $request)
    {
        // We will add validation and saving logic next.
    }

    public function show(Evangelism $evangelism)
    {
        return view('admin.evangelism.show', compact('evangelism'));
    }

    public function edit(Evangelism $evangelism)
    {
        return view('admin.evangelism.form', compact('evangelism'));
    }

    public function update(Request $request, Evangelism $evangelism)
    {
        // We will add update logic next.
    }

    public function destroy(Evangelism $evangelism)
    {
        $evangelism->delete();

        return redirect()
            ->route('admin.evangelism.index')
            ->with('success', 'Evangelism record deleted successfully.');
    }
}
