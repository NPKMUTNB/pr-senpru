<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\StudentWork;
use App\Models\Program;

class StudentWorkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            StudentWork::truncate();
            
            StudentWork::insert([
                [
                    'program_id' => $program->program_id,
                    'title_th' => 'ตีพิมพ์บทความวิชาการระดับชาติ TCI 1',
                    'title_en' => 'Published National Academic Article TCI 1',
                    'description_th' => 'ผลงานตีพิมพ์งานวิจัยระดับชาติ 2567',
                    'description_en' => 'Published national research work 2024',
                    'year' => 2024,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'program_id' => $program->program_id,
                    'title_th' => 'การตีพิมพ์ในวารสารวิชาการระดับชาติ KKU Science Journal',
                    'title_en' => 'Publication in KKU Science Journal',
                    'description_th' => 'การตีพิมพ์ในวารสารวิชาการระดับชาติ KKU Science Journal | วารสารวิทยาศาสตร์ มข. Vol. 52 No. 2 (2024)',
                    'description_en' => 'Publication in KKU Science Journal Vol. 52 No. 2 (2024)',
                    'year' => 2024,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'program_id' => $program->program_id,
                    'title_th' => 'เอกชัย และศักดิ์กริน 2565',
                    'title_en' => 'Ekachai and Sakkarin 2022',
                    'description_th' => 'งานประชุมวิชาการระดับชาติ ครั้งที่ 15 มหาวิทยาลัยราชภัฏนครปฐม',
                    'description_en' => 'National Academic Conference 15th, Nakhon Pathom Rajabhat University',
                    'year' => 2022,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'program_id' => $program->program_id,
                    'title_th' => 'นับเนยและกฤษณะ 2566',
                    'title_en' => 'Nubnuey and Kritsana 2023',
                    'description_th' => 'โครงการเสริมสร้างสมรรถนะการบริหารโครงการและทดสอบคุณภาพซอฟต์แวร์ ปี 2566',
                    'description_en' => 'Project to enhance project management and software quality testing capabilities 2023',
                    'year' => 2023,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
        }
    }
}
