<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Laboratory;
use App\Models\Program;

class LaboratorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            Laboratory::truncate();
            
            Laboratory::insert([
                [
                    'program_id' => $program->program_id,
                    'name_th' => 'ห้องปฏิบัติการคอมพิวเตอร์ C408',
                    'name_en' => 'Computer Laboratory C408',
                    'description_th' => 'ห้องปฏิบัติการคอมพิวเตอร์สำหรับการเรียนการสอนด้านวิศวกรรมซอฟต์แวร์',
                    'description_en' => 'Computer laboratory for software engineering education',
                    'equipment_th' => 'คอมพิวเตอร์ประสิทธิภาพสูง พร้อมอุปกรณ์เสริมสำหรับการพัฒนาซอฟต์แวร์',
                    'equipment_en' => 'High-performance computers with accessories for software development',
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'program_id' => $program->program_id,
                    'name_th' => 'ห้องปฏิบัติการคอมพิวเตอร์ C409',
                    'name_en' => 'Computer Laboratory C409',
                    'description_th' => 'ห้องปฏิบัติการคอมพิวเตอร์สำหรับการเรียนการสอนด้านวิศวกรรมซอฟต์แวร์',
                    'description_en' => 'Computer laboratory for software engineering education',
                    'equipment_th' => 'คอมพิวเตอร์ประสิทธิภาพสูง พร้อมอุปกรณ์เสริมสำหรับการพัฒนาซอฟต์แวร์',
                    'equipment_en' => 'High-performance computers with accessories for software development',
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'program_id' => $program->program_id,
                    'name_th' => 'อาคารปฏิบัติการคอมพิวเตอร์',
                    'name_en' => 'Computer Laboratory Building',
                    'description_th' => 'อาคารปฏิบัติการคอมพิวเตอร์ มหาวิทยาลัยราชภัฏนครปฐม',
                    'description_en' => 'Computer Laboratory Building, Nakhon Pathom Rajabhat University',
                    'equipment_th' => 'อาคารที่มีห้องปฏิบัติการคอมพิวเตอร์หลายห้อง พร้อมอุปกรณ์ทันสมัย',
                    'equipment_en' => 'Building with multiple computer laboratories equipped with modern facilities',
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
        }
    }
}
