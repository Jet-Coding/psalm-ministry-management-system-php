<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DistrictController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('districts')
            ->leftJoin('campuses', 'districts.id', '=', 'campuses.district_id')
            ->select(
                'districts.id',
                'districts.district_name',
                'districts.location',
                'districts.status',
                DB::raw('COUNT(campuses.id) as campuses_count')
            )
            ->groupBy(
                'districts.id',
                'districts.district_name',
                'districts.location',
                'districts.status'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('districts.district_name', 'like', "%{$search}%")
                  ->orWhere('districts.location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('districts.status', $request->status);
        }

        if ($request->campus_status === 'with_campuses') {
            $query->havingRaw('COUNT(campuses.id) > 0');
        } elseif ($request->campus_status === 'without_campuses') {
            $query->havingRaw('COUNT(campuses.id) = 0');
        }

        $districts = $query
            ->orderBy('districts.district_name')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total_districts' => DB::table('districts')->count(),
            'total_campuses' => DB::table('campuses')->count(),
            'active_districts' => DB::table('districts')
                ->where('status', 'active')->count(),
            'districts_with_campuses' => DB::table('campuses')
                ->distinct('district_id')
                ->count('district_id'),
        ];

        $districtPerformance = collect();

        return view('admin.districts.index', compact(
            'districts',
            'stats',
            'districtPerformance'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'district_name' => [
                'required',
                'string',
                'max:255',
                'unique:districts,district_name',
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        DB::table('districts')->insert([
            'district_name' => $data['district_name'],
            'location' => $data['location'] ?? null,
            'status' => $data['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.districts.index')
            ->with('success', 'District created successfully.');
    }

    public function update(Request $request, $id)
    {
        $district = DB::table('districts')->where('id', $id)->first();

        abort_unless($district, 404);

        $data = $request->validate([
            'district_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('districts', 'district_name')->ignore($id),
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        DB::table('districts')
            ->where('id', $id)
            ->update([
                'district_name' => $data['district_name'],
                'location' => $data['location'] ?? null,
                'status' => $data['status'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.districts.index')
            ->with('success', 'District updated successfully.');
    }

    public function destroy($id)
    {
        $district = DB::table('districts')->where('id', $id)->first();

        abort_unless($district, 404);

        $campusCount = DB::table('campuses')
            ->where('district_id', $id)
            ->count();

        if ($campusCount > 0) {
            return redirect()
                ->route('admin.districts.index')
                ->with('error', 'This district has assigned campuses. Deactivate it instead of deleting it.');
        }

        DB::table('districts')->where('id', $id)->delete();

        return redirect()
            ->route('admin.districts.index')
            ->with('success', 'District deleted successfully.');
    }
}
