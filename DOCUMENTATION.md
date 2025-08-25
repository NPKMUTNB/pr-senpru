# Documentation Files

This project includes several documentation files to help understand the system architecture and design.

## Class Diagram Documentation

### 1. class.md
- **Format**: Markdown
- **Description**: Text-based class diagram showing all models, their attributes, and relationships
- **Contents**:
  - Overview of the system
  - Detailed model definitions with attributes and methods
  - Relationship diagram
  - Relationship types explanation
  - Implementation notes

### 2. class.html
- **Format**: HTML
- **Description**: Web-based version of the class documentation with enhanced styling
- **Contents**:
  - Same information as class.md but presented in a web-friendly format
  - Bootstrap styling for better visual presentation
  - Syntax highlighting for code examples
  - Responsive design for different screen sizes

### 3. class-diagram.md
- **Format**: Markdown with Mermaid.js syntax
- **Description**: Visual class diagram using Mermaid.js notation
- **Contents**:
  - Mermaid.js class diagram definition
  - Visual representation of models and their relationships
  - Cardinality indicators
  - Relationship labels

### 4. class-diagram.html
- **Format**: HTML with embedded Mermaid.js
- **Description**: Interactive visual class diagram that renders in web browsers
- **Contents**:
  - Same Mermaid.js diagram as class-diagram.md
  - Interactive rendering using Mermaid.js library
  - Bootstrap styling
  - Responsive design

## How to View the Documentation

### Viewing Markdown Files
- Open `.md` files in any text editor
- View with Markdown preview in IDEs like VS Code
- Convert to HTML using tools like Pandoc

### Viewing HTML Files
- Open `.html` files directly in any web browser
- Host on a web server for online access

### Viewing Mermaid Diagrams
1. **In Browser**: Open `class-diagram.html` in a modern web browser (requires internet connection)
2. **Online Editor**: Copy the Mermaid code from `class-diagram.md` and paste it into [Mermaid Live Editor](https://mermaid.live/)
3. **IDE Plugins**: Use Mermaid plugins for VS Code, IntelliJ IDEA, or other IDEs

## Relationship Legend

In all diagrams:
- `1` represents "one"
- `*` or `0..*` represents "zero or many"
- Lines between classes show relationships
- Labels on lines indicate the type of relationship

## Models Included

1. **Program** - Main program/curriculum information
2. **Activity** - Events and activities related to the program
3. **FacultyMember** - Teaching staff information
4. **CareerOpportunity** - Career paths for graduates
5. **Laboratory** - Lab facilities information
6. **StudentWork** - Student projects and achievements
7. **Alumnus** - Graduate information
8. **Video** - Promotional and educational videos
9. **FacultyResearch** - Research work by faculty members
10. **Media** - Polymorphic media storage (images, videos)

## Relationship Types

1. **One-to-Many Relationships**:
   - Program has many Activities, Faculty Members, etc.
   - Faculty Member has many Research works

2. **Polymorphic Relationships**:
   - Media can belong to Program, Activity, FacultyMember, or Alumnus

## Notes

- All documentation files are kept up-to-date with the current system implementation
- The diagrams reflect the actual Eloquent ORM relationships in the Laravel application
- Primary keys and foreign keys follow Laravel conventions with explicit definitions where needed