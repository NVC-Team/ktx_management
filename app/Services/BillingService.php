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
     * Only bills students whose contract start_date is within or before the billing month.
     * Month format: YYYY-MM
     */
    public function generateInvoicesForMonth($billingMonth)
    {
        // Parse billing month to determine date range
        $billingStart = Carbon::parse($billingMonth . '-01')->startOfMonth();
        $billingEnd = Carbon::parse($billingMonth . '-01')->endOfMonth();

        // Get all monthly usages for the given month
        $usages = MonthlyUsage::where('billing_month', $billingMonth)->get();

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

        // Find all rooms with active contracts that started on or before end of billing month
        $roomsWithActiveContracts = \App\Models\Room::whereHas('beds.contracts', function ($query) use ($billingEnd) {
            $query->where('status', 'active')
                  ->where('start_date', '<=', $billingEnd);
        })->get();

        if ($usages->isEmpty()) {
            // Auto generate mock usage data for testing
            foreach ($roomsWithActiveContracts as $room) {
                $existingUsage = MonthlyUsage::where('room_id', $room->id)
                    ->where('billing_month', $billingMonth)
                    ->first();

                if (!$existingUsage) {
                    $usage = MonthlyUsage::create([
                        'room_id' => $room->id,
                        'billing_month' => $billingMonth,
                        'electric_old' => 100,
                        'electric_new' => 150,
                        'water_old' => 50,
                        'water_new' => 60,
                    ]);
                    $usages->push($usage);
                } else {
                    $usages->push($existingUsage);
                }
            }
        }

        // Track processed rooms to avoid duplicate processing
        $processedRooms = [];

        foreach ($usages as $usage) {
            if (in_array($usage->room_id, $processedRooms)) {
                continue;
            }
            $processedRooms[] = $usage->room_id;

            $room = $usage->room;

            // Calculate total utility cost for the room
            $totalElectricCost = ($usage->electric_new - $usage->electric_old) * $electricRate;
            $totalWaterCost = ($usage->water_new - $usage->water_old) * $waterRate;
            $totalUtilityCost = $totalElectricCost + $totalWaterCost;

            if ($totalUtilityCost <= 0) {
                continue;
            }

            // IMPORTANT: Only get contracts that were active AND started on/before billing month end
            // This prevents billing students who joined after the billing period
            $activeContracts = Contract::whereHas('bed', function ($query) use ($room) {
                $query->where('room_id', $room->id);
            })
            ->where('status', 'active')
            ->where('start_date', '<=', $billingEnd) // Student must have started on or before billing month
            ->get();

            $studentCount = $activeContracts->count();

            if ($studentCount == 0) {
                continue;
            }

            // Split utility cost equally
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
