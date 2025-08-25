# Class Diagram for Course Education Public Relations System

## Overview
This document presents the class diagram for the Course Education Public Relations System, showing the relationships between different models in the Laravel application.

## Models and Their Relationships

### Program
```php
class Program extends Model
{
    protected $primaryKey = 'program_id';
    
    // Attributes
    - program_name_th: string
    - program_name_en: string
    - degree_th: string
    - degree_en: string
    - credits_required: smallint
    - language_th: text
    - tuition_fee: decimal
    - curriculum_year: year
    
    // Relationships
    + activities(): HasMany
    + facultyMembers(): HasMany
    + careerOpportunities(): HasMany
    + laboratories(): HasMany
    + studentWorks(): HasMany
    + alumni(): HasMany
    + videos(): HasMany
    + media(): MorphMany
}
```

### Activity
```php
class Activity extends Model
{
    protected $primaryKey = 'activity_id';
    
    // Attributes
    - program_id: unsignedBigInteger
    - title_th: string
    - description_th: text
    - activity_date: date
    
    // Relationships
    + program(): BelongsTo
    + media(): MorphMany
}
```

### FacultyMember
```php
class FacultyMember extends Model
{
    protected $primaryKey = 'faculty_id';
    
    // Attributes
    - program_id: unsignedBigInteger
    - name_th: string
    - name_en: string
    - position_th: string
    - position_en: string
    - email: string
    - phone: string
    - biography_th: text
    - biography_en: text
    
    // Relationships
    + program(): BelongsTo
    + research(): HasMany
    + media(): MorphMany
}
```

### CareerOpportunity
```php
class CareerOpportunity extends Model
{
    protected $primaryKey = 'career_id';
    
    // Attributes
    - program_id: unsignedBigInteger
    - title_th: string
    - title_en: string
    - description_th: text
    - description_en: text
    
    // Relationships
    + program(): BelongsTo
}
```

### Laboratory
```php
class Laboratory extends Model
{
    protected $primaryKey = 'lab_id';
    
    // Attributes
    - program_id: unsignedBigInteger
    - name_th: string
    - name_en: string
    - description_th: text
    - description_en: text
    - equipment_th: text
    - equipment_en: text
    
    // Relationships
    + program(): BelongsTo
}
```

### StudentWork
```php
class StudentWork extends Model
{
    protected $primaryKey = 'work_id';
    
    // Attributes
    - program_id: unsignedBigInteger
    - title_th: string
    - title_en: string
    - description_th: text
    - description_en: text
    - year: year
    
    // Relationships
    + program(): BelongsTo
}
```

### Alumnus
```php
class Alumnus extends Model
{
    protected $primaryKey = 'alumni_id';
    
    // Attributes
    - program_id: unsignedBigInteger
    - name_th: string
    - name_en: string
    - graduation_year: year
    - current_position_th: string
    - current_position_en: string
    - company_th: string
    - company_en: string
    - biography_th: text
    - biography_en: text
    
    // Relationships
    + program(): BelongsTo
    + media(): MorphMany
}
```

### Video
```php
class Video extends Model
{
    protected $primaryKey = 'video_id';
    
    // Attributes
    - program_id: unsignedBigInteger
    - title_th: string
    - title_en: string
    - description_th: text
    - description_en: text
    - video_url: string
    - thumbnail_path: string
    
    // Relationships
    + program(): BelongsTo
}
```

### FacultyResearch
```php
class FacultyResearch extends Model
{
    protected $primaryKey = 'research_id';
    
    // Attributes
    - faculty_id: unsignedBigInteger
    - title_th: string
    - title_en: string
    - description_th: text
    - description_en: text
    - publication_date: date
    
    // Relationships
    + facultyMember(): BelongsTo
}
```

### Media
```php
class Media extends Model
{
    protected $primaryKey = 'media_id';
    
    // Attributes
    - mediaable_id: unsignedBigInteger
    - mediaable_type: string
    - file_path: string
    - file_type: string
    - is_cover: boolean
    
    // Relationships
    + mediaable(): MorphTo
}
```

## Relationship Diagram

```
[Program] 1-----* [Activity]
[Program] 1-----* [FacultyMember]
[Program] 1-----* [CareerOpportunity]
[Program] 1-----* [Laboratory]
[Program] 1-----* [StudentWork]
[Program] 1-----* [Alumnus]
[Program] 1-----* [Video]
[Program] 1-----* [Media] (polymorphic)

[FacultyMember] 1-----* [FacultyResearch]
[FacultyMember] 1-----* [Media] (polymorphic)

[Activity] 1-----* [Media] (polymorphic)
[Alumnus] 1-----* [Media] (polymorphic)
```

## Relationship Types

1. **One-to-Many Relationships**:
   - Program → Activities
   - Program → Faculty Members
   - Program → Career Opportunities
   - Program → Laboratories
   - Program → Student Works
   - Program → Alumni
   - Program → Videos
   - Faculty Member → Research

2. **Polymorphic Relationships**:
   - Media can belong to Program, Activity, FacultyMember, or Alumnus

## Notes
- All models use Eloquent ORM conventions
- Primary keys are explicitly defined for each model
- Foreign keys follow Laravel naming conventions
- Timestamps are automatically managed by Eloquent
- Polymorphic relationships allow Media to be associated with multiple model types