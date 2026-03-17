<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\Bed;
use App\Models\Contract;

class ContractService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    /**
     * Approve a contract and assign a bed to a student.
     * Uses pessimistic locking to prevent double booking.
     */
    public function approveContract($bedId, $userId, $startDate, $endDate)
    {
        try {
            DB::beginTransaction();

            // Pessimistic Locking to avoid race condition
            $bed = Bed::where('id', $bedId)->lockForUpdate()->first();

            if (!$bed || $bed->status !== 'available') {
                throw new \Exception('Giường đã có người đặt hoặc đang bảo trì.');
            }

            // Update bed status
            $bed->status = 'occupied';
            $bed->save();

            // Get current room price
            $room = $bed->room;
            $roomType = $room->roomType;
            $currentPrice = $roomType->base_price;

            // Create contract
            $contract = Contract::create([
                'user_id' => $userId,
                'bed_id' => $bedId,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => 'active',
                'room_price_at_signing' => $currentPrice,
            ]);

            DB::commit();

            // Dispatch event (we will create this event later)
            // event(new \App\Events\ContractApprovedEvent($contract));

            return $contract;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
