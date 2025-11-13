<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alphalist;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\AlphalistExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\History; // ✅ para sa logging
use Illuminate\Support\Facades\Log; // ✅ optional logging sa laravel.log

class AlphalistController extends Controller
{
    /**
     * Display a listing of the Alphalist records with optional filters.
     */
    public function index(Request $request)
    {
        $query = Alphalist::query();

        $gender = $request->input('gender', 'all');
        $search = $request->input('search');

        // Filter by gender
        if ($gender !== 'all') {
            $query->where('gender', $gender);
        }

        // Filter by civil status
        if ($request->filled('civil_status')) {
            $query->where('civil_status', $request->civil_status);
        }

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('rank', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('middle_name', 'LIKE', "%{$search}%")
                    ->orWhere('qual', 'LIKE', "%{$search}%")
                    ->orWhere('badge_number', 'LIKE', "%{$search}%")
                    ->orWhere('birthdate', 'LIKE', "%{$search}%")
                    ->orWhere('date_entered_service', 'LIKE', "%{$search}%")
                    ->orWhere('designation', 'LIKE', "%{$search}%")
                    ->orWhere('designation_date', 'LIKE', "%{$search}%")
                    ->orWhere('last_promotion_date', 'LIKE', "%{$search}%")
                    ->orWhere('degree_course', 'LIKE', "%{$search}%")
                    ->orWhere('trainigs', 'LIKE', "%{$search}%")
                    ->orWhere('pstatus', 'LIKE', "%{$search}%")
                    ->orWhere('pstatus_date', 'LIKE', "%{$search}%")
                    ->orWhere('rank_status', 'LIKE', "%{$search}%")
                    ->orWhere('unit', 'LIKE', "%{$search}%")
                    ->orWhere('sub_unit', 'LIKE', "%{$search}%")
                    ->orWhere('station', 'LIKE', "%{$search}%")
                    ->orWhere('gender', 'LIKE', "%{$search}%")
                    ->orWhere('civil_status', 'LIKE', "%{$search}%")
                    ->orWhere('religion', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone_number', 'LIKE', "%{$search}%")
                    ->orWhere('tin', 'LIKE', "%{$search}%")
                    ->orWhere('gsis_number', 'LIKE', "%{$search}%")
                    ->orWhere('philhealth_number', 'LIKE', "%{$search}%")
                    ->orWhere('pagibig_number', 'LIKE', "%{$search}%") // ✅ added Pag-IBIG search
                    ->orWhere('address', 'LIKE', "%{$search}%");
            });
        }

        $records = $query->get();
        $records = $query->orderBy('created_at', 'desc')->get();
        return view('records.AlphalistRecords', compact('records', 'gender', 'search'));
    }

    /**
     * Show the form for creating a new record.
     */
    public function create()
    {
        return view('records.createAlphalistRecord');
    }

    /**
     * Store a newly created record in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateRecord($request);
        $record = Alphalist::create($validated);

        History::create([
            'module' => 'Alphalist Records',
            'action' => 'Created',
            'details' => "Created Alphalist Record: {$record->last_name}, {$record->first_name}",
            'user_id' => auth()->id(),
        ]);

        Log::info("New Alphalist record created", $record->toArray());

        return redirect()->route('alphalist.index')
            ->with('success', 'Record added successfully!');
    }


    /**
     * Display a single Alphalist record.
     */
    public function show($id)
    {
        $record = Alphalist::findOrFail($id);
        return view('records.viewAlphalistRecord', compact('record'));
    }

    /**
     * Show the form for editing a record.
     */
    public function edit($id)
    {
        $record = Alphalist::findOrFail($id);
        return view('records.editAlphalistRecords', compact('record'));
    }

    /**
     * Update the specified record in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $this->validateRecord($request);
        $record = Alphalist::findOrFail($id);
        $record->update($validated);

        // ✅ log sa history
        History::create([
            'module' => 'Alphalist Records',
            'action' => 'Updated',
            'details' => "Updated Alphalist Record: {$record->last_name}, {$record->first_name}",
            'user_id' => auth()->id(),
        ]);

        Log::notice("Alphalist record updated", $record->toArray());

        return redirect()->route('alphalist.index')
            ->with('success', 'Record updated successfully!');
    }

    /**
     * Bulk delete selected records.
     */
    public function bulkDelete(Request $request)
    {
        $ids = explode(',', $request->ids);

        if (!empty($ids)) {
            $records = Alphalist::whereIn('id', $ids)->get();

            foreach ($records as $record) {
                History::create([
                    'module' => 'Alphalist Records',
                    'action' => 'Deleted',
                    'details' => "Deleted Alphalist Record: {$record->last_name}, {$record->first_name}",
                    'user_id' => auth()->id(),
                ]);

                Log::warning("Alphalist record deleted", $record->toArray());
            }

            Alphalist::whereIn('id', $ids)->delete();
        }

        return redirect()->route('alphalist.index')
            ->with('danger', 'The selected record(s) have been successfully deleted.');
    }

    /**
     * Download all records as PDF.
     */
    public function downloadPdf()
    {
        $records = Alphalist::all();

        $pdf = Pdf::loadView('records.alphalistPdf', compact('records'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('alphalist_records.pdf');
    }

    /**
     * Download filtered records as Excel.
     */
    public function downloadExcel(Request $request)
    {
        $filters = [
            'gender' => $request->input('gender', 'all'),
            'civil_status' => $request->input('civil_status'),
        ];

        return Excel::download(new AlphalistExport($filters), 'alphalist_records.xlsx');
    }

    /**
     * Export selected records only to Excel.
     */
    public function exportSelectedExcel(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->route('alphalist.index')
                ->with('danger', 'No records selected for export.');
        }

        return Excel::download(new AlphalistExport(['ids' => $ids]), 'selected_alphalist_records.xlsx');
    }

    /**
     * Private method for validating a record.
     */
    private function validateRecord(Request $request)
    {
        return $request->validate([
            'rank' => 'required|string|max:50',
            'last_name' => 'required|string|max:100',
            'first_name' => 'required|string|max:100',
            'middle_name' => 'required|string|max:100',
            'qual' => 'required|string|max:100',
            'badge_number' => 'required|string|max:50',
            'birthdate' => 'required|date',
            'date_entered_service' => 'required|date',
            'designation' => 'required|string|max:100',
            'designation_date' => 'required|date',
            'last_promotion_date' => 'required|date',
            'degree_course' => 'required|string|max:100',
            'trainigs' => 'required|string|max:255',
            'pstatus' => 'required|string|max:50',
            'pstatus_date' => 'required|date',
            'rank_status' => 'required|string|max:50',
            'unit' => 'required|string|max:100',
            'sub_unit' => 'required|string|max:100',
            'station' => 'required|string|max:100',
            'gender' => 'required|string|max:20',
            'civil_status' => 'required|string|max:50',
            'religion' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone_number' => 'required|numeric|digits:11',
            'tin' => 'required|numeric|digits_between:9,12',
            'gsis_number' => 'required|numeric|digits:10',
            'philhealth_number' => 'required|numeric|digits:12',
            'pagibig_number' => 'required|numeric|digits:12',
            'address' => 'required|string|max:255',
        ]);
    }

}
