# 🏗️ Larafolio - Architecture Documentation

## System Architecture Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                        CLIENT LAYER                              │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │  Browser                                                  │   │
│  │  - Dashboard                                             │   │
│  │  - Project Management                                   │   │
│  │  - Skill Management                                     │   │
│  │  - Profile Management                                   │   │
│  │  - Authentication (Login/Register)                      │   │
│  └──────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────┘
                            ↓ HTTP Requests
┌─────────────────────────────────────────────────────────────────┐
│                     WEB SERVER LAYER (Nginx/Apache)             │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │  Route Handler (routes/web.php)                          │   │
│  │  - Authentication Routes (auth.php)                      │   │
│  │  - Web Routes (web.php)                                  │   │
│  └──────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────────┐
│                   APPLICATION LAYER (Laravel)                   │
│                                                                   │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │  HTTP Controllers                                         │   │
│  │  ┌────────────────────────┐  ┌────────────────────────┐  │   │
│  │  │ ProjectsController     │  │ SkillController        │  │   │
│  │  │ - index()              │  │ - index()              │  │   │
│  │  │ - create()             │  │ - create()             │  │   │
│  │  │ - store()              │  │ - store()              │  │   │
│  │  │ - show()               │  │ - show()               │  │   │
│  │  │ - edit()               │  │ - edit()               │  │   │
│  │  │ - update()             │  │ - update()             │  │   │
│  │  │ - destroy()            │  │ - destroy()            │  │   │
│  │  └────────────────────────┘  └────────────────────────┘  │   │
│  │                                                            │   │
│  │  ┌────────────────────────┐  ┌────────────────────────┐  │   │
│  │  │ ProfileController      │  │ HomeController         │  │   │
│  │  │ PanelController        │  │                        │  │   │
│  │  └────────────────────────┘  └────────────────────────┘  │   │
│  └──────────────────────────────────────────────────────────┘   │
│                            ↓                                     │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │  Form Requests (Validation Layer)                        │   │
│  │  - StoreProjectRequest                                   │   │
│  │  - UpdateProjectRequest                                  │   │
│  │  - StoreSkillRequest                                     │   │
│  │  - UpdateSkillRequest                                    │   │
│  └──────────────────────────────────────────────────────────┘   │
│                            ↓                                     │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │  Models (Business Logic)                                 │   │
│  │  ┌────────────────────┐  ┌──────────────────┐            │   │
│  │  │ User               │  │ Project          │            │   │
│  │  │ - id               │  │ - id             │            │   │
│  │  │ - name             │  │ - name           │            │   │
│  │  │ - email            │  │ - image          │            │   │
│  │  │ - password         │  │ - project_url    │            │   │
│  │  │ Relationships:     │  │ - skill_id (FK)  │            │   │
│  │  │ - projects()       │  │ - user_id (FK)   │            │   │
│  │  │ - skills()         │  │ Relationships:   │            │   │
│  │  │                    │  │ - skill()        │            │   │
│  │  │                    │  │ - user()         │            │   │
│  │  └────────────────────┘  └──────────────────┘            │   │
│  │                                                            │   │
│  │  ┌──────────────────────────────────────┐                │   │
│  │  │ Skill                                 │                │   │
│  │  │ - id                                  │                │   │
│  │  │ - name                                │                │   │
│  │  │ - image                               │                │   │
│  │  │ - user_id (FK)                        │                │   │
│  │  │ Relationships:                        │                │   │
│  │  │ - projects()                          │                │   │
│  │  │ - user()                              │                │   │
│  │  └──────────────────────────────────────┘                │   │
│  └──────────────────────────────────────────────────────────┘   │
│                            ↓                                     │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │  Policies (Authorization Layer)                          │   │
│  │  - ProjectPolicy                                         │   │
│  │  - SkillPolicy                                           │   │
│  └──────────────────────────────────────────────────────────┘   │
│                            ↓                                     │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │  Views (Blade Templates)                                 │   │
│  │  ├── layouts/                                            │   │
│  │  ├── auth/                                               │   │
│  │  ├── project/                                            │   │
│  │  ├── skills/                                             │   │
│  │  ├── profile/                                            │   │
│  │  └── components/                                         │   │
│  └──────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────────┐
│                     DATA LAYER                                   │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │  Database (MySQL/MariaDB)                                │   │
│  │  ┌────────────────┐  ┌────────────────┐                 │   │
│  │  │ users table    │  │ projects table │                 │   │
│  │  │ - id (PK)      │  │ - id (PK)      │                 │   │
│  │  │ - name         │  │ - name         │                 │   │
│  │  │ - email        │  │ - image        │                 │   │
│  │  │ - password     │  │ - project_url  │                 │   │
│  │  │ - email_v...   │  │ - skill_id (FK)│                 │   │
│  │  └────────────────┘  │ - user_id (FK) │                 │   │
│  │                      └────────────────┘                 │   │
│  │  ┌────────────────────┐                                 │   │
│  │  │ skills table       │                                 │   │
│  │  │ - id (PK)          │                                 │   │
│  │  │ - name             │                                 │   │
│  │  │ - image            │                                 │   │
│  │  │ - user_id (FK)     │                                 │   │
│  │  └────────────────────┘                                 │   │
│  │                                                          │   │
│  │  ┌────────────────────┐                                 │   │
│  │  │ Storage (Public)   │                                 │   │
│  │  │ ├── projects/      │                                 │   │
│  │  │ ├── skills/        │                                 │   │
│  │  │ └── avatars/       │                                 │   │
│  │  └────────────────────┘                                 │   │
│  └──────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────┘
```

## Data Flow Diagram

### Creating a Project

```
User Interface (Form)
        ↓
