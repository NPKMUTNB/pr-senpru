<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Video;
use App\Models\Program;

class VideoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            Video::create([
                'program_id' => $program->program_id,
                'title_th' => 'แนะนำสาขา วิศวกรรมซอฟต์แวร์',
                'title_en' => 'Introduction to Software Engineering Program',
                'description_th' => 'วิดีโอแนะนำหลักสูตรและโอกาสทางการศึกษา',
                'description_en' => 'Introductory video about the curriculum and educational opportunities',
                'video_url' => 'https://www.youtube.com/watch?v=example1',
                'thumbnail_path' => 'images/video1.jpg'
            ]);
            
            Video::create([
                'program_id' => $program->program_id,
                'title_th' => 'กิจกรรมนักศึกษาในสาขา',
                'title_en' => 'Student Activities in the Program',
                'description_th' => 'ภาพบรรยากาศกิจกรรมของนักศึกษาในสาขา',
                'description_en' => 'Atmosphere of student activities in the program',
                'video_url' => 'https://www.youtube.com/watch?v=example2',
                'thumbnail_path' => 'images/video2.jpg'
            ]);
        }
    }
}
