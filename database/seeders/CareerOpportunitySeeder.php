<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CareerOpportunity;
use App\Models\Program;

class CareerOpportunitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        
        if ($program) {
            CareerOpportunity::create([
                'program_id' => $program->program_id,
                'title_th' => 'นักพัฒนาซอฟต์แวร์',
                'title_en' => 'Software Developer',
                'description_th' => 'พัฒนาและบำรุงรักษาซอฟต์แวร์สำหรับองค์กรต่างๆ',
                'description_en' => 'Develop and maintain software for various organizations'
            ]);
            
            CareerOpportunity::create([
                'program_id' => $program->program_id,
                'title_th' => 'ผู้จัดการผลิตภัณฑ์',
                'title_en' => 'Product Manager',
                'description_th' => 'วางแผนและกำกับดูแลการพัฒนาผลิตภัณฑ์ซอฟต์แวร์',
                'description_en' => 'Plan and oversee software product development'
            ]);
            
            CareerOpportunity::create([
                'program_id' => $program->program_id,
                'title_th' => 'วิศวกรระบบ',
                'title_en' => 'Systems Engineer',
                'description_th' => 'ออกแบบและจัดการโครงสร้างพื้นฐานด้านไอที',
                'description_en' => 'Design and manage IT infrastructure'
            ]);
        }
    }
}