POST /project (Route)
        ↓
ProjectsController::store()
        ↓
StoreProjectRequest::validate()
        ↓
Project::create()
        ↓
Database Insert
        ↓
Storage::store() (Image Upload)
        ↓
Redirect with Success Message
        ↓
User sees confirmation
```

### Updating a Project

```
User Interface (Edit Form)
        ↓
PATCH /project/{id} (Route)
        ↓
ProjectsController::update()
        ↓
ProjectPolicy::update() (Authorization Check)
        ↓
UpdateProjectRequest::validate()
        ↓
Project::update()
        ↓
Old Image Cleanup (if new image)
        ↓
Storage::store() (New Image)
        ↓
Database Update
        ↓
Redirect with Success Message
```

### Deleting a Project

```
User Interface (Delete Button)
        ↓
DELETE /project/{id} (Route)
        ↓
ProjectsController::destroy()
        ↓
ProjectPolicy::delete() (Authorization Check)
        ↓
Storage::delete() (Image Cleanup)
        ↓
Project::delete()
        ↓
Database Delete (Cascade on related records)
        ↓
Redirect with Success Message
```

## Database Relationship Diagram

```
┌──────────────────┐         ┌──────────────────┐
│      Users       │         │      Skills      │
├──────────────────┤         ├──────────────────┤
│ id (PK)          │1────∞   │ id (PK)          │
│ name             │         │ name             │
│ email            │         │ image            │
│ password         │         │ user_id (FK) ───┐
│ email_verified_at│         └──────────────────┘
│ remember_token   │                │
│ timestamps       │                │ has_many
└──────────────────┘                │
         │                          │
         │                          ↑
         │                   ┌──────────────────┐
         │ has_many          │    Projects      │
         │                   ├──────────────────┤
         └──────────────────→│ id (PK)          │
                             │ name             │
                             │ image            │
                             │ project_url      │
                             │ skill_id (FK) ───┐
                             │ user_id (FK)     │
                             │ timestamps       │
                             └──────────────────┘
                                     ↑
                                     │ belongs_to
                                     │
                             ┌───────┘
                             │
                      ┌──────────────────┐
                      │      Skills      │
                      ├──────────────────┤
                      │ id (PK)          │
                      │ name             │
                      │ image            │
                      │ user_id (FK)     │
                      │ timestamps       │
                      └──────────────────┘
```

## Authentication & Authorization Flow

```
┌─────────────────────────────────────────────────────────┐
│              Authentication Flow                         │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  1. User visits /login                                  │
│     ↓                                                    │
│  2. Authenticates with email/password                   │
│     ↓                                                    │
│  3. Laravel Breeze validates credentials               │
│     ↓                                                    │
│  4. Session created & user is authenticated            │
│     ↓                                                    │
│  5. Redirect to /dashboard                             │
│                                                          │
└─────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────┐
│           Authorization Flow (Policies)                 │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  1. User requests to update/delete resource            │
│     ↓                                                    │
│  2. Controller calls $this->authorize('action',         │
│     $resource)                                          │
│     ↓                                                    │
│  3. Corresponding Policy method is called              │
│     - ProjectPolicy::update()                           │
│     - SkillPolicy::delete()                             │
│     ↓                                                    │
│  4. Policy checks: $user->id === $resource->user_id   │
│     ↓                                                    │
│  5. If authorized, proceed; else throw ForbiddenHttpException
│                                                          │
└─────────────────────────────────────────────────────────┘
```

## Request Validation Flow

```
HTTP Request
    ↓
Route Handler
    ↓
Controller Method (type-hinted FormRequest)
    ↓
FormRequest::authorize() [Check if user is authenticated]
    ↓
