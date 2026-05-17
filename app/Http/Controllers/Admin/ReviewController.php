<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReviewService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReviewController extends Controller
{
    public function __construct(
        protected ReviewService $reviewService
    ) {
        $this->middleware('permission:reviews.view')->only(['index', 'show']);
        $this->middleware('permission:reviews.update')->only(['approve', 'reject']);
    }

    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $reviews = $this->reviewService->paginate($perPage);

        return Inertia::render('Admin/Review/Index', [
            'reviews' => $reviews,
        ]);
    }

    public function show($id)
    {
        $review = $this->reviewService->find($id);

        return Inertia::render('Admin/Review/Show', [
            'review' => $review,
        ]);
    }

    public function approve($id)
    {
        $this->reviewService->approve($id);

        return back()->with('success', 'تم اعتماد التقييم بنجاح');
    }

    public function reject($id)
    {
        $this->reviewService->reject($id);

        return back()->with('success', 'تم رفض التقييم بنجاح');
    }
}
