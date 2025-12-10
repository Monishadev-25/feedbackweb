<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Feedback;
use App\Models\FeedbackNew;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Notifications\LowRatingNotification;

class FeedbackController extends Controller
{
    public function showForm($token){
        $agent = User::where('urltoken', $token)->firstOrFail();
        $setting = Setting::latest()->first();
        return view('admin.feedbackform', compact('agent','setting'));
    }

    public function submitFeedback(Request $request){
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'customer_detail' => 'required|string',
        ]);
        $user = User::findOrFail($request->user_id);

        $feedback = Feedback::create([
            'user_id' => $user->id,
            'rating' => $request->rating,
            'customer_detail' => $request->customer_detail,
            'comment' => $request->comment,
        ]);

        // Notify admin if rating is less than 3
        if ($feedback->rating < 3) {
            $admin = User::where('role', 'admin')->first(); // Adjust condition as needed
            if ($admin) {
                $admin->notify(new LowRatingNotification($user, $feedback));
            }
        }

        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }

    public function feedbackList(Request $request){
        $query = Feedback::with('agent');
        // Apply filters
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->rating) {
            $query->where('rating', $request->rating);
        }

        if ($request->date_range) {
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
                    if ($request->from_date && $request->to_date) {
                        $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
                    }
                    break;
            }
        }

        $feedbacks = $query->orderBy('created_at', 'desc')->paginate(12);

        if ($request->ajax()) {
            return view('partials.feedback_items', compact('feedbacks'))->render();
        }

        $agents = User::where('role','!=','admin')->get();
        return view('admin.feedbackList', compact('feedbacks', 'agents'));
    }


    public function agentFeedback(Request $request){
        $user_id = Auth::id(); 
        $feedbacks = Feedback::where('user_id', $user_id)->paginate(12); 

        if ($request->ajax()) {
            return view('partials.feedback_items', compact('feedbacks'))->render();
        }

        return view('agent.feedback', compact('feedbacks'));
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