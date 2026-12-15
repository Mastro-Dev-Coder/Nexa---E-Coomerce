<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'threshold' => Settings::lowStockThreshold(),
            'target' => Settings::restockTarget(),
            'customThresholds' => Product::whereNotNull('low_stock_threshold')->count(),
            'lowStockCount' => Product::lowStock()->count(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'low_stock_threshold' => ['required', 'integer', 'min:0', 'max:10000'],
            'restock_target' => ['required', 'integer', 'min:1', 'max:100000', 'gte:low_stock_threshold'],
        ], [
            'restock_target.gte' => 'Le scorte obiettivo devono essere uguali o superiori alla soglia di avviso.',
        ]);

        Settings::put(Settings::LOW_STOCK_THRESHOLD, (int) $data['low_stock_threshold']);
        Settings::put(Settings::RESTOCK_TARGET, (int) $data['restock_target']);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Impostazioni delle scorte salvate.');
    }
}
