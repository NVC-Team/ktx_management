<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $requests = \App\Models\MaintenanceRequest::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('student.maintenance.index', compact('requests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('maintenance', 'public');
        }

        $maintenance = \App\Models\MaintenanceRequest::create([
            'user_id' => auth()->id(),
            'room_id' => $request->room_id,
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);

        $managers = \App\Models\User::where('role', 'manager')->get();
        \Illuminate\Support\Facades\Notification::send($managers, new \App\Notifications\NewMaintenanceRequestNotification($maintenance));

        return redirect()->back()->with('success', 'Đã gửi yêu cầu sửa chữa.');
    }
}
