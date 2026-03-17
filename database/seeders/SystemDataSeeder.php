<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Building;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Bed;

class SystemDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roomType4 = RoomType::firstOrCreate(
            ['name' => 'Phòng 4 người (Điều hòa)'],
            ['base_price' => 1200000, 'max_occupancy' => 4]
        );

        $roomType8 = RoomType::firstOrCreate(
            ['name' => 'Phòng 8 người (Quạt)'],
            ['base_price' => 600000, 'max_occupancy' => 8]
        );

        $buildingA = Building::firstOrCreate(
            ['name' => 'Tòa A (Nam)'],
            ['gender_type' => 'male']
        );

        $buildingB = Building::firstOrCreate(
            ['name' => 'Tòa B (Nữ)'],
            ['gender_type' => 'female']
        );

        $roomA101 = Room::firstOrCreate(
            ['name' => 'A101', 'building_id' => $buildingA->id],
            ['room_type_id' => $roomType4->id]
        );

        for ($i = 1; $i <= 4; $i++) {
            Bed::firstOrCreate([
                'room_id' => $roomA101->id,
                'bed_number' => "A101-$i"
            ]);
        }

        $roomB101 = Room::firstOrCreate(
            ['name' => 'B101', 'building_id' => $buildingB->id],
            ['room_type_id' => $roomType8->id]
        );

        for ($i = 1; $i <= 8; $i++) {
            Bed::firstOrCreate([
                'room_id' => $roomB101->id,
                'bed_number' => "B101-$i"
            ]);
        }
    }
}
