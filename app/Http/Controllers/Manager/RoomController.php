<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = \App\Models\Room::with(['building', 'roomType'])
            ->withCount([
                'beds',
                'beds as occupied_beds_count' => function ($query) {
                    $query->where('status', 'occupied');
                }
            ])
            ->paginate(10);
        $buildings = \App\Models\Building::all();
        $roomTypes = \App\Models\RoomType::all();
        return view('manager.rooms.index', compact('rooms', 'buildings', 'roomTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'building_id' => 'required|exists:buildings,id',
            'room_type_id' => 'required|exists:room_types,id',
        ]);

        \App\Models\Room::create($validated);

        return redirect()->back()->with('success', 'Thêm phòng thành công.');
    }

    public function update(Request $request, string $id)
    {
        $room = \App\Models\Room::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'building_id' => 'required|exists:buildings,id',
            'room_type_id' => 'required|exists:room_types,id',
        ]);

        $room->update($validated);

        return redirect()->back()->with('success', 'Cập nhật phòng thành công.');
    }

    public function destroy(string $id)
    {
        $room = \App\Models\Room::findOrFail($id);

        if ($room->beds()->count() > 0) {
            return redirect()->back()->with('error', 'Không thể xóa phòng đã có giường. Hãy xóa giường trước.');
        }

        $room->delete();

        return redirect()->back()->with('success', 'Xóa phòng thành công.');
    }

    public function generateBeds(Request $request, string $id)
    {
        $room = \App\Models\Room::findOrFail($id);
        $maxOccupancy = $room->roomType->max_occupancy;
        $currentBedsCount = $room->beds()->count();

        if ($currentBedsCount >= $maxOccupancy) {
            return redirect()->back()->with('error', 'Phòng đã đủ số giường tối đa.');
        }

        $bedsToGenerate = $maxOccupancy - $currentBedsCount;

        for ($i = 1; $i <= $bedsToGenerate; $i++) {
            \App\Models\Bed::create([
                'room_id' => $room->id,
                'bed_number' => 'G' . ($currentBedsCount + $i),
                'status' => 'available',
            ]);
        }

        return redirect()->back()->with('success', "Đã tạo thêm {$bedsToGenerate} giường cho phòng {$room->name}.");
    }
}
