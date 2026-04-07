<?php

namespace App\Services;

use App\Models\MonthlyUsage;
use App\Models\UtilityRate;
use App\Models\Contract;
use App\Models\Invoice;
use Carbon\Carbon;

class BillingService
{
    public function __construct()
    {
    }

    /**
     * Generate invoices for all students in active contracts for a specific month.
     * Requires MonthlyUsage data to have been entered by Manager first.
     * Month format: YYYY-MM
     */
    public function generateInvoicesForMonth($billingMonth)
    {
        $billingEnd = Carbon::parse($billingMonth . '-01')->endOfMonth();

        // Get all monthly usages for the given month (entered by manager)
        $usages = MonthlyUsage::where('billing_month', $billingMonth)->get();

        if ($usages->isEmpty()) {
            return 0;
        }

        // Get current active utility rates
        $electricRate = UtilityRate::where('type', 'electric')
            ->where('effective_date', '<=', now())
            ->orderBy('effective_date', 'desc')
            ->first()->unit_price ?? 3500;

        $waterRate = UtilityRate::where('type', 'water')
            ->where('effective_date', '<=', now())
            ->orderBy('effective_date', 'desc')
            ->first()->unit_price ?? 20000;

        $invoicesGenerated = 0;

        // Track processed rooms to avoid duplicate processing
        $processedRooms = [];

        foreach ($usages as $usage) {
            if (in_array($usage->room_id, $processedRooms)) {
                continue;
            }
            $processedRooms[] = $usage->room_id;

            $room = $usage->room;

            // Calculate total utility cost for the room
            $electricUsed = $usage->electric_new - $usage->electric_old;
            $waterUsed = $usage->water_new - $usage->water_old;

            $totalElectricCost = $electricUsed * $electricRate;
            $totalWaterCost = $waterUsed * $waterRate;
            $totalUtilityCost = $totalElectricCost + $totalWaterCost;

            // Get active contracts for this room that started on/before billing month end
            $activeContracts = Contract::whereHas('bed', function ($query) use ($room) {
                $query->where('room_id', $room->id);
            })
            ->where('status', 'active')
            ->where('start_date', '<=', $billingEnd)
            ->get();

            $studentCount = $activeContracts->count();

            if ($studentCount == 0) {
                continue;
            }

            // Split utility cost equally among students
            $utilityFeePerStudent = round($totalUtilityCost / $studentCount, 2);

            foreach ($activeContracts as $contract) {
                // Check if invoice already exists
                $existingInvoice = Invoice::where('contract_id', $contract->id)
                    ->where('billing_month', $billingMonth)
                    ->first();

                if (!$existingInvoice) {
                    Invoice::create([
                        'user_id' => $contract->user_id,
                        'contract_id' => $contract->id,
                        'billing_month' => $billingMonth,
                        'room_fee' => $contract->room_price_at_signing,
                        'utility_fee' => $utilityFeePerStudent,
                        'total_amount' => $contract->room_price_at_signing + $utilityFeePerStudent,
                        'status' => 'unpaid',
                        'due_date' => now()->addDays(10)->toDateString(),
                    ]);
                    $invoicesGenerated++;
                }
            }
        }

        return $invoicesGenerated;
    }
}