FormRequest::rules() [Get validation rules]
    ↓
Laravel Validator
    ↓
    ├── If validation passes → validated() array returned
    │                              ↓
    │                         Controller processes data
    │
    └── If validation fails → redirect back with errors
                                 ↓
                            Flash error messages to session
                                 ↓
                            Return to form with old input
```

## File Storage Architecture

```
/storage/
├── app/
│   └── public/
│       ├── projects/
│       │   ├── project-uuid-1.jpg
│       │   ├── project-uuid-2.png
│       │   └── ...
│       ├── skills/
│       │   ├── skill-uuid-1.jpg
│       │   ├── skill-uuid-2.png
│       │   └── ...
│       └── avatars/
│           └── ...
├── framework/
│   ├── cache/
│   ├── sessions/
│   ├── testing/
│   └── views/
└── logs/
    └── laravel.log
```

## Middleware Stack

```
Web Routes (routes/web.php) Middleware Stack:

1. CheckForMaintenanceMode (Built-in)
2. HandleCors (CORS handling)
3. ConvertEmptyStringsToNull (Form helpers)
4. TrimStrings (Form helpers)
5. ValidatePostSize (Prevent large uploads)
6. VerifyCsrfToken (CSRF protection on POST/PUT/DELETE)
7. StartSession (Session management)
8. ShareErrorsFromSession (Error flash)
9. VerifyEmail (Email verification - if enabled)
10. Authenticate:web (Check if authenticated)
11. Verified (Email verified check)

Auth Routes use these middleware groups instead
```

## Testing Architecture

```
Tests/
├── Feature/
│   ├── ProjectControllerTest.php
│   │   ├── test_user_can_view_projects_index()
│   │   ├── test_user_can_create_project()
│   │   ├── test_user_cannot_update_another_user_project()
│   │   ├── test_user_can_delete_own_project()
│   │   └── ... (16 tests total)
│   │
│   └── SkillControllerTest.php
│       ├── test_user_can_view_skills_index()
│       ├── test_user_can_create_skill()
│       ├── test_user_cannot_update_another_user_skill()
│       ├── test_user_can_delete_own_skill()
│       └── ... (19 tests total)
│
└── Unit/
    └── ModelRelationshipsTest.php
        ├── test_user_has_many_projects()
        ├── test_project_belongs_to_skill()
        ├── test_cascading_deletes()
        └── ... (10 tests total)

Total: 45+ Test Cases covering:
- CRUD Operations
- Authorization/Policies
- Validation Rules
- File Uploads
- Relationships
- Cascading Deletes
```

## Security Features

```
1. Authentication
   - Laravel Breeze
   - Session-based auth
   - Password hashing (Bcrypt)
   - Email verification (optional)

2. Authorization
   - Policies (ProjectPolicy, SkillPolicy)
   - Resource ownership checks
   - $this->authorize() gates

3. Validation
   - Form Request validation
   - Custom validation messages
   - Image validation (MIME types, size)
   - URL validation

4. CSRF Protection
   - @csrf token in forms
   - VerifyCsrfToken middleware

5. Storage Security
   - Files stored outside public folder
   - Symbolic links to storage/app/public
   - Private/public access control

6. Database Security
   - Parameterized queries (Eloquent ORM)
   - Foreign key constraints
   - Cascading deletes for data integrity
```

## Deployment Architecture

```
┌──────────────────────────────┐
│    Development Environment    │
│  - SQLite or Local MySQL      │
│  - Local File Storage         │
│  - Artisan Server             │
└──────────────────────────────┘
           ↓ (git push)
┌──────────────────────────────┐
│   Repository (GitHub/GitLab)  │
│  - CI/CD Pipelines            │
│  - Testing & Linting          │
└──────────────────────────────┘
           ↓ (deploy)
┌──────────────────────────────┐
│   Production Environment       │
│  - Nginx/Apache Web Server     │
│  - MySQL Database              │
│  - S3 or Local File Storage    │
│  - SSL/TLS Certificates        │
│  - Environment Configuration   │
└──────────────────────────────┘
```

## Performance Considerations

```
1. Database Optimization
   - Eager loading with ->with()
   - Pagination for large datasets
   - Indexes on foreign keys
   - Query caching where appropriate

2. File Upload Optimization
   - Image validation before storage
   - File size limits (max 2048 KB)
   - MIME type validation
   - Lazy loading of images

3. Caching Strategy
   - Route caching in production
   - Config caching
   - View compilation caching

4. Asset Pipeline
   - Vite for bundling (CSS/JS)
   - Minification in production
   - Asset versioning

5. Queue System
   - Email notifications (if added)
   - Image processing (if added)
   - Async operations
```
