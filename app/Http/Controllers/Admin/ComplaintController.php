<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ComplaintService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ComplaintController extends Controller
{
    public function __construct(
        protected ComplaintService $complaintService
    ) {
        $this->middleware('permission:complaints.view')->only(['index', 'show']);
        $this->middleware('permission:complaints.update')->only(['reply', 'updateStatus']);
    }

    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $complaints = $this->complaintService->paginate($perPage);

        return Inertia::render('Admin/Complaint/Index', [
            'complaints' => $complaints,
        ]);
    }

    public function show($id)
    {
        $complaint = $this->complaintService->find($id);

        return Inertia::render('Admin/Complaint/Show', [
            'complaint' => $complaint,
        ]);
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'admin_reply' => 'required|string',
        ]);

        $this->complaintService->reply($id, $request->input('admin_reply'));

        return back()->with('success', 'تم إرسال الرد بنجاح');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:new,in_progress,resolved,closed',
        ]);

        $this->complaintService->updateStatus($id, $request->input('status'));

        return back()->with('success', 'تم تحديث حالة الشكوى بنجاح');
    }
}
