@extends('layouts.app')

@section('content')
<!-- Navigation Toggle -->
<div class="position-fixed top-0 end-0 m-3 z-index-1000">
    <a href="{{ route('home2') }}" class="btn btn-primary rounded-circle shadow" title="Switch to Alternative View">
        <i class="bi bi-layout-wtf"></i>
    </a>
</div>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold">{{ $program->program_name_th }}</h1>
                <h2 class="display-6">{{ $program->program_name_en }}</h2>
                <p class="lead mt-3">หลักสูตรวิศวกรรมศาสตรบัณฑิต สาขาวิชาวิศวกรรมซอฟต์แวร์</p>
                <a href="#overview" class="btn btn-light btn-lg mt-3">ดูข้อมูลหลักสูตร</a>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-center">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="currentColor" class="bi bi-laptop" viewBox="0 0 16 16">
                        <path d="M13.5 3a.5.5 0 0 1 .5.5V11H2V3.5a.5.5 0 0 1 .5-.5h11zm-11-1A1.5 1.5 0 0 0 1 3.5V12h14V3.5A1.5 1.5 0 0 0 13.5 2h-11zM0 12.5h16a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 12.5z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Program Overview -->
    <section id="overview" class="mb-5">
        <h3 class="section-title">ภาพรวมหลักสูตร</h3>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">ข้อมูลหลักสูตร</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong>ชื่อปริญญา (ไทย):</strong> {{ $program->degree_th }}
                            </li>
                            <li class="list-group-item">
                                <strong>ชื่อปริญญา (อังกฤษ):</strong> {{ $program->degree_en }}
                            </li>
                            <li class="list-group-item">
                                <strong>จำนวนหน่วยกิตที่ต้องเรียน:</strong> {{ $program->credits_required }} หน่วยกิต
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">รายละเอียดการศึกษา</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong>ภาษาที่ใช้ในการสอน:</strong> {{ $program->language_th }}
                            </li>
                            <li class="list-group-item">
                                <strong>ค่าเล่าเรียนต่อปี:</strong> {{ number_format($program->tuition_fee, 2) }} บาท
                            </li>
                            <li class="list-group-item">
                                <strong>หลักสูตรปี:</strong> {{ $program->curriculum_year }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Activities Section -->
    @if($program->activities->count() > 0)
    <section class="mb-5">
        <h3 class="section-title">กิจกรรมล่าสุด</h3>
        <div class="row">
            @foreach($program->activities as $activity)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $activity->title_th }}</h5>
                        @if($activity->activity_date)
                        <p class="card-text"><small class="text-muted">{{ $activity->activity_date->format('d F Y') }}</small></p>
                        @endif
                        <p class="card-text">{{ Str::limit($activity->description_th, 100) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Faculty Members Section -->
    @if($program->facultyMembers->count() > 0)
    <section class="mb-5">
        <h3 class="section-title">อาจารย์ผู้สอน</h3>
        <div class="row">
            @foreach($program->facultyMembers as $faculty)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card faculty-card h-100">
                    <div class="card-body text-center">
                        <div class="feature-icon mx-auto mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                            </svg>
                        </div>
                        <h5 class="card-title">{{ $faculty->name_th }}</h5>
                        <p class="card-text">{{ $faculty->position_th }}</p>
                        @if($faculty->email)
                        <p class="card-text"><small class="text-muted">{{ $faculty->email }}</small></p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Student Works Section -->
    @if($program->studentWorks->count() > 0)
    <section class="mb-5">
        <h3 class="section-title">ผลงานนักศึกษา</h3>
        <div class="row">
            @foreach($program->studentWorks as $work)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card student-work-card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $work->title_th }}</h5>
                        @if($work->year)
                        <p class="card-text"><small class="text-muted">ปี {{ $work->year }}</small></p>
                        @endif
                        <p class="card-text">{{ Str::limit($work->description_th, 100) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Alumni Section -->
    @if($program->alumni->count() > 0)
    <section class="mb-5">
        <h3 class="section-title">ศิษย์เก่าเด่น</h3>
        <div class="row">
            @foreach($program->alumni as $alumnus)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $alumnus->name_th }}</h5>
                        @if($alumnus->current_position_th)
                        <p class="card-text">{{ $alumnus->current_position_th }}</p>
                        @endif
                        @if($alumnus->company_th)
                        <p class="card-text"><small class="text-muted">{{ $alumnus->company_th }}</small></p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Laboratories Section -->
    @if($program->laboratories->count() > 0)
    <section class="mb-5">
        <h3 class="section-title">ห้องปฏิบัติการ</h3>
        <div class="row">
            @foreach($program->laboratories as $lab)
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $lab->name_th }}</h5>
                        <p class="card-text">{{ Str::limit($lab->description_th, 150) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Career Opportunities Section -->
    @if($program->careerOpportunities->count() > 0)
    <section class="mb-5">
        <h3 class="section-title">โอกาสทางอาชีพ</h3>
        <div class="row">
            @foreach($program->careerOpportunities as $opportunity)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $opportunity->title_th }}</h5>
                        <p class="card-text">{{ $opportunity->description_th }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Videos Section -->
    @if($program->videos->count() > 0)
    <section class="mb-5">
        <h3 class="section-title">วิดีโอแนะนำ</h3>
        <div class="row">
            @foreach($program->videos as $video)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="feature-icon mx-auto mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-play-circle" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                <path d="M6.271 5.055a.5.5 0 0 1 .52.038l3.5 2.5a.5.5 0 0 1 0 .814l-3.5 2.5A.5.5 0 0 1 6 10.5v-5a.5.5 0 0 1 .271-.445z"/>
                            </svg>
                        </div>
                        <h5 class="card-title">{{ $video->title_th }}</h5>
                        <p class="card-text">{{ Str::limit($video->description_th, 100) }}</p>
                        <a href="{{ $video->video_url }}" class="btn btn-primary" target="_blank">ดูวิดีโอ</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif
</div>

<style>
    .z-index-1000 {
        z-index: 1000;
    }
</style>
@endsection