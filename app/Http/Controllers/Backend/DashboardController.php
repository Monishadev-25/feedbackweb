<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard(Request $request){
        // Overall Ratings
        $feedback = Feedback::get();
        $totalReviews = $feedback->count();
        $averageRating = $totalReviews > 0 ? round($feedback->sum('rating') / $totalReviews, 1) : 0;

        $ratings = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $feedback->where('rating', $i)->count();
            $ratings[$i] = [
                'count' => $count,
                'percentage' => $totalReviews > 0 ? round(($count * 100) / $totalReviews, 1) : 0,
            ];
        }

        // Graph Filtering Logic
        $dateFilter = $request->input('date_filter', 'this_week');
        $selectedAgentIds = $request->input('agent_ids', []);
        if (!is_array($selectedAgentIds)) {
            $selectedAgentIds = [$selectedAgentIds];
        }

        switch ($dateFilter) {
            case 'previous_week':
                $startDate = Carbon::now()->subWeek()->startOfWeek();
                $endDate = Carbon::now()->subWeek()->endOfWeek();
                break;
            case 'this_month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            case 'custom':
                $startDate = Carbon::parse($request->input('start_date'));
                $endDate = Carbon::parse($request->input('end_date'));
                break;
            case 'this_week':
            default:
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;
        }

        $labels = [];
        $period = new \DatePeriod($startDate, new \DateInterval('P1D'), (clone $endDate)->modify('+1 day'));
        foreach ($period as $date) {
            $labels[] = $date->format('Y-m-d');
        }

        $ratingsTrend = [];

        if (!empty($selectedAgentIds)) {
            $agents = User::whereIn('id', $selectedAgentIds)->get();
            foreach ($agents as $agent) {
                $agentRatings = DB::table('feedback')
                    ->select(DB::raw('DATE(created_at) as date'), DB::raw('AVG(rating) as avg_rating'))
                    ->where('user_id', $agent->id)
                    ->whereNull('deleted_at')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->groupBy(DB::raw('DATE(created_at)'))
                    ->get();
                $ratingsTrend[$agent->name] = collect($agentRatings)->keyBy('date');
            }
        } else {
            $combinedRatings = DB::table('feedback')
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('AVG(rating) as avg_rating'))
                ->whereNull('deleted_at')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy(DB::raw('DATE(created_at)'))
                ->get();
            $ratingsTrend['All Agents'] = collect($combinedRatings)->keyBy('date');
            $agents = User::all();
        }

        return response()->json([
            'status' => 200,
            'message' => 'Dashboard data fetched successfully',
            'data' => [
                'ratings' => $ratings,
                'total_reviews' => $totalReviews,
                'average_rating' => $averageRating,
                'labels' => $labels,
                'ratings_trend' => $ratingsTrend,
                'agents' => $agents->map(function ($agent) {
                    return [
                        'id' => $agent->id,
                        'name' => $agent->name
                    ];
                }),
                'selected_agent_ids' => $selectedAgentIds,
                'date_filter' => $dateFilter,
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ]
        ]);
    }

    public function agentDashboard(Request $request){
        $authUser = Auth::user();

        // Date Filtering
        $dateFilter = $request->input('date_filter', 'this_week');
        switch ($dateFilter) {
            case 'previous_week':
                $startDate = Carbon::now()->subWeek()->startOfWeek();
                $endDate = Carbon::now()->subWeek()->endOfWeek();
                break;
            case 'this_month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            case 'custom':
                $startDate = Carbon::parse($request->input('start_date'));
                $endDate = Carbon::parse($request->input('end_date'));
                break;
            case 'this_week':
            default:
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;
        }

        // Feedback by authenticated user
        $feedback = Feedback::where('user_id', $authUser->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $totalReviews = $feedback->count();
        $averageRating = $totalReviews > 0 ? round($feedback->sum('rating') / $totalReviews, 1) : 0;

        // Ratings breakdown
        $ratings = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $feedback->where('rating', $i)->count();
            $ratings[$i] = [
                'count' => $count,
                'percentage' => $totalReviews > 0 ? round(($count * 100) / $totalReviews, 1) : 0,
            ];
        }

        // Trend chart data
        $userRatings = DB::table('feedback')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('AVG(rating) as avg_rating'))
            ->where('user_id', $authUser->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        $labels = $userRatings->pluck('date')->toArray();
        $ratingsTrend = [$authUser->name => $userRatings->keyBy('date')];

        return response()->json([
            'status' => 200,
            'message' => 'Agent dashboard data fetched successfully',
            'data' => [
                'total_reviews' => $totalReviews,
                'average_rating' => $averageRating,
                'ratings' => $ratings,
                'ratings_trend' => $ratingsTrend,
                'labels' => $labels,
                'date_filter' => $dateFilter,
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ]
        ]);
    }


}
