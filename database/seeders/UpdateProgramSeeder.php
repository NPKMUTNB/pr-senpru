<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Program;
use App\Models\FacultyMember;
use App\Models\CareerOpportunity;
use App\Models\Activity;

class UpdateProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update or create the program
        $program = Program::first();
        
        if ($program) {
            $program->update([
                'program_name_th' => 'วิศวกรรมซอฟต์แวร์',
                'program_name_en' => 'Software Engineering',
                'degree_th' => 'วิทยาศาสตรบัณฑิต (วิศวกรรมซอฟต์แวร์)',
                'degree_en' => 'Bachelor of Science (Software Engineering)',
                'credits_required' => 128,
                'language_th' => 'ไทย/Thai/泰语 (Tàiyǔ)',
                'tuition_fee' => 11400.00,
                'curriculum_year' => 2564
            ]);
        } else {
            $program = Program::create([
                'program_name_th' => 'วิศวกรรมซอฟต์แวร์',
                'program_name_en' => 'Software Engineering',
                'degree_th' => 'วิทยาศาสตรบัณฑิต (วิศวกรรมซอฟต์แวร์)',
                'degree_en' => 'Bachelor of Science (Software Engineering)',
                'credits_required' => 128,
                'language_th' => 'ไทย/Thai/泰语 (Tàiyǔ)',
                'tuition_fee' => 11400.00,
                'curriculum_year' => 2564
            ]);
        }
        
        // Clear existing faculty members and add new ones
        FacultyMember::truncate();
        
        FacultyMember::insert([
            [
                'program_id' => $program->program_id,
                'name_th' => 'ผศ.ดร.อุษณีย์ ภักดีตระกูลวงศ์',
                'name_en' => 'Asst. Prof. Dr. Usanee Pakdeetrakulwong',
                'position_th' => 'ประธานฯ สาขาวิชา',
                'position_en' => 'Department Head',
                'email' => 'usanee@university.edu',
                'phone' => '02-123-4567',
                'biography_th' => 'ประธานฯ สาขาวิชาวิศวกรรมซอฟต์แวร์',
                'biography_en' => 'Department Head of Software Engineering',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'name_th' => 'ผศ.ดร. วรเชษฐ์ อุทธา',
                'name_en' => 'Asst. Prof. Dr. Watchet Utha',
                'position_th' => 'รองประธานสาขา (ประธานสาขา)',
                'position_en' => 'Vice Department Head (Branch Chairman)',
                'email' => 'watchet@university.edu',
                'phone' => '02-123-4568',
                'biography_th' => 'รองประธานสาขา',
                'biography_en' => 'Vice Department Head',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'name_th' => 'ผศ.สมเกียรติ ช่อเหมือน',
                'name_en' => 'Asst. Prof. Somkiat Chor mueang',
                'position_th' => 'รองประธานฯ ฝ่ายนโยบายและแผน',
                'position_en' => 'Vice Department Head, Policy and Planning',
                'email' => 'somkiat@university.edu',
                'phone' => '02-123-4569',
                'biography_th' => 'รองประธานฯ ฝ่ายนโยบายและแผน',
                'biography_en' => 'Vice Department Head, Policy and Planning',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'name_th' => 'ผศ.นฤพล สุวรรณวิจิตร',
                'name_en' => 'Asst. Prof. Narupon Suwanwijit',
                'position_th' => 'รองประธานฯ ฝ่ายประกันคุณภาพฯ',
                'position_en' => 'Vice Department Head, Quality Assurance',
                'email' => 'narupon@university.edu',
                'phone' => '02-123-4570',
                'biography_th' => 'รองประธานฯ ฝ่ายประกันคุณภาพฯ',
                'biography_en' => 'Vice Department Head, Quality Assurance',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'name_th' => 'อาจารย์ ดร.สุพิฌาย์ จันทร์เรือง',
                'name_en' => 'Lecturer Dr. Supijai Chanruang',
                'position_th' => 'รองประธานฯ ฝ่ายกิจการนักศึกษา',
                'position_en' => 'Vice Department Head, Student Affairs',
                'email' => 'supijai@university.edu',
                'phone' => '02-123-4571',
                'biography_th' => 'รองประธานฯ ฝ่ายกิจการนักศึกษา',
                'biography_en' => 'Vice Department Head, Student Affairs',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'name_th' => 'อาจารย์สมหมาย กรังพานิช',
                'name_en' => 'Lecturer Sammai Grangpanit',
                'position_th' => 'อาจารย์พิเศษและนักวิจัย',
                'position_en' => 'Special Lecturer and Researcher',
                'email' => 'sammai@university.edu',
                'phone' => '02-123-4572',
                'biography_th' => 'กรรมการผู้จัดการ บริษัท พี เอ็น พี โซลูชั่น จำกัด และกรรมการสมาคมอุตสาหกรรมชอฟต์แวร์ไทย',
                'biography_en' => 'Managing Director of PNP Solution Co., Ltd. and Board Member of Thai Software Industry Association',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
        
        // Clear existing career opportunities and add new ones
        CareerOpportunity::truncate();
        
        CareerOpportunity::insert([
            [
                'program_id' => $program->program_id,
                'title_th' => 'เจ้าหน้าที่ตรวจสอบคุณภาพซอฟต์แวร์',
                'title_en' => 'Software Quality Assurance Officer',
                'description_th' => 'ตรวจสอบและประกันคุณภาพของซอฟต์แวร์ที่พัฒนา',
                'description_en' => 'Check and ensure the quality of developed software',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'title_th' => 'โปรแกรมเมอร์',
                'title_en' => 'Programmer',
                'description_th' => 'เขียนและพัฒนาโปรแกรมคอมพิวเตอร์',
                'description_en' => 'Write and develop computer programs',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'title_th' => 'วิศวกรซอฟต์แวร์',
                'title_en' => 'Software Engineer',
                'description_th' => 'ออกแบบและพัฒนาซอฟต์แวร์ตามความต้องการ',
                'description_en' => 'Design and develop software according to requirements',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'title_th' => 'นักทดสอบระบบ',
                'title_en' => 'System Tester',
                'description_th' => 'ทดสอบระบบซอฟต์แวร์เพื่อหาข้อผิดพลาด',
                'description_en' => 'Test software systems to find errors',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
        
        // Add some activities
        Activity::truncate();
        
        Activity::insert([
            [
                'program_id' => $program->program_id,
                'title_th' => 'พักผ่อนหย่อนใจ',
                'description_th' => 'กิจกรรมพักผ่อนหย่อนใจสำหรับนักศึกษา',
                'activity_date' => now()->addDays(10),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'title_th' => 'ทานไอติมคลายร้อน',
                'description_th' => 'กิจกรรมทานไอติมเพื่อคลายร้อนในฤดู暑',
                'activity_date' => now()->addDays(15),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'title_th' => 'ตรวจประกันคุณภาพการศึกษาภายใน ระดับหลักสูตร 2566',
                'description_th' => 'กิจกรรมการตรวจประเมินคุณภาพการศึกษาภายในหลักสูตร',
                'activity_date' => now()->addDays(20),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'title_th' => 'เตรียมความพร้อม 2567',
                'description_th' => 'กิจกรรมเตรียมความพร้อมสำหรับปีการศึกษา 2567',
                'activity_date' => now()->addDays(25),
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}