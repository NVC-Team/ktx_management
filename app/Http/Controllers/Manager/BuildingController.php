<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buildings = \App\Models\Building::withCount('rooms')->paginate(10);
        return view('manager.buildings.index', compact('buildings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:buildings,name',
            'gender_type' => 'required|in:male,female,mixed',
        ]);

        \App\Models\Building::create($validated);

        return redirect()->back()->with('success', 'Thêm tòa nhà thành công.');
    }

    public function update(Request $request, string $id)
    {
        $building = \App\Models\Building::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:buildings,name,' . $building->id,
            'gender_type' => 'required|in:male,female,mixed',
        ]);

        $building->update($validated);

        return redirect()->back()->with('success', 'Cập nhật tòa nhà thành công.');
    }

    public function destroy(string $id)
    {
        $building = \App\Models\Building::findOrFail($id);

        if ($building->rooms()->count() > 0) {
            return redirect()->back()->with('error', 'Không thể xóa tòa nhà đã có phòng. Hãy xóa các phòng trước.');
        }

        $building->delete();

        return redirect()->back()->with('success', 'Xóa tòa nhà thành công.');
    }
}
