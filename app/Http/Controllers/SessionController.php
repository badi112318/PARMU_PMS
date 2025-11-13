<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;

class SessionController extends Controller
{
    /**
     * Ipakita ang sessions na may date filter, pagination, at optional hourly breakdown.
     */
    public function index(Request $request)
    {
        // Kunin ang date range mula sa request (defaults: last 7 days)
        $startDate = $request->input('start_date', Carbon::now()->subDays(7)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        // Query para sa sessions sa loob ng date range
        $query = User::whereBetween('last_login', [
            $startDate . ' 00:00:00',
            $endDate . ' 23:59:59'
        ])->orderBy('last_login', 'desc');

        // Recently logged-in users (latest 5 from filtered range)
        $recentUsers = $query->take(5)->get();

        // Paginated sessions list (for the table)
        $paginatedSessions = $query->paginate(10)->withQueryString();

        // Hourly breakdown (only if start and end date are the same)
        $sessions = [];
        if ($startDate === $endDate) {
            // Generate 24-hour slots
            for ($i = 0; $i < 24; $i++) {
                $hourKey = Carbon::parse($startDate)
                    ->copy()
                    ->addHours($i)
                    ->format('Y-m-d H:00');
                $sessions[$hourKey] = [];
            }

            // Group users by hour
            foreach ($recentUsers as $user) {
                $hourKey = Carbon::parse($user->last_login)->format('Y-m-d H:00');
                if (isset($sessions[$hourKey])) {
                    $sessions[$hourKey][] = $user;
                }
            }
        }

        // Return view with all data
        return view('Sessions.Sessions', [
            'sessions' => $sessions, // hourly breakdown (kung applicable)
            'recentUsers' => $recentUsers,
            'paginatedSessions' => $paginatedSessions,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
}
