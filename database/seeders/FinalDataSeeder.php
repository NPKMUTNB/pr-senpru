<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Program;
use App\Models\Activity;
use App\Models\FacultyMember;
use App\Models\CareerOpportunity;
use App\Models\Laboratory;
use App\Models\StudentWork;
use App\Models\Alumnus;
use App\Models\Video;
use App\Models\Media;

class FinalDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update the program
        $program = Program::updateOrCreate(
            ['program_id' => 1],
            [
                'program_name_th' => 'วิศวกรรมซอฟต์แวร์',
                'program_name_en' => 'Software Engineering',
                'degree_th' => 'วิทยาศาสตรบัณฑิต (วิศวกรรมซอฟต์แวร์)',
                'degree_en' => 'Bachelor of Science (Software Engineering)',
                'credits_required' => 128,
                'language_th' => 'ไทย/Thai/泰语 (Tàiyǔ)',
                'tuition_fee' => 11400.00,
                'curriculum_year' => 2564
            ]
        );
        
        // Clear existing related data
        Activity::where('program_id', $program->program_id)->delete();
        FacultyMember::where('program_id', $program->program_id)->delete();
        CareerOpportunity::where('program_id', $program->program_id)->delete();
        Laboratory::where('program_id', $program->program_id)->delete();
        StudentWork::where('program_id', $program->program_id)->delete();
        Alumnus::where('program_id', $program->program_id)->delete();
        Video::where('program_id', $program->program_id)->delete();
        Media::where('mediaable_id', $program->program_id)
              ->where('mediaable_type', Program::class)
              ->delete();
        
        // Create activities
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
            ],
            [
                'program_id' => $program->program_id,
                'title_th' => 'โครงการแนะนำสาขาสำหรับน้องใหม่',
                'description_th' => 'กิจกรรมแนะนำสาขาสำหรับนักศึกษาใหม่ พร้อมกิจกรรม Ice-breaking',
                'activity_date' => now()->addDays(30),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'title_th' => 'สัมมนาหัวข้อ Software Architecture Patterns',
                'description_th' => 'สัมมนาพิเศษจากผู้เชี่ยวชาญด้าน Software Architecture',
                'activity_date' => now()->addDays(35),
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
        
        // Create faculty members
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
        
        // Create career opportunities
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
        
        // Create laboratories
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
        
        // Create student works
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
        
        // Create alumni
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
        
        // Create videos
        Video::insert([
            [
                'program_id' => $program->program_id,
                'title_th' => 'แนะนำสาขา วิศวกรรมซอฟต์แวร์',
                'title_en' => 'Introduction to Software Engineering Program',
                'description_th' => 'วิดีโอแนะนำหลักสูตรและโอกาสทางการศึกษา',
                'description_en' => 'Introductory video about the curriculum and educational opportunities',
                'video_url' => 'https://www.youtube.com/watch?v=example1',
                'thumbnail_path' => 'images/video1.jpg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'program_id' => $program->program_id,
                'title_th' => 'กิจกรรมนักศึกษาในสาขา',
                'title_en' => 'Student Activities in the Program',
                'description_th' => 'ภาพบรรยากาศกิจกรรมของนักศึกษาในสาขา',
                'description_en' => 'Atmosphere of student activities in the program',
                'video_url' => 'https://www.youtube.com/watch?v=example2',
                'thumbnail_path' => 'images/video2.jpg',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
        
        // Create media
        Media::insert([
            [
                'mediaable_id' => $program->program_id,
                'mediaable_type' => Program::class,
                'file_path' => 'images/program-cover.jpg',
                'file_type' => 'image',
                'is_cover' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}