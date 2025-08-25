<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Activity;
use App\Models\FacultyMember;
use App\Models\StudentWork;
use App\Models\Alumnus;
use App\Models\Laboratory;
use App\Models\CareerOpportunity;
use App\Models\Video;

class PublicController extends Controller
{
    public function index()
    {
        // Get the Software Engineering program (assuming it's the first one)
        $program = Program::with([
            'activities' => function($query) {
                $query->orderBy('activity_date', 'desc')->limit(5);
            },
            'facultyMembers' => function($query) {
                $query->limit(10);
            },
            'studentWorks' => function($query) {
                $query->orderBy('year', 'desc')->limit(6);
            },
            'alumni' => function($query) {
                $query->limit(6);
            },
            'laboratories',
            'careerOpportunities',
            'videos' => function($query) {
                $query->limit(3);
            },
            'media' => function($query) {
                $query->where('is_cover', true);
            }
        ])->first();
        
        // If no program exists, create a default one
        if (!$program) {
            $program = Program::create([
                'program_name_th' => 'วิศวกรรมซอฟต์แวร์',
                'program_name_en' => 'Software Engineering',
                'degree_th' => 'วิศวกรรมศาสตรบัณฑิต',
                'degree_en' => 'Bachelor of Engineering',
                'credits_required' => 132,
                'language_th' => 'ไทย และ อังกฤษ',
                'tuition_fee' => 50000.00,
                'curriculum_year' => 2025
            ]);
        }

        return view('public.index', compact('program'));
    }
    
    public function index2()
    {
        // Get the Software Engineering program (assuming it's the first one)
        $program = Program::with([
            'activities' => function($query) {
                $query->orderBy('activity_date', 'desc');
            },
            'facultyMembers',
            'studentWorks' => function($query) {
                $query->orderBy('year', 'desc');
            },
            'alumni',
            'laboratories',
            'careerOpportunities',
            'videos',
            'media' => function($query) {
                $query->where('is_cover', true);
            }
        ])->first();
        
        // If no program exists, create a default one
        if (!$program) {
            $program = Program::create([
                'program_name_th' => 'วิศวกรรมซอฟต์แวร์',
                'program_name_en' => 'Software Engineering',
                'degree_th' => 'วิศวกรรมศาสตรบัณฑิต',
                'degree_en' => 'Bachelor of Engineering',
                'credits_required' => 132,
                'language_th' => 'ไทย และ อังกฤษ',
                'tuition_fee' => 50000.00,
                'curriculum_year' => 2025
            ]);
        }

        return view('public.index2', compact('program'));
    }
}
