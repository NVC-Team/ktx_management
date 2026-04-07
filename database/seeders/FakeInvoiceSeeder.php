<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Building;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Bed;
use App\Models\Contract;
use App\Models\MonthlyUsage;
use App\Models\Invoice;
use App\Models\UtilityRate;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class FakeInvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $studentRole = Role::firstOrCreate(['name' => 'student']);

        // ===== Utility Rates =====
        UtilityRate::firstOrCreate(
            ['type' => 'electric', 'effective_date' => '2026-01-01'],
            ['unit_price' => 3500]
        );
        UtilityRate::firstOrCreate(
            ['type' => 'water', 'effective_date' => '2026-01-01'],
            ['unit_price' => 20000]
        );

        // ===== Room Types =====
        $roomType4 = RoomType::firstOrCreate(
            ['name' => 'Phòng 4 người (Điều hòa)'],
            ['base_price' => 1200000, 'max_occupancy' => 4]
        );
        $roomType8 = RoomType::firstOrCreate(
            ['name' => 'Phòng 8 người (Quạt)'],
            ['base_price' => 600000, 'max_occupancy' => 8]
        );
        $roomType6 = RoomType::firstOrCreate(
            ['name' => 'Phòng 6 người (Quạt + ĐH)'],
            ['base_price' => 900000, 'max_occupancy' => 6]
        );

        // ===== Buildings =====
        $manager = User::where('email', 'manager@ktx.vn')->first();
        $managerId = $manager ? $manager->id : null;

        $buildingA = Building::firstOrCreate(
            ['name' => 'Tòa A (Nam)'],
            ['gender_type' => 'male', 'manager_id' => $managerId]
        );
        $buildingB = Building::firstOrCreate(
            ['name' => 'Tòa B (Nữ)'],
            ['gender_type' => 'female', 'manager_id' => $managerId]
        );
        $buildingC = Building::firstOrCreate(
            ['name' => 'Tòa C (Nam)'],
            ['gender_type' => 'male', 'manager_id' => $managerId]
        );
        $buildingD = Building::firstOrCreate(
            ['name' => 'Tòa D (Nữ)'],
            ['gender_type' => 'female', 'manager_id' => $managerId]
        );

        // ===== Create Students =====
        $studentNames = [
            ['name' => 'Nguyễn Văn An',     'email' => 'sv10@ktx.vn'],
            ['name' => 'Trần Thị Bình',     'email' => 'sv11@ktx.vn'],
            ['name' => 'Lê Hoàng Cường',    'email' => 'sv12@ktx.vn'],
            ['name' => 'Phạm Minh Đức',     'email' => 'sv13@ktx.vn'],
            ['name' => 'Hoàng Thị Em',      'email' => 'sv14@ktx.vn'],
            ['name' => 'Võ Quốc Phong',     'email' => 'sv15@ktx.vn'],
            ['name' => 'Đặng Thị Giang',    'email' => 'sv16@ktx.vn'],
            ['name' => 'Bùi Văn Hải',       'email' => 'sv17@ktx.vn'],
            ['name' => 'Nguyễn Thị Hương',  'email' => 'sv18@ktx.vn'],
            ['name' => 'Trần Quốc Khánh',   'email' => 'sv19@ktx.vn'],
            ['name' => 'Lý Thị Lan',        'email' => 'sv20@ktx.vn'],
            ['name' => 'Đỗ Văn Minh',       'email' => 'sv21@ktx.vn'],
            ['name' => 'Phan Thị Ngọc',     'email' => 'sv22@ktx.vn'],
            ['name' => 'Vũ Đình Phúc',      'email' => 'sv23@ktx.vn'],
            ['name' => 'Cao Xuân Quý',      'email' => 'sv24@ktx.vn'],
            ['name' => 'Mai Thị Thanh',      'email' => 'sv25@ktx.vn'],
            ['name' => 'Hồ Sĩ Tùng',        'email' => 'sv26@ktx.vn'],
            ['name' => 'Ngô Thị Uyên',      'email' => 'sv27@ktx.vn'],
        ];

        $students = [];
        foreach ($studentNames as $s) {
            $student = User::firstOrCreate(
                ['email' => $s['email']],
                [
                    'name' => $s['name'],
                    'password' => Hash::make('password'),
                    'role' => 'student',
                    'status' => true,
                ]
            );
            if (!$student->hasRole('student')) {
                $student->assignRole($studentRole);
            }
            $students[] = $student;
        }

        // Add existing students
        $existing1 = User::where('email', 'student1@ktx.vn')->first();
        $existing2 = User::where('email', 'student2@ktx.vn')->first();
        if ($existing1) array_unshift($students, $existing1);
        if ($existing2) array_unshift($students, $existing2);

        // ===== Rooms & Beds =====
        $roomConfigs = [
            // Tòa A (Nam)
            ['name' => 'A101', 'building' => $buildingA, 'type' => $roomType4],
            ['name' => 'A102', 'building' => $buildingA, 'type' => $roomType4],
            ['name' => 'A103', 'building' => $buildingA, 'type' => $roomType8],
            ['name' => 'A201', 'building' => $buildingA, 'type' => $roomType4],
            ['name' => 'A202', 'building' => $buildingA, 'type' => $roomType6],
            // Tòa B (Nữ)
            ['name' => 'B101', 'building' => $buildingB, 'type' => $roomType8],
            ['name' => 'B102', 'building' => $buildingB, 'type' => $roomType4],
            ['name' => 'B201', 'building' => $buildingB, 'type' => $roomType6],
            // Tòa C (Nam)
            ['name' => 'C101', 'building' => $buildingC, 'type' => $roomType4],
            ['name' => 'C102', 'building' => $buildingC, 'type' => $roomType6],
            ['name' => 'C201', 'building' => $buildingC, 'type' => $roomType8],
            // Tòa D (Nữ)
            ['name' => 'D101', 'building' => $buildingD, 'type' => $roomType4],
            ['name' => 'D102', 'building' => $buildingD, 'type' => $roomType6],
        ];

        $rooms = [];
        foreach ($roomConfigs as $rc) {
            $room = Room::firstOrCreate(
                ['name' => $rc['name'], 'building_id' => $rc['building']->id],
                ['room_type_id' => $rc['type']->id]
            );

            // Generate beds
            $existingBeds = Bed::where('room_id', $room->id)->count();
            $maxBeds = $rc['type']->max_occupancy;
            for ($i = $existingBeds + 1; $i <= $maxBeds; $i++) {
                Bed::firstOrCreate([
                    'room_id' => $room->id,
                    'bed_number' => $rc['name'] . "-$i",
                ], ['status' => 'available']);
            }

            $rooms[$rc['name']] = $room;
        }

        // ===== Assign Students to Beds (Contracts) =====
        $assignments = [
            // Tòa A
            'A101' => [0, 1],          // 2 SV
            'A102' => [2, 3, 4],       // 3 SV
            'A103' => [5, 6, 7],       // 3 SV
            'A201' => [8],             // 1 SV
            'A202' => [9, 10],         // 2 SV
            // Tòa B
            'B101' => [11, 12],        // 2 SV
            'B102' => [13, 14],        // 2 SV
            'B201' => [15],            // 1 SV
            // Tòa C
            'C101' => [16, 17],        // 2 SV
            'C102' => [18, 19],        // 2 SV — will use last students if available
        ];

        foreach ($assignments as $roomName => $studentIndexes) {
            if (!isset($rooms[$roomName])) continue;
            $room = $rooms[$roomName];
            $beds = Bed::where('room_id', $room->id)->orderBy('id')->get();

            foreach ($studentIndexes as $bedIndex => $studentIdx) {
                if ($studentIdx >= count($students)) continue;
                if (!isset($beds[$bedIndex])) continue;

                $bed = $beds[$bedIndex];
                $student = $students[$studentIdx];

                // Check existing active contract
                $existingContract = Contract::where('user_id', $student->id)
                    ->where('status', 'active')
                    ->first();

                if (!$existingContract) {
                    Contract::create([
                        'user_id' => $student->id,
                        'bed_id' => $bed->id,
                        'start_date' => '2026-02-01',
                        'end_date' => '2026-08-31',
                        'status' => 'active',
                        'room_price_at_signing' => $room->roomType->base_price,
                    ]);
                }

                // Mark bed as occupied
                $bed->update(['status' => 'occupied']);
            }
        }

        // ===== Monthly Usage Data =====
        $electricRate = 3500;
        $waterRate = 20000;

        $usageRooms = ['A101', 'A102', 'A103', 'A201', 'A202', 'B101', 'B102', 'B201', 'C101', 'C102'];

        // March usage
        $marchData = [
            'A101' => ['e_old' => 50,  'e_new' => 120, 'w_old' => 20, 'w_new' => 35],
            'A102' => ['e_old' => 80,  'e_new' => 165, 'w_old' => 30, 'w_new' => 48],
            'A103' => ['e_old' => 200, 'e_new' => 350, 'w_old' => 60, 'w_new' => 95],
            'A201' => ['e_old' => 30,  'e_new' => 75,  'w_old' => 10, 'w_new' => 18],
            'A202' => ['e_old' => 100, 'e_new' => 180, 'w_old' => 35, 'w_new' => 52],
            'B101' => ['e_old' => 100, 'e_new' => 210, 'w_old' => 40, 'w_new' => 62],
            'B102' => ['e_old' => 60,  'e_new' => 130, 'w_old' => 25, 'w_new' => 40],
            'B201' => ['e_old' => 20,  'e_new' => 55,  'w_old' => 8,  'w_new' => 15],
            'C101' => ['e_old' => 40,  'e_new' => 110, 'w_old' => 15, 'w_new' => 28],
            'C102' => ['e_old' => 70,  'e_new' => 145, 'w_old' => 22, 'w_new' => 38],
        ];

        // April usage (continued from March)
        $aprilData = [
            'A101' => ['e_old' => 120, 'e_new' => 200, 'w_old' => 35, 'w_new' => 52],
            'A102' => ['e_old' => 165, 'e_new' => 260, 'w_old' => 48, 'w_new' => 65],
            'A103' => ['e_old' => 350, 'e_new' => 520, 'w_old' => 95, 'w_new' => 130],
            'A201' => ['e_old' => 75,  'e_new' => 130, 'w_old' => 18, 'w_new' => 28],
            'A202' => ['e_old' => 180, 'e_new' => 275, 'w_old' => 52, 'w_new' => 70],
            'B101' => ['e_old' => 210, 'e_new' => 330, 'w_old' => 62, 'w_new' => 85],
            'B102' => ['e_old' => 130, 'e_new' => 215, 'w_old' => 40, 'w_new' => 58],
            'B201' => ['e_old' => 55,  'e_new' => 95,  'w_old' => 15, 'w_new' => 24],
            'C101' => ['e_old' => 110, 'e_new' => 185, 'w_old' => 28, 'w_new' => 43],
            'C102' => ['e_old' => 145, 'e_new' => 230, 'w_old' => 38, 'w_new' => 55],
        ];

        foreach (['2026-03' => $marchData, '2026-04' => $aprilData] as $month => $dataSet) {
            foreach ($dataSet as $roomName => $u) {
                if (!isset($rooms[$roomName])) continue;
                MonthlyUsage::updateOrCreate(
                    ['room_id' => $rooms[$roomName]->id, 'billing_month' => $month],
                    ['electric_old' => $u['e_old'], 'electric_new' => $u['e_new'], 'water_old' => $u['w_old'], 'water_new' => $u['w_new']]
                );
            }
        }

        // ===== Generate Invoices =====
        foreach (['2026-03', '2026-04'] as $month) {
            $billingEnd = Carbon::parse($month . '-01')->endOfMonth();

            $usages = MonthlyUsage::where('billing_month', $month)->get();

            foreach ($usages as $usage) {
                $room = $usage->room;
                if (!$room) continue;

                $eUsed = $usage->electric_new - $usage->electric_old;
                $wUsed = $usage->water_new - $usage->water_old;
                $totalUtility = ($eUsed * $electricRate) + ($wUsed * $waterRate);

                $activeContracts = Contract::whereHas('bed', fn($q) => $q->where('room_id', $room->id))
                    ->where('status', 'active')
                    ->where('start_date', '<=', $billingEnd)
                    ->get();

                $count = $activeContracts->count();
                if ($count === 0) continue;

                $utilityPerStudent = round($totalUtility / $count, 2);

                foreach ($activeContracts as $contract) {
                    $exists = Invoice::where('contract_id', $contract->id)
                        ->where('billing_month', $month)
                        ->first();

                    if (!$exists) {
                        // March: mostly paid, April: mostly unpaid
                        $isPaid = $month === '2026-03' ? (rand(0, 10) > 2) : (rand(0, 10) > 7);

                        Invoice::create([
                            'user_id' => $contract->user_id,
                            'contract_id' => $contract->id,
                            'billing_month' => $month,
                            'room_fee' => $contract->room_price_at_signing,
                            'utility_fee' => $utilityPerStudent,
                            'total_amount' => $contract->room_price_at_signing + $utilityPerStudent,
                            'status' => $isPaid ? 'paid' : 'unpaid',
                            'due_date' => Carbon::parse($month . '-01')->endOfMonth()->addDays(10)->toDateString(),
                        ]);
                    }
                }
            }
        }

        $this->command->info('✅ Đã tạo: 4 tòa nhà, 13 phòng, 20 sinh viên, hợp đồng, chỉ số điện nước, hóa đơn tháng 3 & 4/2026!');
    }
}
