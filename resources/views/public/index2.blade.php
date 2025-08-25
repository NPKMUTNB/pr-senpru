@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Navigation Toggle -->
    <div class="position-fixed top-0 end-0 m-3 z-index-1000">
        <a href="{{ route('home') }}" class="btn btn-primary rounded-circle shadow" title="Switch to Original View">
            <i class="bi bi-layout-text-window-reverse"></i>
        </a>
    </div>

    <!-- Header Section -->
    <div class="row">
        <div class="col-12">
            <div class="jumbotron bg-gradient-primary text-white rounded-0">
                <div class="container py-5">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h1 class="display-4 fw-bold">{{ $program->program_name_th }}</h1>
                            <p class="lead">{{ $program->program_name_en }}</p>
                            <hr class="my-4 bg-light">
                            <p>{{ $program->degree_th }} | {{ $program->degree_en }}</p>
                            <p>จำนวนหน่วยกิต: {{ $program->credits_required }} | ค่าเล่าเรียน: {{ number_format($program->tuition_fee, 2) }} บาท/เทอม</p>
                        </div>
                        <div class="col-lg-4 text-center">
                            @if($program->media->count() > 0)
                                <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="currentColor" class="bi bi-laptop" viewBox="0 0 16 16">
                                                        <path d="M13.5 3a.5.5 0 0 1 .5.5V11H2V3.5a.5.5 0 0 1 .5-.5h11zm-11-1A1.5 1.5 0 0 0 1 3.5V12h14V3.5A1.5 1.5 0 0 0 13.5 2h-11zM0 12.5h16a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 12.5z"></path>
                                                    </svg>
                            @else
                                <div class="bg-light border border-2 border-dashed rounded" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                                    <span class="text-muted">ไม่มีภาพปก</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container my-5">
        <!-- Overview Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card h-100 border-primary border-2">
                    <div class="card-body">
                        <h5 class="card-title text-primary">
                            <i class="bi bi-translate me-2"></i>ภาษาที่ใช้
                        </h5>
                        <p class="card-text">{{ $program->language_th }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-success border-2">
                    <div class="card-body">
                        <h5 class="card-title text-success">
                            <i class="bi bi-calendar-check me-2"></i>หลักสูตรปี
                        </h5>
                        <p class="card-text">{{ $program->curriculum_year }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-warning border-2">
                    <div class="card-body">
                        <h5 class="card-title text-warning">
                            <i class="bi bi-people me-2"></i>จำนวนอาจารย์
                        </h5>
                        <p class="card-text">{{ $program->facultyMembers->count() }} คน</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs for Different Sections -->
        <ul class="nav nav-tabs mb-4" id="programTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="activities-tab" data-bs-toggle="tab" data-bs-target="#activities" type="button" role="tab">
                    <i class="bi bi-calendar-event me-1"></i>กิจกรรม
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="faculty-tab" data-bs-toggle="tab" data-bs-target="#faculty" type="button" role="tab">
                    <i class="bi bi-person-badge me-1"></i>อาจารย์
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="works-tab" data-bs-toggle="tab" data-bs-target="#works" type="button" role="tab">
                    <i class="bi bi-bookmark-star me-1"></i>ผลงาน
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="alumni-tab" data-bs-toggle="tab" data-bs-target="#alumni" type="button" role="tab">
                    <i class="bi bi-award me-1"></i>ศิษย์เก่า
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="labs-tab" data-bs-toggle="tab" data-bs-target="#labs" type="button" role="tab">
                    <i class="bi bi-pc-display-horizontal me-1"></i>ห้องปฏิบัติการ
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="careers-tab" data-bs-toggle="tab" data-bs-target="#careers" type="button" role="tab">
                    <i class="bi bi-briefcase me-1"></i>อาชีพ
                </button>
            </li>
        </ul>

        <div class="tab-content" id="programTabsContent">
            <!-- Activities Tab -->
            <div class="tab-pane fade show active" id="activities" role="tabpanel">
                @if($program->activities->count() > 0)
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                        @foreach($program->activities as $activity)
                        <div class="col">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $activity->title_th }}</h5>
                                    @if($activity->activity_date)
                                        <p class="text-muted small">
                                            <i class="bi bi-calendar me-1"></i>
                                            {{ $activity->activity_date->format('d F Y') }}
                                        </p>
                                    @endif
                                    <p class="card-text">{{ Str::limit($activity->description_th, 100) }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>ยังไม่มีกิจกรรมในขณะนี้
                    </div>
                @endif
            </div>

            <!-- Faculty Tab -->
            <div class="tab-pane fade" id="faculty" role="tabpanel">
                @if($program->facultyMembers->count() > 0)
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                        @foreach($program->facultyMembers as $faculty)
                        <div class="col">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px; font-size: 2rem;">
                                            {{ substr($faculty->name_th, 0, 1) }}
                                        </div>
                                    </div>
                                    <h5 class="card-title">{{ $faculty->name_th }}</h5>
                                    <p class="card-text text-muted">{{ $faculty->position_th }}</p>
                                    @if($faculty->email)
                                        <p class="card-text">
                                            <i class="bi bi-envelope me-1"></i>
                                            {{ $faculty->email }}
                                        </p>
                                    @endif
                                    @if($faculty->phone)
                                        <p class="card-text">
                                            <i class="bi bi-telephone me-1"></i>
                                            {{ $faculty->phone }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>ยังไม่มีข้อมูลอาจารย์ในขณะนี้
                    </div>
                @endif
            </div>

            <!-- Works Tab -->
            <div class="tab-pane fade" id="works" role="tabpanel">
                @if($program->studentWorks->count() > 0)
                    <div class="row row-cols-1 row-cols-md-2 g-4">
                        @foreach($program->studentWorks as $work)
                        <div class="col">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $work->title_th }}</h5>
                                    @if($work->year)
                                        <p class="text-muted small">
                                            <i class="bi bi-calendar me-1"></i>
                                            ปี {{ $work->year }}
                                        </p>
                                    @endif
                                    <p class="card-text">{{ $work->description_th }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>ยังไม่มีผลงานนักศึกษาในขณะนี้
                    </div>
                @endif
            </div>

            <!-- Alumni Tab -->
            <div class="tab-pane fade" id="alumni" role="tabpanel">
                @if($program->alumni->count() > 0)
                    <div class="row row-cols-1 row-cols-md-2 g-4">
                        @foreach($program->alumni as $alumnus)
                        <div class="col">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $alumnus->name_th }}</h5>
                                    @if($alumnus->current_position_th)
                                        <p class="card-text">
                                            <i class="bi bi-briefcase me-1"></i>
                                            {{ $alumnus->current_position_th }}
                                        </p>
                                    @endif
                                    @if($alumnus->company_th)
                                        <p class="card-text">
                                            <i class="bi bi-building me-1"></i>
                                            {{ $alumnus->company_th }}
                                        </p>
                                    @endif
                                    @if($alumnus->graduation_year)
                                        <p class="text-muted small">
                                            <i class="bi bi-mortarboard me-1"></i>
                                            จบปี {{ $alumnus->graduation_year }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>ยังไม่มีข้อมูลศิษย์เก่าในขณะนี้
                    </div>
                @endif
            </div>

            <!-- Labs Tab -->
            <div class="tab-pane fade" id="labs" role="tabpanel">
                @if($program->laboratories->count() > 0)
                    <div class="row row-cols-1 g-4">
                        @foreach($program->laboratories as $lab)
                        <div class="col">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $lab->name_th }}</h5>
                                    <p class="card-text">{{ $lab->description_th }}</p>
                                    @if($lab->equipment_th)
                                        <p class="card-text">
                                            <i class="bi bi-tools me-1"></i>
                                            {{ $lab->equipment_th }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>ยังไม่มีข้อมูลห้องปฏิบัติการในขณะนี้
                    </div>
                @endif
            </div>

            <!-- Careers Tab -->
            <div class="tab-pane fade" id="careers" role="tabpanel">
                @if($program->careerOpportunities->count() > 0)
                    <div class="row row-cols-1 row-cols-md-2 g-4">
                        @foreach($program->careerOpportunities as $opportunity)
                        <div class="col">
                            <div class="card h-100 border-left-primary shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">{{ $opportunity->title_th }}</h5>
                                    <p class="card-text">{{ $opportunity->description_th }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>ยังไม่มีข้อมูลโอกาสทางอาชีพในขณะนี้
                    </div>
                @endif
            </div>
        </div>

        <!-- Videos Section -->
        @if($program->videos->count() > 0)
        <div class="mt-5">
            <h3 class="mb-4">
                <i class="bi bi-camera-reels me-2"></i>วิดีโอแนะนำ
            </h3>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach($program->videos as $video)
                <div class="col">
                    <div class="card h-100">
                        @if($video->thumbnail_path)
<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-play-circle" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                                <path d="M6.271 5.055a.5.5 0 0 1 .52.038l3.5 2.5a.5.5 0 0 1 0 .814l-3.5 2.5A.5.5 0 0 1 6 10.5v-5a.5.5 0 0 1 .271-.445z"></path>
                            </svg>
                        @else
                            <div class="bg-light border-bottom" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-play-circle" style="font-size: 3rem; color: #6c757d;"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $video->title_th }}</h5>
                            <p class="card-text">{{ Str::limit($video->description_th, 100) }}</p>
                            <a href="{{ $video->video_url }}" class="btn btn-primary" target="_blank">
                                <i class="bi bi-play me-1"></i>ดูวิดีโอ
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    }
    
    .border-left-primary {
        border-left: 4px solid #007bff;
    }
    
    .z-index-1000 {
        z-index: 1000;
    }
    
    .jumbotron {
        border-radius: 0;
    }
</style>
@endsection