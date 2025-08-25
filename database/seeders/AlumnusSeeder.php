<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Alumnus;
use App\Models\Program;

class AlumnusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            Alumnus::truncate();
            
            Alumnus::insert([
                [
                    'program_id' => $program->program_id,
                    'name_th' => 'ศิษย์เก่าเข้าร่วมโครงการปฐมนิเทศ',
                    'name_en' => 'Alumni participating in orientation project',
                    'graduation_year' => 2023,
                    'current_position_th' => 'วิทยากรโครงการเสริมสร้างสมรรถนะบัณฑิตนักปฏิบัติด้านวิศวกรรมซอฟต์แวร์',
                    'current_position_en' => 'Lecturer in Software Engineering Graduate Competency Enhancement Project',
                    'company_th' => 'มหาวิทยาลัยราชภัฏนครปฐม',
                    'company_en' => 'Nakhon Pathom Rajabhat University',
                    'biography_th' => 'ศิษย์เก่าเข้าร่วมโครงการปฐมนิเทศ',
                    'biography_en' => 'Alumni participating in orientation project',
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'program_id' => $program->program_id,
                    'name_th' => 'นักศึกษาได้ทุนเรียนภาษาที่เวียดนาม',
                    'name_en' => 'Student received scholarship to study language in Vietnam',
                    'graduation_year' => 2023,
                    'current_position_th' => 'นักศึกษาที่ได้รับทุนเรียนภาษา',
                    'current_position_en' => 'Student who received language study scholarship',
                    'company_th' => 'สถาบันการศึกษาในเวียดนาม',
                    'company_en' => 'Educational institution in Vietnam',
                    'biography_th' => 'นักศึกษาได้ทุนเรียนภาษาที่เวียดนาม',
                    'biography_en' => 'Student received scholarship to study language in Vietnam',
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
        }
    }
}
