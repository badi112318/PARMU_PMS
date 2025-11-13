<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\History;
use App\Models\Alphalist;
use App\Models\Personnel;

class HistoryController extends Controller
{
    /**
     * Display a listing of the deleted records for both Alphalist and Personnel.
     */
    public function index(Request $request)
    {
        // Get filters
        $search = $request->input('search');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        /**
         * ===============================
         *  ALPHALIST DELETED RECORDS
         * ===============================
         */
        $alphalistQuery = Alphalist::onlyTrashed();

        if ($search) {
            $alphalistQuery->where(function ($q) use ($search) {
                $q->where('rank', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('qual', 'like', "%{$search}%")
                    ->orWhere('badge_number', 'like', "%{$search}%")
                    ->orWhere('birthdate', 'like', "%{$search}%")
                    ->orWhere('date_entered_service', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhere('designation_date', 'like', "%{$search}%")
                    ->orWhere('last_promotion_date', 'like', "%{$search}%")
                    ->orWhere('degree_course', 'like', "%{$search}%")
                    ->orWhere('pstatus', 'like', "%{$search}%")
                    ->orWhere('pstatus_date', 'like', "%{$search}%")
                    ->orWhere('rank_status', 'like', "%{$search}%")
                    ->orWhere('unit', 'like', "%{$search}%")
                    ->orWhere('sub_unit', 'like', "%{$search}%")
                    ->orWhere('station', 'like', "%{$search}%")
                    ->orWhere('gender', 'like', "%{$search}%")
                    ->orWhere('civil_status', 'like', "%{$search}%")
                    ->orWhere('religion', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhere('tin', 'like', "%{$search}%")
                    ->orWhere('gsis_number', 'like', "%{$search}%")
                    ->orWhere('philhealth_number', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }


        if ($fromDate && $toDate) {
            $alphalistQuery->whereBetween('deleted_at', [$fromDate, $toDate]);
        }

        $alphalists = $alphalistQuery->latest('deleted_at')->get();


        /**
         * ===============================
         *  PERSONNEL DELETED RECORDS
         * ===============================
         */
        $personnelQuery = Personnel::onlyTrashed();

        if ($search) {
            $personnelQuery->where(function ($q) use ($search) {
                $q->where('rank', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('birth_date', 'like', "%{$search}%")
                    ->orWhere('age', 'like', "%{$search}%")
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

        if ($fromDate && $toDate) {
            $personnelQuery->whereBetween('deleted_at', [$fromDate, $toDate]);
        }

        $personnels = $personnelQuery->latest('deleted_at')->get();


        /**
         * ===============================
         *  HISTORY LOGS (optional)
         * ===============================
         */
        $histories = History::with('user')
            ->latest()
            ->get();

        /**
         * ===============================
         *  RETURN VIEW
         * ===============================
         */
        return view('history', compact(
            'alphalists',
            'personnels',
            'histories',
            'search',
            'fromDate',
            'toDate'
        ));
    }
}
