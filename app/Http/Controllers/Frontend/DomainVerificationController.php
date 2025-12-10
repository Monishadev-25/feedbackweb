<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use App\Models\DomainVerification;

class DomainVerificationController extends Controller
{
    public function index(){
        return view('admin.verifyPage');
    }

    public function startVerification(Request $request){
        $request->validate([
            'domain' => 'required|string'
        ]);

        $url = trim($request->domain);

        // Ensure URL includes protocol
        if (!preg_match('/^https?:\/\//', $url)) {
            $url = 'https://' . $url;
        }

        $token = Str::random(32);

        DomainVerification::updateOrCreate(
            ['domain' => $url, 'user_id' => auth()->id()],
            ['token' => $token, 'verified' => false]
        );

        return response()->json([
            'success' => true,
            'token' => $token
        ]);
    }

    public function checkVerification(){
        $verification = DomainVerification::where('user_id', auth()->id())
            ->where('verified', false)
            ->latest()
            ->first();

        if (!$verification) {
            return response()->json(['success' => false, 'message' => 'No pending verification found.']);
        }

        try {
            $response = Http::withOptions(['allow_redirects' => false])
        ->get($verification->domain);

            $html = $response->body();
           

            // ✅ More flexible regex: order of attributes doesn't matter
            if (preg_match('/<script[^>]+embed-feedback-form\.js[^>]+data-token=["\']'
                . preg_quote($verification->token, '/') . '["\']/i', $html)) {

                $verification->verified = true;
                $verification->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Domain verified successfully!'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Script with token not found on page.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to connect to domain.'
            ]);
        }
    }



}
