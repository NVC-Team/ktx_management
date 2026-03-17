<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contract;
use App\Services\ContractService;
use Illuminate\Support\Facades\DB;

class ContractController extends Controller
{
    protected $contractService;

    public function __construct(ContractService $contractService)
    {
        $this->contractService = $contractService;
    }

    public function index()
    {
        $pendingContracts = Contract::with(['user', 'bed.room.building'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $activeContracts = Contract::with(['user', 'bed.room.building'])
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $pendingCount = $pendingContracts->count();

        return view('manager.contracts.index', compact('pendingContracts', 'activeContracts', 'pendingCount'));
    }

    public function approve(Contract $contract)
    {
        if ($contract->status !== 'pending') {
            return redirect()->back()->with('error', 'Hợp đồng này không ở trạng thái chờ duyệt.');
        }

        try {
            DB::beginTransaction();

            // Pessimistic lock on the bed to prevent race condition
            $bed = \App\Models\Bed::where('id', $contract->bed_id)->lockForUpdate()->first();

            if (!$bed || $bed->status !== 'available') {
                DB::rollBack();
                return redirect()->back()->with('error', 'Giường đã có người đặt hoặc đang bảo trì.');
            }

            // Get current room price
            $roomType = $bed->room->roomType;
            $currentPrice = $roomType->base_price;

            // Update existing contract to active (NOT creating a new one)
            $contract->status = 'active';
            $contract->room_price_at_signing = $currentPrice;
            $contract->save();

            // Update bed status
            $bed->status = 'occupied';
            $bed->save();

            DB::commit();

            // Send notification
            if ($contract->user) {
                $contract->user->notify(new \App\Notifications\ContractStatusUpdatedNotification($contract, 'approved'));
            }

            return redirect()->back()->with('success', 'Đã duyệt hợp đồng thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Lỗi khi duyệt hợp đồng: ' . $e->getMessage());
        }
    }

    public function cancel(Contract $contract)
    {
        if ($contract->status === 'pending') {
            if ($contract->user) {
                $contract->user->notify(new \App\Notifications\ContractStatusUpdatedNotification($contract, 'rejected'));
            }
            $contract->delete();
            return redirect()->back()->with('success', 'Đã từ chối đơn đăng ký.');
        }

        $contract->status = 'cancelled';
        $contract->save();

        if ($contract->bed) {
            $contract->bed->status = 'available';
            $contract->bed->save();
        }

        if ($contract->user) {
            $contract->user->notify(new \App\Notifications\ContractStatusUpdatedNotification($contract, 'cancelled'));
        }

        return redirect()->back()->with('success', 'Đã kết thúc hợp đồng thành công.');
    }
}
