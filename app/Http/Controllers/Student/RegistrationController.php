<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Building;
use App\Models\RoomType;
use App\Models\Bed;
use App\Models\Contract;
use Illuminate\Support\Facades\Cache;

class RegistrationController extends Controller
{
    public function index()
    {
        // Get buildings and room types for the registration form
        $buildings = Building::where('gender_type', auth()->user()->gender ?? 'male')->get(); // Fallback to male if no gender, should be updated in real app
        // For simplicity, returning all buildings and room types for now
        $buildings = Building::all();
        $roomTypes = RoomType::all();

        return view('student.registration.index', compact('buildings', 'roomTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'room_type_id' => 'required|exists:room_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'duration_months' => 'required|integer|min:1|max:12',
        ], [
            'start_date.after_or_equal' => 'Ngày bắt đầu thuê phải từ hôm nay trở đi.',
        ]);

        $user = auth()->user();

        // Use a lock to prevent concurrent submissions (double clicks)
        $lock = Cache::lock('register_contract_' . $user->id, 5);
        if (!$lock->get()) {
            return redirect()->back()->with('error', 'Yêu cầu của bạn đang được xử lý, vui lòng không gửi lại nhiều lần.');
        }

        try {
            // Check if user already has an active contract
            $hasActiveContract = Contract::where('user_id', $user->id)
                ->whereIn('status', ['active', 'pending']) // Assuming 'pending' might exist
                ->exists();

            if ($hasActiveContract) {
                return redirect()->back()->with('error', 'Bạn đã có hợp đồng thuê phòng đang hoạt động hoặc chờ duyệt.');
            }

            // Find an available bed in the requested building and room type
            $availableBed = Bed::where('status', 'available')
                ->whereHas('room', function ($q) use ($request) {
                    $q->where('building_id', $request->building_id)
                        ->where('room_type_id', $request->room_type_id);
                })->first();

            if (!$availableBed) {
                return redirect()->back()->with('error', 'Không còn giường trống phù hợp với yêu cầu của bạn.');
            }

            // Create a basic contract using ContractService (or directly for now as 'pending')
            // We'll create it directly as 'pending' for Manager to approve
            $roomType = RoomType::find($request->room_type_id);

            $endDate = \Carbon\Carbon::parse($request->start_date)->addMonths((int) $request->duration_months);

            Contract::create([
                'user_id' => $user->id,
                'bed_id' => $availableBed->id,
                'start_date' => $request->start_date,
                'end_date' => $endDate,
                'status' => 'pending', // Pending approval from manager
                'room_price_at_signing' => $roomType->base_price,
            ]);

            return redirect()->route('student.contracts.index')->with('success', 'Đăng ký phòng thành công. Đang chờ Ban quản lý duyệt.');
        } finally {
            $lock->release();
        }
    }
}
