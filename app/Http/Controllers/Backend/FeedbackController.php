<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Feedback;
use App\Models\FeedbackNew;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function feedbackList(Request $request){
        $query = Feedback::with('agent');

        // Apply filters
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        if ($request->filled('date_range')) {
            switch ($request->date_range) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'yesterday':
                    $query->whereDate('created_at', today()->subDay());
                    break;
                case 'last_week':
                    $query->whereBetween('created_at', [now()->subWeek(), now()]);
                    break;
                case 'last_month':
                    $query->whereBetween('created_at', [now()->subMonth(), now()]);
                    break;
                case 'custom':
                    if ($request->filled('from_date') && $request->filled('to_date')) {
                        $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
                    }
                    break;
            }
        }

        $feedbacks = $query->orderBy('created_at', 'desc')->paginate(6);

        return response()->json([
            'status' => 200,
            'message' => 'Feedback list fetched successfully.',
            'data' => $feedbacks
        ]);
    }

    public function agentFeedback(){
        $user_id = Auth::id(); 
        $feedbacks = Feedback::where('user_id', $user_id)->get(); 
        return response()->json([
            'status' => 200,
            'feedbacks' => $feedbacks
        ]);
    }

    public function submit(Request $request){
        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
            'form_id' => 'nullable|string|max:255'
        ]);

        FeedbackNew::create($validated);

        return response()->json(['message' => 'Feedback submitted successfully']);
    }

}
