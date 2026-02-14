<?php

namespace App\Http\Controllers;

use App\Models\FeedbackToken;
use App\Models\FeedbackResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FeedbackController extends Controller
{
    public function show($token)
    {
        $fbToken = FeedbackToken::where('token', $token)->firstOrFail();

        if ($fbToken->isUsed()) {
            return view('feedback.error', ['message' => 'تم استخدام هذا الرابط مسبقاً. شكراً لك!']);
        }

        if ($fbToken->isExpired()) {
            return view('feedback.error', ['message' => 'عذراً، انتهت صلاحية هذا الرابط.']);
        }

        return view('feedback.form', compact('fbToken'));
    }

    public function store(Request $request, $token)
    {
        $fbToken = FeedbackToken::where('token', $token)->firstOrFail();

        if ($fbToken->isUsed() || $fbToken->isExpired()) {
            return back()->with('error', 'الرابط غير صالح');
        }

        $request->validate([
            'rating_overall' => 'required|integer|min:1|max:5',
            'rating_cleanliness' => 'nullable|integer|min:1|max:5',
            'rating_staff' => 'nullable|integer|min:1|max:5',
            'rating_quiet' => 'nullable|integer|min:1|max:5',
            'rating_internet' => 'nullable|integer|min:1|max:5',
            'comment' => 'nullable|string',
            'wants_contact' => 'boolean',
        ]);

        FeedbackResponse::create([
            'session_id' => $fbToken->session_id,
            'feedback_token_id' => $fbToken->id,
            'rating_overall' => $request->rating_overall,
            'rating_cleanliness' => $request->rating_cleanliness,
            'rating_staff' => $request->rating_staff,
            'rating_quiet' => $request->rating_quiet,
            'rating_internet' => $request->rating_internet,
            'comment' => $request->comment,
            'wants_contact' => $request->has('wants_contact'),
        ]);

        $fbToken->update(['used_at' => now()]);

        return view('feedback.thanks');
    }
}
