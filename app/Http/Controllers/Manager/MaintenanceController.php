<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $requests = \App\Models\MaintenanceRequest::with(['user', 'room.building'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('manager.maintenance.index', compact('requests'));
    }

    public function resolve(Request $request, \App\Models\MaintenanceRequest $maintenance)
    {
        // the param in route is `{request}` but Laravel might inject the Request object,
        // so we explicitly use $id or $maintenance depending on route binding, but our route
        // parameter is actually {maintenance} or {request}? Let me check web.php.
        // It was Route::post('/maintenance/{request}/resolve', ...) so Laravel binds it. We can just update it safely:

        $maintenance->status = $request->status ?? 'resolved';
        $maintenance->save();

        if ($maintenance->user) {
            $maintenance->user->notify(new \App\Notifications\MaintenanceStatusUpdatedNotification($maintenance));
        }

        return redirect()->back()->with('success', 'Đã cập nhật trạng thái yêu cầu sửa chữa.');
    }
}
