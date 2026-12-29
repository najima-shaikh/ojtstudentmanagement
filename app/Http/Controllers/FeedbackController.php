<?php

namespace App\Http\Controllers;

use App\Models\FeedbackComplaint;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isAdmin = $user->hasAnyRole(['super_admin', 'school_admin', 'principal']);
        $items = FeedbackComplaint::with('user')
            ->when(!$isAdmin, fn ($q) => $q->where('user_id', $user->id))
            ->latest('id')->paginate(15);
        return view('modules.feedback.index', compact('items', 'isAdmin'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:feedback,complaint'],
            'category' => ['required', 'string', 'max:60'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'is_anonymous' => ['nullable', 'boolean'],
        ]);
        FeedbackComplaint::create([
            'user_id' => $request->boolean('is_anonymous') ? null : auth()->id(),
            'type' => $data['type'],
            'category' => $data['category'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'is_anonymous' => $request->boolean('is_anonymous'),
            'status' => 'open',
        ]);
        return back()->with('success', 'Submitted successfully.');
    }

    public function respond(Request $request, FeedbackComplaint $feedback)
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,in_review,resolved,closed'],
            'admin_response' => ['nullable', 'string'],
        ]);
        $feedback->update($data);
        return back()->with('success', 'Response updated.');
    }
}
