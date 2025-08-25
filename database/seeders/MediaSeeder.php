<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Media;
use App\Models\Program;
use App\Models\Activity;
use App\Models\FacultyMember;
use App\Models\Alumnus;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $program = Program::first();
        $activity = Activity::first();
        $faculty = FacultyMember::first();
        $alumnus = Alumnus::first();
        
        if ($program) {
            // Program cover image
            Media::create([
                'mediaable_id' => $program->program_id,
                'mediaable_type' => Program::class,
                'file_path' => 'images/program-cover.jpg',
                'file_type' => 'image',
                'is_cover' => true
            ]);
        }
        
        if ($activity) {
            // Activity image
            Media::create([
                'mediaable_id' => $activity->activity_id,
                'mediaable_type' => Activity::class,
                'file_path' => 'images/activity1.jpg',
                'file_type' => 'image',
                'is_cover' => true
            ]);
        }
        
        if ($faculty) {
            // Faculty member profile image
            Media::create([
                'mediaable_id' => $faculty->faculty_id,
                'mediaable_type' => FacultyMember::class,
                'file_path' => 'images/faculty1.jpg',
                'file_type' => 'image',
                'is_cover' => true
            ]);
        }
        
        if ($alumnus) {
            // Alumnus profile image
            Media::create([
                'mediaable_id' => $alumnus->alumni_id,
                'mediaable_type' => Alumnus::class,
                'file_path' => 'images/alumni1.jpg',
                'file_type' => 'image',
                'is_cover' => true
            ]);
        }
    }
}
