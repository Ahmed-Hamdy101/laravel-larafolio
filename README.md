# 🚀 Larafolio — Laravel Full-Stack Portfolio System

![Laravel](https://img.shields.io/badge/Laravel-12.0-red?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-8.2-blue?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)
![Tests](https://img.shields.io/badge/Tests-45%2B-success?style=flat-square)

<img src='./proj-img/screenshot-portfolio.png' alt='Larafolio Screenshot' />

**Larafolio** is a full-stack, production-ready portfolio management system built with **Laravel 12**.  
It includes robust authentication, an admin panel, comprehensive CRUD functionality for projects and skills, authorization policies, and an interactive board to visualize and manage your portfolio data — all designed for developers who want a professional, secure, and scalable portfolio.

---

## ✨ Key Features

### 🔐 Authentication & Security
- **Secure login & registration** with Laravel Breeze
- **User session management** with secure cookies
- **Email verification** support
- **Password hashing** with Bcrypt
- **CSRF protection** on all forms
- **Authorization policies** for resource ownership validation

### 🧭 Admin Dashboard
- **Unified panel** to manage projects and skills
- **Quick statistics** and activity overview
- **User profile management**
- **Data visualization** with organized layouts

### ⚙️ CRUD Operations
- **Full project management** (Create, Read, Update, Delete)
  - Project name and description
  - Project URL/link
  - Associated skill
  - Image upload (JPG, PNG, GIF, SVG)
  
- **Full skill management** (Create, Read, Update, Delete)
  - Skill name
  - Skill icon/image
  - Pagination support (10 per page)

### 🛡️ Authorization & Policies
- **Resource ownership** validation
- **User can only manage** their own projects and skills
- **Automatic policy checks** on update/delete operations
- **Graceful error handling** with proper HTTP responses

### 🧱 Data Management
- **Relationship management** between users, projects, and skills
- **Cascading deletes** for data integrity
- **Automatic cleanup** of associated images
- **Consistent database state** maintenance

### 💅 Responsive UI
- **Modern, clean design** with TailwindCSS
- **Mobile-friendly** interface
- **Intuitive navigation**
- **Real-time validation** feedback

### 📸 File Management
- **Secure image upload** with MIME type validation
- **Automatic storage** in organized folders
- **Size validation** (max 2MB per image)
- **Cleanup** on update/delete operations
- **Public CDN-ready** file serving

---

## 🧰 Tech Stack

| Layer | Technologies |
|-------|---|
| **Framework** | Laravel 12.0+ |
| **Backend** | PHP 8.2+ |
| **Frontend** | Blade templates, TailwindCSS, Vite |
| **Database** | MySQL 8.0+ / MariaDB 10.5+ |
| **Authentication** | Laravel Breeze |
| **Authorization** | Laravel Policies |
| **Validation** | Form Requests |
| **Testing** | Pest PHP 3.8+, Laravel Testing Utilities |
| **Assets** | Vite, TailwindCSS, Alpine.js |
| **Queue** | Available for async operations |
| **Deployment** | Apache, Nginx, Docker-ready |

---

## 📋 Requirements

- **PHP**: 8.2 or higher
- **Composer**: Latest version
- **MySQL/MariaDB**: 8.0+ / 10.5+
- **Node.js**: 16+ (for asset compilation)
- **NPM or Yarn**: Latest version

---

## ⚙️ Installation

### 1️⃣ Clone the Repository

```bash
git clone https://github.com/your-username/larafolio.git
cd larafolio
```

### 2️⃣ Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3️⃣ Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4️⃣ Configure Database

Edit `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=larafolio
DB_USERNAME=root
DB_PASSWORD=
```

### 5️⃣ Run Migrations

```bash
# Run all migrations (including the new user_id relationships)
php artisan migrate

# Or with seeding (if available)
php artisan migrate --seed
```

### 6️⃣ Create Storage Link

```bash
# Create symbolic link for public file access
php artisan storage:link
```

### 7️⃣ Build Frontend Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 8️⃣ Start Development Server

```bash
# Option 1: Using Artisan
php artisan serve

# Option 2: Using Docker (if configured)
docker-compose up -d

# Option 3: Use the development script
composer run dev
```

Visit `http://localhost:8000` in your browser.

---

## 🚀 Quick Start Guide

### Create Your First Project

1. **Login/Register** at `http://localhost:8000`
2. Navigate to **Dashboard** → **Projects**
3. Click **Create New Project**
4. Fill in:
   - **Project Name**: Your project title
   - **Project URL**: Link to your project (must be valid URL)
   - **Image**: Upload project screenshot
   - **Associated Skill**: Select a skill this project uses
5. Click **Create** → Your project is live!

### Create Your First Skill

1. Navigate to **Dashboard** → **Skills**
2. Click **Create New Skill**
3. Fill in:
   - **Skill Name**: (e.g., "Laravel", "React", "PHP")
   - **Skill Image**: Upload skill icon/logo
4. Click **Create** → Skill added to your portfolio!

### Manage Your Portfolio

- **View**: See all your projects/skills on a paginated board
- **Edit**: Click edit button to update details and image
- **Delete**: Remove projects/skills with confirmation
- **Update Profile**: Go to Profile page to manage account details

---

## 📁 Project Structure

```
larafolio/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Application controllers
│   │   │   ├── ProjectsController.php
│   │   │   ├── SkillController.php
│   │   │   ├── ProfileController.php
│   │   │   └── HomeController.php
│   │   ├── Requests/             # Form request validation classes
│   │   │   ├── StoreProjectRequest.php
│   │   │   ├── UpdateProjectRequest.php
│   │   │   ├── StoreSkillRequest.php
│   │   │   └── UpdateSkillRequest.php
│   │   └── Middleware/           # Custom middleware
│   ├── Models/                   # Database models
│   │   ├── User.php
│   │   ├── Project.php
│   │   └── Skill.php
│   ├── Policies/                 # Authorization policies
│   │   ├── ProjectPolicy.php
│   │   └── SkillPolicy.php
│   └── Providers/                # Service providers
│       ├── AuthServiceProvider.php
│       └── AppServiceProvider.php
├── database/
│   ├── factories/                # Model factories for testing
│   │   ├── UserFactory.php
│   │   ├── ProjectFactory.php
│   │   └── SkillFactory.php
│   └── migrations/               # Database migrations
├── resources/
│   ├── views/
│   │   ├── layouts/              # Layout templates
│   │   ├── auth/                 # Authentication views
│   │   ├── project/              # Project management views
│   │   ├── skills/               # Skill management views
│   │   ├── profile/              # Profile views
│   │   ├── components/           # Reusable components
│   │   ├── home/                 # Home page views
│   │   └── dashboard.blade.php   # Dashboard view
│   ├── css/
│   │   └── app.css               # Application styles
│   └── js/
│       ├── app.js                # Application JavaScript
│       └── bootstrap.js          # Bootstrap configuration
├── routes/
│   ├── web.php                   # Web routes
│   └── auth.php                  # Authentication routes
├── storage/
│   ├── app/
│   │   └── public/               # File storage
│   │       ├── projects/         # Project images
│   │       └── skills/           # Skill images
│   └── logs/                     # Application logs
├── tests/
│   ├── Feature/                  # Feature tests
│   │   ├── ProjectControllerTest.php
│   │   └── SkillControllerTest.php
│   ├── Unit/                     # Unit tests
│   │   └── ModelRelationshipsTest.php
│   └── TestCase.php              # Base test class
├── config/                       # Configuration files
├── docker-compose.yml            # Docker configuration
├── phpunit.xml                   # PHPUnit configuration
├── vite.config.js                # Vite configuration
├── ARCHITECTURE.md               # Architecture documentation
└── README.md                     # This file
```

---

## 🧪 Testing

The project includes **45+ comprehensive test cases** covering:

### Test Categories

1. **Feature Tests** (35 tests)
   - Controller functionality
   - HTTP requests/responses
   - Authorization checks
   - File uploads
   - Validation rules

2. **Unit Tests** (10 tests)
   - Model relationships
   - Cascading deletes
   - Fillable attributes

### Running Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/ProjectControllerTest.php

# Run with coverage report
php artisan test --coverage

# Run tests matching pattern
php artisan test --filter test_user_can_create_project
```

### Test Examples

```bash
# ProjectControllerTest
- test_user_can_view_projects_index
- test_authenticated_user_can_create_project
- test_user_cannot_update_another_user_project
- test_user_can_delete_own_project
- ... (16 total)

# SkillControllerTest
- test_user_can_view_skills_index
- test_authenticated_user_can_create_skill
- test_skill_name_must_be_unique
- test_user_cannot_delete_another_user_skill
- ... (19 total)

# ModelRelationshipsTest
- test_user_has_many_projects
- test_project_belongs_to_skill
- test_cascading_deletes_work_properly
- ... (10 total)
```

---

## 🔑 Key API Endpoints

### Authentication Routes
```
POST   /register              Create new account
POST   /login                 User login
POST   /logout                User logout
GET    /forgot-password       Forgot password form
POST   /forgot-password       Send reset link
GET    /reset-password        Reset password form
POST   /reset-password        Update password
```

### Project Routes (Protected - Requires Authentication)
```
GET    /project               List all projects
GET    /project/create        Create project form
POST   /project               Store new project
GET    /project/{id}          Show project details
GET    /project/{id}/edit     Edit project form
PATCH  /project/{id}          Update project
DELETE /project/{id}          Delete project
```

### Skill Routes (Protected - Requires Authentication)
```
GET    /skills                List all skills (paginated)
GET    /skills/create         Create skill form
POST   /skills                Store new skill
GET    /skills/{id}           Show skill details
GET    /skills/{id}/edit      Edit skill form
PATCH  /skills/{id}           Update skill
DELETE /skills/{id}           Delete skill
```

### Other Routes
```
GET    /                      Home page
GET    /dashboard             Admin dashboard
GET    /profile               Edit profile page
PATCH  /profile               Update profile
DELETE /profile               Delete account
```

---

## 🔒 Authorization & Policies

The application implements **Laravel Policies** for fine-grained authorization:

### ProjectPolicy
- `viewAny()` - Anyone can view all projects
- `view()` - Anyone can view a specific project
- `create()` - Authenticated users can create
- `update()` - Only project owner can update
- `delete()` - Only project owner can delete
- `restore()` - Only owner can restore
- `forceDelete()` - Only owner can force delete

### SkillPolicy
- Same as ProjectPolicy but for skills

### Usage in Controllers
```php
public function update(UpdateProjectRequest $request, Project $project)
{
    // This checks the ProjectPolicy::update() method
    $this->authorize('update', $project);
    
    // Only project owner reaches here
    $project->update($request->validated());
}
```

---

## 📊 Database Schema

### Users Table
```sql
CREATE TABLE users (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255),
  email VARCHAR(255) UNIQUE,
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255),
  remember_token VARCHAR(100),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

### Projects Table
```sql
CREATE TABLE projects (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255),
  image VARCHAR(255),
  project_url VARCHAR(255),
  skill_id BIGINT FOREIGN KEY REFERENCES skills(id),
  user_id BIGINT FOREIGN KEY REFERENCES users(id) ON DELETE CASCADE,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  INDEX skill_id_index,
  INDEX user_id_index
);
```

### Skills Table
```sql
CREATE TABLE skills (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255),
  image VARCHAR(255),
  user_id BIGINT FOREIGN KEY REFERENCES users(id) ON DELETE CASCADE,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  INDEX user_id_index
);
```

---

## 🛠️ Development Workflow

### Local Development

```bash
# Start development environment
composer run dev
# Runs: Artisan server + Queue worker + Vite bundler

# Or manually:
php artisan serve
npm run dev
```

### Code Quality

```bash
# Run tests
php artisan test

# Run linting (if configured)
./vendor/bin/pint

# Run static analysis (if configured)
./vendor/bin/phpstan analyse
```

### Database Management

```bash
# Create fresh database
php artisan migrate:fresh

# Seed with test data
php artisan migrate:fresh --seed

# Rollback last migration
php artisan migrate:rollback

# Check migration status
php artisan migrate:status
```

---

## 🚢 Deployment

### Prerequisites
- Server with PHP 8.2+, Composer, Node.js
- MySQL database access
- SSH access to server

### Deployment Steps

1. **Clone repository**
   ```bash
   git clone https://github.com/your-username/larafolio.git
   ```

2. **Install dependencies**
   ```bash
   composer install --no-dev
   npm ci
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   # Edit .env with production values
   ```

4. **Build assets**
   ```bash
   npm run build
   ```

5. **Migrate database**
   ```bash
   php artisan migrate --force
   ```

6. **Cache configuration**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

7. **Set permissions**
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

8. **Create symbolic link**
   ```bash
   php artisan storage:link
   ```

### Using Docker

```bash
# Build and run
docker-compose up -d

# Run migrations
docker-compose exec app php artisan migrate
```

---

## 🐛 Troubleshooting

### Common Issues

**1. Storage Link Not Working**
```bash
# Remove old link and create new
rm public/storage
php artisan storage:link
```

**2. File Uploads Not Saving**
- Check `storage/app/public` directory permissions
- Ensure `storage:link` has been run
- Verify disk configuration in `config/filesystems.php`

**3. Database Connection Error**
- Verify `.env` database credentials
- Ensure MySQL service is running
- Check database exists: `php artisan db:show`

**4. Permission Denied on Storage**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

**5. Tests Failing**
```bash
# Use SQLite for testing (no external DB needed)
php artisan test --env=testing
```

---

## 📚 Architecture & Documentation

For detailed architecture information, see [ARCHITECTURE.md](./ARCHITECTURE.md) which includes:

- System architecture diagrams
- Data flow diagrams
- Database relationship diagrams
- Authentication & authorization flows
- Request validation pipeline
- File storage structure
- Middleware stack
- Testing architecture
- Security features
- Performance considerations

---

## 🤝 Contributing

We welcome contributions! Please:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

Please ensure:
- All tests pass (`php artisan test`)
- Code follows PSR-12 standards (run `pint` if available)
- New features include tests
- Documentation is updated

---

## 📝 License

This project is open-source and licensed under the **MIT License** - see the [LICENSE](./LICENSE) file for details.

---

## 🙏 Acknowledgments

- **Laravel Framework** - For the incredible framework
- **Laravel Breeze** - For authentication scaffolding
- **Pest PHP** - For testing framework
- **TailwindCSS** - For styling
- **Contributors** - For improvements and bug reports

---

## 📧 Support & Contact

For support, questions, or suggestions:

- **Issues**: Open a GitHub issue
- **Email**: support@example.com
- **Discussion**: GitHub Discussions

---

## 🎯 Roadmap

Planned features for future releases:

- [ ] Portfolio public view
- [ ] Project categories/tags
- [ ] Skill proficiency levels
- [ ] Project timeline/timeline
- [ ] Email notifications
- [ ] Image optimization/cropping
- [ ] SEO optimization
- [ ] API endpoints
- [ ] Dark mode
- [ ] Multi-language support

---

**Made with ❤️ for developers who want a professional portfolio**
cd Larafolio
````

### 2️⃣ Install Dependencies

```bash
composer install
npm install && npm run dev
```

### 3️⃣ Environment Setup

Copy `.env.example` to `.env` and configure your database:

```bash
cp .env.example .env
```

Update the following in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio
DB_USERNAME=root
DB_PASSWORD=root
```

### 4️⃣ Generate Key & Migrate

```bash
php artisan key:generate
```

### 5️⃣ Run the Server

```bash
php artisan serve
```

Now open your browser at **[http://localhost:8000](http://localhost:8000)** 🎉

---

## 🧑‍💻 Admin Credentials (Demo)

```
Email: admin@example.com
Password: password
```

*(You can edit these in the seeder file if you want custom credentials.)*

---

## 📂 Project Structure

```
Larafolio/
├── app/
│   ├── Http/
│   ├── Models/
│   ├── Controllers/
├── database/
│   ├── migrations/
│   ├── seeders/
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
└── routes/
    ├── web.php
```

---


## 🤝 Contributing

1. Fork the repository
2. Create your feature branch: `git checkout -b feature/AmazingFeature`
3. Commit your changes: `git commit -m 'Add AmazingFeature'`
4. Push to the branch: `git push origin feature/AmazingFeature`
5. Open a Pull Request

---

## 📜 License

This project is licensed under the **MIT License** — feel free to use and modify it.

---

## 🌟 Acknowledgments

Built with ❤️ by **Ahmed-Hamdy101**

> “Code your story. Craft your portfolio. Show your evolution.”
