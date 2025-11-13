<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PersonnelController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Personnel::query();

        // ✅ Search filter across all fields
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('rank', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('birth_date', 'like', "%{$search}%")
                    ->orWhere('unit', 'like', "%{$search}%")
                    ->orWhere('sub_unit', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhere('designation_status', 'like', "%{$search}%")
                    ->orWhere('pstatus', 'like', "%{$search}%")
                    ->orWhere('education', 'like', "%{$search}%")
                    ->orWhere('eligibility', 'like', "%{$search}%")
                    ->orWhere('training', 'like', "%{$search}%")
                    ->orWhere('date_entered_service', 'like', "%{$search}%")
                    ->orWhere('time_in_grade', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // ✅ Order by latest added record
        $personnels = $query->orderBy('created_at', 'desc')->get()->map(function ($personnel) {
            if (!empty($personnel->birth_date)) {
                $personnel->age = Carbon::parse($personnel->birth_date)->age;
            } else {
                $personnel->age = 'N/A';
            }
            return $personnel;
        });

        return view('records.PersonnelRecords', compact('personnels', 'search'));
    }

    public function create()
    {
        return view('records.create_personnel');
    }

    public function store(Request $request)
    {
        $request->validate([
            'rank' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'unit' => 'nullable|string|max:255',
            'sub_unit' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'designation_status' => 'nullable|string|max:255',
            'pstatus' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'eligibility' => 'nullable|string|max:255',
            'training' => 'nullable|string|max:255',
            'date_entered_service' => 'nullable|date',
            'time_in_grade' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
        ]);

        Personnel::create($request->all());

        return redirect()->route('personnel.index')->with('success', 'Personnel added successfully!');
    }

    public function edit($id)
    {
        $personnel = Personnel::findOrFail($id);
        return view('records.edit_personnel_modal', compact('personnel'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'rank' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'unit' => 'nullable|string|max:255',
            'sub_unit' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'designation_status' => 'nullable|string|max:255',
            'pstatus' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'eligibility' => 'nullable|string|max:255',
            'training' => 'nullable|string|max:255',
            'date_entered_service' => 'nullable|date',
            'time_in_grade' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
        ]);

        $personnel = Personnel::findOrFail($id);
        $personnel->update($request->all());

        return redirect()->route('personnel.index')->with('success', 'Personnel updated successfully!');
    }

    public function destroy($id)
    {
        $personnel = Personnel::findOrFail($id);
        $personnel->delete();

        return redirect()->route('personnel.index')->with('success', 'Personnel deleted successfully!');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');
        if (!empty($ids)) {
            Personnel::whereIn('id', $ids)->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function show($id)
    {
        $personnel = Personnel::findOrFail($id);
        $personnel->age = $personnel->birth_date ? \Carbon\Carbon::parse($personnel->birth_date)->age : 'N/A';
        
        return view('records.show_personnel_modal', compact('personnel'));
    }

}
    