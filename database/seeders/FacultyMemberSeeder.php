<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FacultyMember;
use App\Models\Program;

class FacultyMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            FacultyMember::create([
                'program_id' => $program->program_id,
                'name_th' => 'ดร.สมชาย ใจดี',
                'name_en' => 'Dr. Somchai Jaidee',
                'position_th' => 'หัวหน้าสาขา',
                'position_en' => 'Head of Department',
                'email' => 'somchai@university.edu',
                'phone' => '02-123-4567',
                'biography_th' => 'จบปริญญาเอกจากมหาวิทยาลัยชั้นนำด้านวิทยาการคอมพิวเตอร์',
                'biography_en' => 'PhD from a leading university in Computer Science'
            ]);
            
            FacultyMember::create([
                'program_id' => $program->program_id,
                'name_th' => 'ผศ.สุรชัย พัฒนกิจ',
                'name_en' => 'Asst. Prof. Surachai Pattanakitch',
                'position_th' => 'อาจารย์',
                'position_en' => 'Assistant Professor',
                'email' => 'surachai@university.edu',
                'phone' => '02-123-4568',
                'biography_th' => 'เชี่ยวชาญด้าน Software Engineering และ Agile Methodology',
                'biography_en' => 'Expert in Software Engineering and Agile Methodology'
            ]);
            
            FacultyMember::create([
                'program_id' => $program->program_id,
                'name_th' => 'ดร.กนกวรรณ แสงอรุณ',
                'name_en' => 'Dr. Kanokwan Saengarun',
                'position_th' => 'อาจารย์',
                'position_en' => 'Lecturer',
                'email' => 'kanokwan@university.edu',
                'phone' => '02-123-4569',
                'biography_th' => 'เชี่ยวชาญด้าน Mobile Application Development',
                'biography_en' => 'Expert in Mobile Application Development'
            ]);
        }
    }
}
