<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $electric = \App\Models\UtilityRate::where('type', 'electric')->latest('effective_date')->first();
        $water = \App\Models\UtilityRate::where('type', 'water')->latest('effective_date')->first();

        $rates = (object) [
            'electricity_rate' => $electric ? $electric->unit_price : 0,
            'water_rate' => $water ? $water->unit_price : 0,
        ];

        return view('admin.settings.index', compact('rates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'electricity_rate' => 'required|numeric',
            'water_rate' => 'required|numeric',
        ]);

        \App\Models\UtilityRate::create([
            'type' => 'electric',
            'unit_price' => $request->electricity_rate,
            'effective_date' => now(),
        ]);

        \App\Models\UtilityRate::create([
            'type' => 'water',
            'unit_price' => $request->water_rate,
            'effective_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Đã cập nhật giá điện nước thành công.');
    }
}
