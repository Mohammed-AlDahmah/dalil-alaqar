<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdvertisementService;
use App\Models\Office;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class AdvertisementController extends Controller
{
    public function __construct(protected AdvertisementService $advertisementService)
    {
        $this->middleware('permission:advertisements.view')->only(['index', 'show']);
        $this->middleware('permission:advertisements.create')->only(['create', 'store']);
        $this->middleware('permission:advertisements.update')->only(['edit', 'update', 'activate', 'deactivate']);
        $this->middleware('permission:advertisements.delete')->only(['destroy']);
    }

    public function index(Request $request): Response
    {
        $perPage = $request->input('per_page', 10);
        $ads = $this->advertisementService->paginate($perPage, ['office:id,name']);

        return Inertia::render('Admin/Advertisement/Index', [
            'advertisements' => $ads,
        ]);
    }

    public function create(): Response
    {
        $offices = Office::where('status', 'active')->select('id', 'name')->get();

        return Inertia::render('Admin/Advertisement/Create', [
            'offices' => $offices,
            'positions' => $this->getPositions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'link' => 'nullable|url|max:500',
            'position' => 'required|in:home_top,home_middle,home_bottom,search_page,property_page,sidebar',
            'order' => 'nullable|integer|min:0',
            'office_id' => 'nullable|exists:offices,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
            'status' => 'nullable|in:active,paused,pending',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image');
        }

        $this->advertisementService->create($data);

        return redirect()->route('admin.advertisements.index')
            ->with('success', 'تم إضافة الإعلان بنجاح');
    }

    public function show(int $id): Response
    {
        $advertisement = $this->advertisementService->find($id, ['office:id,name']);

        return Inertia::render('Admin/Advertisement/Show', [
            'advertisement' => $advertisement,
        ]);
    }

    public function edit(int $id): Response
    {
        $advertisement = $this->advertisementService->find($id);
        $offices = Office::where('status', 'active')->select('id', 'name')->get();

        return Inertia::render('Admin/Advertisement/Edit', [
            'advertisement' => $advertisement,
            'offices' => $offices,
            'positions' => $this->getPositions(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'link' => 'nullable|url|max:500',
            'position' => 'required|in:home_top,home_middle,home_bottom,search_page,property_page,sidebar',
            'order' => 'nullable|integer|min:0',
            'office_id' => 'nullable|exists:offices,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
            'status' => 'nullable|in:active,paused,pending,expired',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image');
        }

        $this->advertisementService->update($id, $data);

        return redirect()->route('admin.advertisements.index')
            ->with('success', 'تم تحديث الإعلان بنجاح');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->advertisementService->delete($id);

        return redirect()->route('admin.advertisements.index')
            ->with('success', 'تم حذف الإعلان بنجاح');
    }

    public function activate(int $id): RedirectResponse
    {
        $this->advertisementService->activate($id);
        return back()->with('success', 'تم تفعيل الإعلان بنجاح');
    }

    public function deactivate(int $id): RedirectResponse
    {
        $this->advertisementService->deactivate($id);
        return back()->with('success', 'تم إيقاف الإعلان بنجاح');
    }

    private function getPositions(): array
    {
        return [
            ['value' => 'home_top', 'label' => 'أعلى الصفحة الرئيسية'],
            ['value' => 'home_middle', 'label' => 'وسط الصفحة الرئيسية'],
            ['value' => 'home_bottom', 'label' => 'أسفل الصفحة الرئيسية'],
            ['value' => 'search_page', 'label' => 'صفحة البحث'],
            ['value' => 'property_page', 'label' => 'صفحة العقار'],
            ['value' => 'sidebar', 'label' => 'الشريط الجانبي'],
        ];
    }
}
