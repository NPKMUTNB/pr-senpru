<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Activity;
use App\Models\Program;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            Activity::create([
                'program_id' => $program->program_id,
                'title_th' => 'โครงการแนะนำสาขาสำหรับน้องใหม่',
                'description_th' => 'กิจกรรมแนะนำสาขาสำหรับนักศึกษาใหม่ พร้อมกิจกรรม Ice-breaking',
                'activity_date' => now()->addDays(10)
            ]);
            
            Activity::create([
                'program_id' => $program->program_id,
                'title_th' => 'สัมมนาหัวข้อ Software Architecture Patterns',
                'description_th' => 'สัมมนาพิเศษจากผู้เชี่ยวชาญด้าน Software Architecture',
                'activity_date' => now()->addDays(30)
            ]);
            
            Activity::create([
                'program_id' => $program->program_id,
                'title_th' => 'แข่งขันพัฒนาแอปพลิเคชันระดับมหาวิทยาลัย',
                'description_th' => 'เปิดรับสมัครนักศึกษาทุกชั้นปีเข้าร่วมการแข่งขันพัฒนาแอปพลิเคชัน',
                'activity_date' => now()->addDays(45)
            ]);
        }
    }
}
