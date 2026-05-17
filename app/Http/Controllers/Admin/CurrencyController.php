<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class CurrencyController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:currencies.view')->only(['index', 'show']);
        $this->middleware('permission:currencies.create')->only(['create', 'store']);
        $this->middleware('permission:currencies.update')->only(['edit', 'update', 'activate', 'deactivate', 'setDefault']);
        $this->middleware('permission:currencies.delete')->only(['destroy']);
    }

    public function index(Request $request, CurrencyService $currencyService): Response
    {
        $perPage = $request->input('per_page', 15);
        $currencies = $currencyService->paginate($perPage);

        return Inertia::render('Admin/Currency/Index', [
            'currencies' => $currencies,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Currency/Create');
    }

    public function store(Request $request, CurrencyService $currencyService): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:currencies,code',
            'symbol' => 'required|string|max:10',
            'exchange_rate' => 'required|numeric|min:0',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'decimal_places' => 'required|integer|min:0|max:4',
            'position' => 'required|in:before,after',
        ]);

        $currencyService->create($data);

        return redirect()->route('admin.currencies.index')
            ->with('success', 'تم إضافة العملة بنجاح');
    }

    public function edit(int $id, CurrencyService $currencyService): Response
    {
        $currency = $currencyService->find($id);

        return Inertia::render('Admin/Currency/Edit', [
            'currency' => $currency,
        ]);
    }

    public function update(Request $request, int $id, CurrencyService $currencyService): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:currencies,code,' . $id,
            'symbol' => 'required|string|max:10',
            'exchange_rate' => 'required|numeric|min:0',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'decimal_places' => 'required|integer|min:0|max:4',
            'position' => 'required|in:before,after',
        ]);

        $currencyService->update($id, $data);

        return redirect()->route('admin.currencies.index')
            ->with('success', 'تم تحديث العملة بنجاح');
    }

    public function destroy(int $id, CurrencyService $currencyService): RedirectResponse
    {
        try {
            $currencyService->delete($id);
            return redirect()->route('admin.currencies.index')
                ->with('success', 'تم حذف العملة بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function activate(int $id, CurrencyService $currencyService): RedirectResponse
    {
        $currencyService->activate($id);
        return back()->with('success', 'تم تفعيل العملة بنجاح');
    }

    public function deactivate(int $id, CurrencyService $currencyService): RedirectResponse
    {
        $currencyService->deactivate($id);
        return back()->with('success', 'تم تعطيل العملة بنجاح');
    }

    public function setDefault(int $id, CurrencyService $currencyService): RedirectResponse
    {
        $currencyService->setDefault($id);
        return back()->with('success', 'تم تعيين العملة كافتراضية بنجاح');
    }
}
