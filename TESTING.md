# 🧪 Testing Guide - Larafolio

Complete guide to testing the Larafolio portfolio management system.

---

## Table of Contents

1. [Test Overview](#test-overview)
2. [Running Tests](#running-tests)
3. [Test Structure](#test-structure)
4. [Feature Tests](#feature-tests)
5. [Unit Tests](#unit-tests)
6. [Writing New Tests](#writing-new-tests)
7. [Code Coverage](#code-coverage)
8. [Continuous Integration](#continuous-integration)

---

## Test Overview

The Larafolio project includes **45+ comprehensive tests** ensuring reliability and maintainability.

### Test Statistics

| Category | Count | Coverage |
|----------|-------|----------|
| Feature Tests | 35 | Controllers, Authorization, Validation |
| Unit Tests | 10 | Models, Relationships |
| **Total** | **45+** | **Core Functionality** |

### Test Coverage Areas

- ✅ CRUD operations (Create, Read, Update, Delete)
- ✅ Authorization policies
- ✅ File upload handling
- ✅ Validation rules
- ✅ Model relationships
- ✅ Cascading deletes
- ✅ Authentication
- ✅ Database integrity

---

## Running Tests

### Prerequisites

```bash
# Ensure all dependencies are installed
composer install

# Create testing database (if using MySQL)
php artisan migrate --env=testing
```

### Basic Test Commands

```bash
# Run all tests
php artisan test

# Run tests with verbose output
php artisan test --verbose

# Run specific test file
php artisan test tests/Feature/ProjectControllerTest.php

# Run specific test method
php artisan test --filter test_user_can_create_project

# Run tests matching pattern
php artisan test --filter ProjectController

# Run only feature tests
php artisan test tests/Feature

# Run only unit tests
php artisan test tests/Unit
```

### Test Options

```bash
# Generate coverage report
php artisan test --coverage

# Generate coverage in HTML format
php artisan test --coverage --coverage-html=coverage

# Generate coverage in text format
php artisan test --coverage --coverage-text

# Stop on first failure
php artisan test --stop-on-failure

# Run tests in parallel (if available)
php artisan test --parallel

# Run with specific environment
php artisan test --env=testing
```

---

## Test Structure

### Directory Layout

```
tests/
├── Feature/
│   ├── ProjectControllerTest.php      # 16 tests
│   └── SkillControllerTest.php        # 19 tests
├── Unit/
│   └── ModelRelationshipsTest.php     # 10 tests
├── Pest.php                           # Test configuration
└── TestCase.php                       # Base test class
```

### Test Database Setup

Tests run against an in-memory SQLite database by default (no external DB needed).

**Configuration** (`phpunit.xml`):
```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

---

## Feature Tests

Feature tests verify controller functionality, HTTP responses, and authorization.

### ProjectControllerTest (16 Tests)

#### Index Tests
```php
✓ test_user_can_view_projects_index
  - Verifies user can see list of projects
  - Checks project names appear in response
  - Validates correct view is rendered
```

#### Create Tests
```php
✓ test_user_can_view_create_project_form
  - Verifies authenticated user can access create form
  - Checks form displays available skills
  
✓ test_authenticated_user_can_create_project
  - Tests project creation with valid data
  - Verifies image upload works
  - Checks database record is created
  - Validates user_id is assigned
  
✓ test_unauthenticated_user_cannot_create_project
  - Ensures unauthenticated users redirected to login
  - Verifies no record created
```

#### Validation Tests
```php
✓ test_project_name_is_required
  - Validates name field is required
  - Checks error message is returned

✓ test_project_url_must_be_valid
  - Tests URL validation rules
  - Ensures invalid URLs are rejected
```

#### Show Tests
```php
✓ test_user_can_view_specific_project
  - Verifies project detail page loads
  - Checks project data is displayed
```

#### Edit Tests
```php
✓ test_user_can_view_edit_project_form
  - Tests edit form displays current data
  - Checks skills are available for selection

✓ test_user_can_update_own_project
  - Updates project with valid data
  - Verifies database changes
  - Tests image replacement
  
✓ test_user_cannot_update_another_user_project
  - Validates authorization policy
  - Ensures forbidden response for unauthorized users
```

#### Delete Tests
```php
✓ test_user_can_delete_own_project
  - Verifies project deletion
  - Checks database record removed
  
✓ test_user_cannot_delete_another_user_project
  - Validates authorization policy
  - Ensures forbidden response
  
✓ test_project_image_deleted_when_project_deleted
  - Verifies image cleanup on deletion
  - Checks storage doesn't contain orphaned files
```

### SkillControllerTest (19 Tests)

#### Index Tests
```php
✓ test_user_can_view_skills_index
  - Lists all skills with pagination
  - Checks skill names appear in response

✓ test_skills_are_paginated
  - Verifies pagination works
  - Ensures 10 skills per page (default)
```

#### Create Tests
```php
✓ test_user_can_view_create_skill_form
  - Tests form accessibility
  
✓ test_authenticated_user_can_create_skill
  - Creates skill with valid data
  - Verifies image upload
  - Checks database record
  
✓ test_unauthenticated_user_cannot_create_skill
  - Redirects to login for unauthenticated users
```

#### Validation Tests
```php
✓ test_skill_name_is_required
  - Validates name field requirement
  
✓ test_skill_image_is_required
  - Validates image field requirement
  
✓ test_skill_name_must_be_unique
  - Ensures skill names are unique
  - Tests duplicate name rejection
```

#### Show Tests
```php
✓ test_user_can_view_specific_skill
  - Displays skill details page
  - Checks related projects shown
```

#### Edit Tests
```php
✓ test_user_can_view_edit_skill_form
  - Tests edit form loading
  
✓ test_user_can_update_own_skill
  - Updates skill data
  - Verifies image replacement
  
✓ test_user_cannot_update_another_user_skill
  - Validates authorization
  - Checks forbidden response
```

#### Delete Tests
```php
✓ test_user_can_delete_own_skill
  - Verifies deletion
  - Checks database cleanup
  
✓ test_user_cannot_delete_another_user_skill
  - Validates authorization
  
✓ test_skill_image_deleted_when_skill_deleted
  - Ensures orphaned images are removed
```

---

## Unit Tests

Unit tests verify model functionality and relationships.

### ModelRelationshipsTest (10 Tests)

#### Relationship Tests
```php
✓ test_user_has_many_projects
  - Verifies one-to-many relationship
  - Checks user->projects() returns collection
  
✓ test_user_has_many_skills
  - Verifies one-to-many relationship
  - Checks user->skills() returns collection
  
✓ test_project_belongs_to_skill
  - Verifies many-to-one relationship
  - Checks project->skill() returns Skill instance
  
✓ test_project_belongs_to_user
  - Verifies many-to-one relationship
  - Checks project->user() returns User instance
  
✓ test_skill_has_many_projects
  - Verifies one-to-many relationship
  - Checks skill->projects() returns collection
  
✓ test_skill_belongs_to_user
  - Verifies many-to-one relationship
```

#### Cascading Delete Tests
```php
✓ test_user_deletion_cascades_to_projects
  - Verifies cascade delete works
  - Checks projects deleted when user deleted
  
✓ test_user_deletion_cascades_to_skills
  - Verifies cascade delete works
  - Checks skills deleted when user deleted
```

#### Attribute Tests
```php
✓ test_project_fillable_attributes
  - Verifies all fillable attributes work
  - Tests mass assignment
  
✓ test_skill_fillable_attributes
  - Verifies all fillable attributes work
```

---

## Writing New Tests

### Test Template

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class YourTest extends TestCase
{
    use RefreshDatabase;  // Refresh DB between tests

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /**
     * Test description
     */
    public function test_your_test_name(): void
    {
        // Arrange: Set up test data
        $data = [...];

        // Act: Perform action
        $response = $this->actingAs($this->user)
            ->post(route('route.name'), $data);

        // Assert: Verify results
        $response->assertStatus(302);
        $this->assertDatabaseHas('table', $data);
    }
}
```

### Common Testing Methods

```php
// Authentication
$this->actingAs($user)           // Login user for request
auth()->check()                   // Check if authenticated

// HTTP Methods
$this->get(route(...))            // GET request
$this->post(route(...), $data)    // POST request
$this->patch(route(...), $data)   // PATCH request
$this->delete(route(...))         // DELETE request

// Assertions
$response->assertStatus(200)      // Check HTTP status
$response->assertRedirect(...)    // Check redirect
$response->assertViewHas('key')   // Check view data
$response->assertSee('text')      // Check content
$response->assertSessionHasErrors(['field'])  // Validation errors

// Database Assertions
$this->assertDatabaseHas('table', $data)      // Record exists
$this->assertDatabaseMissing('table', $data)  // Record missing
$this->assertCount(3, Model::all())           // Count records

// File Assertions
Storage::disk('public')->assertExists($path)   // File exists
Storage::disk('public')->assertMissing($path)  // File missing

// Authorization
$response->assertForbidden()      // 403 Forbidden
$response->assertNotFound()       // 404 Not Found
```

### Test Traits

```php
use RefreshDatabase;              // Reset DB between tests
use WithFaker;                    // Access $this->faker
```

### Running Your New Test

```bash
# Run your new test
php artisan test --filter your_test_name

# Run all tests in your file
php artisan test tests/Feature/YourTest.php

# Run with output
php artisan test --verbose --filter your_test_name
```

---

## Code Coverage

### Generating Coverage Report

```bash
# Text format (terminal)
php artisan test --coverage --coverage-text

# HTML format (view in browser)
php artisan test --coverage --coverage-html=coverage

# Output example:
# +---------+-----------+
# | File    | %         |
# +---------+-----------+
# | Total   | 85.3%     |
# | Models  | 95.0%     |
# | Controllers | 88.5%  |
# +---------+-----------+
```

### Coverage Targets

We aim for:
- **Overall**: 80%+ coverage
- **Models**: 95%+ coverage
- **Controllers**: 85%+ coverage
- **Policies**: 90%+ coverage

### Viewing HTML Coverage

```bash
# Generate HTML coverage
php artisan test --coverage --coverage-html=coverage

# View in browser
open coverage/index.html        # macOS
xdg-open coverage/index.html    # Linux
start coverage/index.html       # Windows
```

---

## Continuous Integration

### GitHub Actions Example

Create `.github/workflows/tests.yml`:

```yaml
name: Tests

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main, develop ]

jobs:
  test:
    runs-on: ubuntu-latest

    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ALLOW_EMPTY_PASSWORD: yes
          MYSQL_DATABASE: larafolio_test
        options: >-
          --health-cmd="mysqladmin ping"
          --health-interval=10s
          --health-timeout=5s
          --health-retries=3
        ports:
          - 3306:3306

    steps:
      - uses: actions/checkout@v2

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'

      - name: Install Dependencies
        run: composer install --prefer-dist --no-progress

      - name: Create Environment
        run: cp .env.example .env

      - name: Generate Key
        run: php artisan key:generate

      - name: Run Migrations
        run: php artisan migrate

      - name: Run Tests
        run: php artisan test

      - name: Generate Coverage
        run: php artisan test --coverage --coverage-text
```

---

## Test Tips & Best Practices

### ✅ Do's

1. **One assertion concept per test** - Single responsibility
2. **Use descriptive test names** - `test_user_can_create_project_with_valid_data`
3. **Use factories** - `User::factory()->create()` for test data
4. **Clean up after tests** - Use `RefreshDatabase` trait
5. **Test authorization** - Verify policies work correctly
6. **Test validation** - Check all validation rules
7. **Test edge cases** - Missing fields, invalid data, etc.
8. **Use meaningful fixtures** - Make test data realistic

### ❌ Don'ts

1. **Don't test framework** - Don't test Laravel itself
2. **Don't create real files** - Use `Storage::fake()` for uploads
3. **Don't test external services** - Mock them
4. **Don't test private methods** - Only test public API
5. **Don't make tests interdependent** - Each test should be independent
6. **Don't ignore failures** - Fix failing tests immediately
7. **Don't skip validation tests** - These prevent bugs
8. **Don't use hardcoded values** - Use factories and faker

### Performance Tips

```php
// ✅ Good: Batch assertions
$response->assertStatus(200)
    ->assertViewHas('projects')
    ->assertSee('Laravel');

// ❌ Slow: Separate requests
$response1 = $this->get(...);
$response2 = $this->get(...);
$response3 = $this->get(...);

// ✅ Good: Use factories
$user = User::factory()->create();

// ❌ Slow: Create manually
$user = new User();
$user->name = 'Test';
$user->email = 'test@example.com';
$user->save();
```

---

## Troubleshooting

### Common Issues

**Tests fail with "Class not found"**
```bash
# Regenerate autoloader
composer dump-autoload

# Run tests again
php artisan test
```

**Database-related errors**
```bash
# Refresh migrations
php artisan migrate:refresh

# Clear cache
php artisan cache:clear
```

**Storage permission errors**
```bash
# Create storage link
php artisan storage:link

# Ensure writable
chmod -R 775 storage bootstrap/cache
```

**Tests hang or timeout**
```bash
# Run with timeout
php artisan test --timeout=300

# Or reduce timeout per test
timeout 30 php artisan test
```

---

## Resources

- [Laravel Testing Documentation](https://laravel.com/docs/12.x/testing)
- [Pest PHP Documentation](https://pestphp.com/docs)
- [PHPUnit Documentation](https://phpunit.de/documentation.html)

---

**Happy Testing! 🧪**
