# 👥 Contributing to Larafolio

Thank you for considering contributing to Larafolio! We appreciate your time and effort to make this project better.

---

## Table of Contents

1. [Code of Conduct](#code-of-conduct)
2. [Getting Started](#getting-started)
3. [Development Workflow](#development-workflow)
4. [Coding Standards](#coding-standards)
5. [Testing Requirements](#testing-requirements)
6. [Documentation](#documentation)
7. [Types of Contributions](#types-of-contributions)
8. [Review Process](#review-process)
9. [Common Workflows](#common-workflows)
10. [Tips for Success](#tips-for-success)

---

## Code of Conduct

This project adheres to a Code of Conduct. By participating, you are expected to uphold this code:

- Be respectful and inclusive
- Focus on constructive feedback
- Keep discussions professional and on-topic
- Report unacceptable behavior to [project-maintainers@example.com]
- No harassment, discrimination, or abusive language

---

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 16+
- NPM or Yarn
- Git
- MySQL/MariaDB (for local testing)

### Fork & Clone

```bash
# 1. Fork the repository on GitHub
# Click "Fork" button on https://github.com/your-username/larafolio

# 2. Clone your fork
git clone https://github.com/your-username/larafolio.git
cd larafolio

# 3. Add upstream remote
git remote add upstream https://github.com/original-owner/larafolio.git

# 4. Create a feature branch
git checkout -b feature/your-feature-name
```

### Setup Development Environment

```bash
# Install dependencies
composer install
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create SQLite database for testing
touch database/database.sqlite

# Run migrations
php artisan migrate

# Build assets
npm run dev

# Run tests
php artisan test
```

---

## Development Workflow

### Branch Naming

- `feature/description` - New features
- `fix/description` - Bug fixes
- `docs/description` - Documentation changes
- `refactor/description` - Code refactoring
- `test/description` - Adding or updating tests

Examples: `feature/add-skill-categories`, `fix/responsive-mobile-menu`

### Commit Message Format

We follow [Conventional Commits](https://www.conventionalcommits.org/):

**Format:** `type(scope): description`

**Types:**
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation changes
- `style`: Code style changes
- `refactor`: Code refactoring
- `perf`: Performance improvement
- `test`: Adding or updating tests
- `chore`: Build process or auxiliary tool changes

**Examples:**
```bash
git commit -m "feat(auth): add two-factor authentication"
git commit -m "fix(ui): resolve mobile navigation overlap"
git commit -m "docs(readme): update installation instructions"
git commit -m "test(project): add project creation tests"
```

### Before Committing

```bash
# 1. Run tests
php artisan test

# 2. Check code style
./vendor/bin/pint

# 3. Run static analysis
./vendor/bin/phpstan

# 4. Security audit
composer audit
npm audit

# 5. Build assets
npm run build
```

---

## Coding Standards

### PHP Standards (PSR-12)

```php
<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    // 1. Type hints on all methods
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        // 2. Use meaningful variable names
        $validated = $request->validated();
        
        // 3. Single responsibility
        Project::create($validated);
        
        // 4. Early returns for error cases
        return redirect()->route('project.index');
    }
}
```

### Key Principles

- ✅ Type hints on all method parameters and return types
- ✅ Follow PSR-12 coding standard
- ✅ Maximum line length: 120 characters
- ✅ Use meaningful variable names
- ✅ Single Responsibility Principle
- ✅ Keep methods focused and small
- ✅ Use constants for magic numbers
- ✅ Document complex logic with comments

---

## Testing Requirements

### Test Coverage

- All new features must include tests
- Minimum 80% coverage for new code
- All existing tests must pass
- No regressions allowed

### Writing Tests

```php
<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_project(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)
            ->post(route('project.store'), [
                'name' => 'My Project',
                'project_url' => 'https://example.com',
                'image' => UploadedFile::fake()->image('project.jpg'),
                'skill_id' => Skill::factory()->create()->id,
            ]);

        $response->assertRedirect(route('project.index'));
        $this->assertDatabaseHas('projects', [
            'name' => 'My Project',
            'user_id' => $user->id,
        ]);
    }
}
```

### Running Tests

```bash
# All tests
php artisan test

# Specific file
php artisan test tests/Feature/ProjectControllerTest.php

# Specific test
php artisan test --filter test_user_can_create_project

# With coverage
php artisan test --coverage

# Stop on failure
php artisan test --stop-on-failure
```

---

## Documentation

### Code Comments

```php
// ✅ Good: Explain WHY, not WHAT
$projects = $user->projects()
    ->where('created_at', '>=', now()->subMonths(3))
    ->get();
// Only show projects from last 3 months for performance

// ❌ Bad: States the obvious
$projects = $user->projects()->get();  // Get user projects
```

### DocBlocks

```php
/**
 * Create a new project for the authenticated user.
 *
 * @param  StoreProjectRequest  $request  Validated project data
 * @return RedirectResponse              Redirect to project list
 */
public function store(StoreProjectRequest $request): RedirectResponse
{
    // Implementation...
}
```

### Update These Files

- **README.md** - User-facing documentation
- **ARCHITECTURE.md** - System design
- **TESTING.md** - Testing guide
- **SECURITY.md** - Security features
- **DEPLOYMENT.md** - Deployment guide

---

## Types of Contributions

### Bug Reports

Include:
- PHP and Laravel versions
- Steps to reproduce
- Expected vs actual behavior
- Error logs/stack trace
- Browser/OS (if frontend issue)

### Feature Requests

Include:
- Clear description of feature
- Why it's needed
- Use case examples
- Proposed implementation (optional)

### Documentation Improvements

- Fix typos/unclear explanations
- Add missing sections
- Improve examples
- Add diagrams/visuals

---

## Review Process

### What Maintainers Look For

✅ **Will be approved if:**
- Tests pass and cover new code
- Follows coding standards
- Has clear purpose/description
- Doesn't break existing features
- Includes documentation updates
- Code is reviewable and maintainable

❌ **Will be rejected if:**
- Missing tests
- Breaks existing functionality
- Doesn't follow standards
- Unclear or poor documentation
- Introduces security vulnerabilities
- Changes public API without discussion

### Pull Request Checklist

- [ ] Branch created from `develop` branch
- [ ] Tests added/updated and passing
- [ ] Code follows PSR-12 standards
- [ ] PHPStan checks pass
- [ ] Documentation updated
- [ ] PR title follows conventional commits
- [ ] PR description is clear
- [ ] No merge conflicts
- [ ] Commits are atomic and well-described

---

## Common Workflows

### Adding a New Feature

```bash
# 1. Create feature branch from develop
git checkout develop
git pull upstream develop
git checkout -b feature/your-feature

# 2. Implement feature
# - Add model/migration if needed
# - Add controller/routes if needed
# - Add validation if needed
# - Create tests
# - Update documentation

# 3. Run all checks
php artisan test
./vendor/bin/pint
./vendor/bin/phpstan
composer audit

# 4. Commit
git add .
git commit -m "feat(scope): Add new feature"

# 5. Push and create PR
git push origin feature/your-feature
# Open PR on GitHub with template filled
```

### Fixing a Bug

```bash
# 1. Create fix branch
git checkout -b fix/bug-name

# 2. Write test that reproduces bug first
# - Create test that fails
# - Verify it fails

# 3. Fix the bug
# - Make minimal changes
# - Don't refactor while fixing

# 4. Verify test passes
php artisan test --filter test_name

# 5. Commit with reference
git commit -m "fix(scope): Resolve bug #123"

# 6. Push and create PR
git push origin fix/bug-name
```

---

## Tips for Success

### ✅ Do's

1. Start with small contributions (typos, docs)
2. Discuss major changes first (open issue)
3. Keep PRs focused on single feature/fix
4. Write clear commit messages
5. Include tests with every change
6. Update documentation
7. Respond to feedback promptly
8. Be respectful and kind

### ❌ Don'ts

1. Don't make massive changes in one PR
2. Don't ignore code review feedback
3. Don't commit without tests
4. Don't change unrelated code
5. Don't use profanity
6. Don't commit directly to main/develop
7. Don't ignore failing tests
8. Don't make architectural changes without discussion

---

## Getting Help

### Resources

- [README.md](./README.md) - Installation and usage
- [ARCHITECTURE.md](./ARCHITECTURE.md) - System design
- [TESTING.md](./TESTING.md) - Testing guide
- [SECURITY.md](./SECURITY.md) - Security features
- [DEPLOYMENT.md](./DEPLOYMENT.md) - Deployment guide

### Questions?

1. Check documentation first
2. Search existing issues
3. Create GitHub issue for questions
4. Email: contributors@example.com

---

## Recognition

Contributors will be recognized in:
- [CHANGELOG.md](./CHANGELOG.md) - For significant contributions
- GitHub Contributors graph
- Project README (major contributors)
- Release notes

---

## License

By contributing to Larafolio, you agree that your contributions will be licensed under the same MIT License.

---

**Happy Contributing! 👥**
git push origin feature/your-feature
```

## 📧 Contact

For questions or suggestions, please open an issue or contact the maintainers.

---

**Thank you for contributing to Larafolio! 🎉**