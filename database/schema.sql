-- SQL Script for Course Education Public Relations System
-- This script creates all necessary tables for the system

-- Enable foreign key constraints for SQLite
PRAGMA foreign_keys = ON;

-- Table: programs
CREATE TABLE IF NOT EXISTS programs (
    program_id INTEGER PRIMARY KEY AUTOINCREMENT,
    program_name_th VARCHAR(255) NOT NULL,
    program_name_en VARCHAR(255) NOT NULL,
    degree_th VARCHAR(100) NOT NULL,
    degree_en VARCHAR(100) NOT NULL,
    credits_required SMALLINT NOT NULL,
    language_th TEXT,
    tuition_fee DECIMAL(10, 2),
    curriculum_year YEAR,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: activities
CREATE TABLE IF NOT EXISTS activities (
    activity_id INTEGER PRIMARY KEY,
    program_id INTEGER NOT NULL,
    title_th VARCHAR(255) NOT NULL,
    description_th TEXT,
    activity_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (program_id) REFERENCES programs(program_id) ON DELETE CASCADE
);

-- Table: faculty_members
CREATE TABLE IF NOT EXISTS faculty_members (
    faculty_id INTEGER PRIMARY KEY AUTOINCREMENT,
    program_id INTEGER NOT NULL,
    name_th VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    position_th VARCHAR(100),
    position_en VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    biography_th TEXT,
    biography_en TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (program_id) REFERENCES programs(program_id) ON DELETE CASCADE
);

-- Table: career_opportunities
CREATE TABLE IF NOT EXISTS career_opportunities (
    career_id INTEGER PRIMARY KEY AUTOINCREMENT,
    program_id INTEGER NOT NULL,
    title_th VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    description_th TEXT,
    description_en TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (program_id) REFERENCES programs(program_id) ON DELETE CASCADE
);

-- Table: laboratories
CREATE TABLE IF NOT EXISTS laboratories (
    lab_id INTEGER PRIMARY KEY AUTOINCREMENT,
    program_id INTEGER NOT NULL,
    name_th VARCHAR(255) NOT NULL,
    name_en VARCHAR(255) NOT NULL,
    description_th TEXT,
    description_en TEXT,
    equipment_th TEXT,
    equipment_en TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (program_id) REFERENCES programs(program_id) ON DELETE CASCADE
);

-- Table: student_works
CREATE TABLE IF NOT EXISTS student_works (
    work_id INTEGER PRIMARY KEY AUTOINCREMENT,
    program_id INTEGER NOT NULL,
    title_th VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    description_th TEXT,
    description_en TEXT,
    year YEAR,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (program_id) REFERENCES programs(program_id) ON DELETE CASCADE
);

-- Table: alumni
CREATE TABLE IF NOT EXISTS alumni (
    alumni_id INTEGER PRIMARY KEY AUTOINCREMENT,
    program_id INTEGER NOT NULL,
    name_th VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    graduation_year YEAR,
    current_position_th VARCHAR(100),
    current_position_en VARCHAR(100),
    company_th VARCHAR(100),
    company_en VARCHAR(100),
    biography_th TEXT,
    biography_en TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (program_id) REFERENCES programs(program_id) ON DELETE CASCADE
);

-- Table: videos
CREATE TABLE IF NOT EXISTS videos (
    video_id INTEGER PRIMARY KEY AUTOINCREMENT,
    program_id INTEGER NOT NULL,
    title_th VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    description_th TEXT,
    description_en TEXT,
    video_url VARCHAR(500) NOT NULL,
    thumbnail_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (program_id) REFERENCES programs(program_id) ON DELETE CASCADE
);

-- Table: faculty_research
CREATE TABLE IF NOT EXISTS faculty_research (
    research_id INTEGER PRIMARY KEY AUTOINCREMENT,
    faculty_id INTEGER NOT NULL,
    title_th VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    description_th TEXT,
    description_en TEXT,
    publication_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (faculty_id) REFERENCES faculty_members(faculty_id) ON DELETE CASCADE
);

-- Table: media (Polymorphic)
CREATE TABLE IF NOT EXISTS media (
    media_id INTEGER PRIMARY KEY AUTOINCREMENT,
    ref_id INTEGER NOT NULL,
    ref_type VARCHAR(20) NOT NULL CHECK(ref_type IN ('program', 'activity', 'faculty', 'alumni')),
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(10) NOT NULL CHECK(file_type IN ('image', 'video')),
    is_cover BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Indexes for better performance
CREATE INDEX IF NOT EXISTS idx_activities_program_id ON activities(program_id);
CREATE INDEX IF NOT EXISTS idx_faculty_members_program_id ON faculty_members(program_id);
CREATE INDEX IF NOT EXISTS idx_career_opportunities_program_id ON career_opportunities(program_id);
CREATE INDEX IF NOT EXISTS idx_laboratories_program_id ON laboratories(program_id);
CREATE INDEX IF NOT EXISTS idx_student_works_program_id ON student_works(program_id);
CREATE INDEX IF NOT EXISTS idx_alumni_program_id ON alumni(program_id);
CREATE INDEX IF NOT EXISTS idx_videos_program_id ON videos(program_id);
CREATE INDEX IF NOT EXISTS idx_faculty_research_faculty_id ON faculty_research(faculty_id);
CREATE INDEX IF NOT EXISTS idx_media_ref ON media(ref_id, ref_type);