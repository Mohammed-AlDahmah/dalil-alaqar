<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ConversationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ConversationController extends Controller
{
    public function __construct(
        protected ConversationService $conversationService
    ) {
        $this->middleware('permission:conversations.view')->only(['index', 'show']);
        $this->middleware('permission:conversations.create')->only(['reply', 'close']);
    }

    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $conversations = $this->conversationService->paginate($perPage);

        return Inertia::render('Admin/Conversation/Index', [
            'conversations' => $conversations,
        ]);
    }

    public function show($id)
    {
        $conversation = $this->conversationService->find($id);

        return Inertia::render('Admin/Conversation/Show', [
            'conversation' => $conversation,
        ]);
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'body' => 'required|string',
        ]);

        $this->conversationService->addMessage($id, $request->only(['body', 'sender_type', 'sender_name']));

        return back()->with('success', 'تم إرسال الرسالة بنجاح');
    }

    public function close($id)
    {
        $this->conversationService->close($id);

        return back()->with('success', 'تم إغلاق المحادثة بنجاح');
    }
}
