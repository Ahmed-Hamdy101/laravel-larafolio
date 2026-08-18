# 🔒 Security Documentation - Larafolio

Comprehensive security documentation for the Larafolio portfolio management system.

---

## Table of Contents

1. [Security Overview](#security-overview)
2. [Authentication](#authentication)
3. [Authorization & Policies](#authorization--policies)
4. [Input Validation](#input-validation)
5. [CSRF Protection](#csrf-protection)
6. [File Upload Security](#file-upload-security)
7. [Database Security](#database-security)
8. [Storage Security](#storage-security)
9. [Session Security](#session-security)
10. [Deployment Security](#deployment-security)
11. [Security Checklist](#security-checklist)

---

## Security Overview

Larafolio implements multiple layers of security to protect user data and prevent common web vulnerabilities:

- ✅ OWASP Top 10 compliance
- ✅ Encryption at rest and in transit
- ✅ Input validation and sanitization
- ✅ Output encoding
- ✅ Secure session management
- ✅ Authorization policies
- ✅ File upload validation
- ✅ SQL injection prevention
- ✅ XSS protection
- ✅ CSRF token validation

---

## Authentication

### Overview

Larafolio uses **Laravel Breeze** for secure authentication:

```php
// Laravel Breeze provides:
- Secure login/register forms
- Password hashing with Bcrypt
- Email verification (optional)
- "Remember me" functionality
- Secure password reset flow
```

### Password Security

```php
// Passwords are hashed with Bcrypt
Hash::make($password);

// To verify:
Hash::check($password, $hash);

// In migrations:
$table->string('password');  // Auto-hashed in User model
```

### Session Configuration

`.env` file:
```env
SESSION_DRIVER=cookie        # Session driver (cookie or database)
SESSION_LIFETIME=120         # Session timeout in minutes
SESSION_ENCRYPT=true         # Encrypt session cookies
REMEMBER_ME_LIFETIME=576000  # Remember me duration in minutes
```

### Login Attempt Throttling

Protect against brute force attacks:

```php
// Configured in AppServiceProvider or middleware
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware(['web', 'throttle:5,1'])  // 5 attempts per minute
```

### Email Verification

Optional email verification for new accounts:

```php
// In User model
implements MustVerifyEmail

// Middleware for protected routes
middleware(['auth', 'verified'])

// Route to resend verification
Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
    ->middleware(['auth', 'throttle:6,1'])
```

---

## Authorization & Policies

### Policy Architecture

Larafolio uses Laravel Policies for fine-grained authorization:

```php
// Example: ProjectPolicy
public function update(User $user, Project $project): bool
{
    // Only the owner can update their project
    return $user->id === $project->user_id;
}
```

### Policy Enforcement

In controllers:

```php
public function update(UpdateProjectRequest $request, Project $project)
{
    // This will throw ForbiddenHttpException if policy denies access
    $this->authorize('update', $project);
    
    // Only authorized users reach here
    $project->update($request->validated());
}
```

### Policies Implemented

1. **ProjectPolicy**
   - `viewAny()` - Public access
   - `view()` - Public access
   - `create()` - Authenticated only
   - `update()` - Owner only
   - `delete()` - Owner only
   - `restore()` - Owner only
   - `forceDelete()` - Owner only

2. **SkillPolicy**
   - Same as ProjectPolicy

### Best Practices

```php
// ✅ Good: Always check authorization
$this->authorize('update', $project);

// ✅ Good: Use gate/policy in queries
$projects = auth()->user()->projects;

// ❌ Bad: No authorization check
$project->update($data);

// ❌ Bad: Weak authorization
if (auth()->check()) {  // Just checks authentication
    $project->update($data);
}
```

---

## Input Validation

### Form Request Validation

All input goes through dedicated FormRequest classes:

```php
// Example: StoreProjectRequest
class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();  // Must be authenticated
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'project_url' => 'required|url|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'skill_id' => 'required|exists:skills,id',
        ];
    }
}
```

### Validation Rules Used

| Field | Rules | Purpose |
|-------|-------|---------|
| name | required, string, max:255 | Prevent empty, XSS, DB overflow |
| project_url | required, url, max:255 | Valid URL format, prevent injection |
| image | required, image, mimes, max:2048 | File type, size validation |
| skill_id | required, exists:skills,id | Foreign key validation |

### Custom Error Messages

```php
public function messages(): array
{
    return [
        'project_url.url' => 'Project URL must be a valid URL',
        'image.mimes' => 'Image must be: jpeg, png, jpg, gif, or svg',
        'image.max' => 'Image must not exceed 2 MB',
    ];
}
```

### Output Encoding

In Blade templates, escape all user input:

```blade
{{-- ✅ Good: Auto-escaped --}}
{{ $project->name }}

{{-- ❌ Bad: Unescaped HTML --}}
{!! $project->name !!}

{{-- ✅ Good: Escape HTML entities --}}
{{ htmlspecialchars($project->name, ENT_QUOTES, 'UTF-8') }}
```

---

## CSRF Protection

### Token Validation

All state-changing requests require CSRF tokens:

```blade
{{-- In every form --}}
<form method="POST" action="/projects">
    @csrf  {{-- Adds hidden CSRF token field --}}
    ...
</form>
```

### Middleware

`VerifyCsrfToken` middleware in HTTP kernel:

```php
// Apply to all POST/PUT/PATCH/DELETE requests
protected $middleware = [
    ...
    \App\Http\Middleware\VerifyCsrfToken::class,
];

// Exclude from CSRF (if needed):
protected $except = [
    'webhook/*',
];
```

### AJAX Requests

For AJAX, include token in headers:

```javascript
// jQuery
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Axios (pre-configured in Laravel)
const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
```

---

## File Upload Security

### Validation Rules

```php
'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'

// Validates:
// - required: File must be present
// - image: File is valid image
// - mimes: Only allowed formats
// - max:2048: Maximum 2 MB
```

### Storage Location

Files stored outside public web root (secure):

```
/storage/app/public/projects/    ← Protected storage
/public/storage/                 ← Symlink for public access
```

### File Upload Process

```php
public function store(StoreProjectRequest $request)
{
    $validated = $request->validated();
    
    // 1. Validation already done by FormRequest
    
    // 2. Store file securely
    if($request->hasFile('image')) {
        $path = $request->file('image')->store('projects', 'public');
        $validated['image'] = $path;
    }
    
    // 3. Save to database
    Project::create($validated);
}
```

### File Cleanup

Orphaned files are automatically cleaned up:

```php
public function destroy(Project $project)
{
    // Delete physical file
    if ($project->image && Storage::exists($project->image)) {
        Storage::delete($project->image);
    }
    
    // Delete database record
    $project->delete();
}
```

### Best Practices

```php
// ✅ Do's
- Validate file MIME type
- Check file size before storing
- Store outside public folder
- Use randomized filenames
- Clean up orphaned files
- Log file operations

// ❌ Don'ts
- Don't trust client MIME types alone
- Don't store in public folder
- Don't use original filenames
- Don't allow unrestricted file types
- Don't leave orphaned files
```

---

## Database Security

### SQL Injection Prevention

Laraquest (Eloquent ORM) uses parameterized queries:

```php
// ✅ Safe: Uses parameter binding
$projects = Project::where('name', $userInput)->get();

// ✅ Safe: Uses placeholders
DB::select('SELECT * FROM projects WHERE name = ?', [$userInput]);

// ❌ Dangerous: String concatenation
DB::select("SELECT * FROM projects WHERE name = '$userInput'");
```

### Password Hashing

```php
// Passwords automatically hashed in User model
protected function casts(): array
{
    return [
        'password' => 'hashed',  // Auto-hash on assignment
    ];
}

// Verify passwords
Hash::check($plainPassword, $user->password);
```

### Foreign Key Constraints

```php
// Enforced in migrations
Schema::create('projects', function (Blueprint $table) {
    $table->foreignId('user_id')
        ->constrained('users')
        ->cascadeOnDelete();  // Integrity enforcement
});
```

### Data Encryption

```php
// Enable in .env
APP_ENCRYPTION=AES-256-GCM

// Encrypt sensitive data in model
protected $casts = [
    'secret_field' => 'encrypted',
];
```

---

## Storage Security

### Directory Permissions

```bash
# Storage directories must be writable by web server
chmod -R 775 storage bootstrap/cache

# Recommended ownership
chown -R www-data:www-data storage bootstrap/cache

# Restrictive permissions (if possible)
chmod -R 750 storage bootstrap/cache
```

### Symbolic Links

```bash
# Create public access link
php artisan storage:link

# Creates:
public/storage → storage/app/public

# This allows:
- Private files in storage/app/public
- Public access via public/storage URL
- Protection from direct filesystem access
```

### File Serving

```php
// Download file with access control
return Storage::download($path);

// Stream file
return Storage::download($path, $name);
```

---

## Session Security

### Configuration

`.env`:
```env
SESSION_DRIVER=cookie           # or 'database'
SESSION_LIFETIME=120            # 2 hours
SESSION_ENCRYPT=true            # Encrypt cookies
SESSION_SECURE_COOKIES=true     # HTTPS only (production)
SESSION_HTTP_ONLY=true          # JavaScript can't access
SESSION_SAME_SITE=lax           # CSRF protection
```

### Database Sessions

For additional security, store sessions in database:

```bash
# Create sessions table
php artisan session:table
php artisan migrate
```

```env
SESSION_DRIVER=database
```

### Cookie Security

```php
// In config/session.php
'secure' => env('SESSION_SECURE_COOKIES', true),
'http_only' => true,
'same_site' => 'lax',
```

---

## Deployment Security

### Environment Variables

**Never commit sensitive data:**

```bash
# ❌ Bad - Never do this
git add .env
git commit -m "Add config"

# ✅ Good - Only commit example
git add .env.example

# Production - Set environment variables
SSH_KEY=xxx php artisan config:cache
```

### SSL/TLS Certificate

```env
# In production .env
APP_URL=https://yoursite.com
SESSION_SECURE_COOKIES=true
```

### HTTP Headers

Add to Nginx/Apache config:

```nginx
# Strict-Transport-Security
add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

# X-Content-Type-Options
add_header X-Content-Type-Options "nosniff" always;

# X-Frame-Options
add_header X-Frame-Options "SAMEORIGIN" always;

# X-XSS-Protection
add_header X-XSS-Protection "1; mode=block" always;

# Referrer-Policy
add_header Referrer-Policy "strict-origin-when-cross-origin" always;

# Content-Security-Policy
add_header Content-Security-Policy "default-src 'self'" always;
```

### PHP Security

```php
// In php.ini or .htaccess
disable_functions = exec,passthru,shell_exec,system
expose_php = Off
display_errors = Off
log_errors = On
```

### Database Security

```bash
# Use strong passwords
DB_PASSWORD=SuperSecurePassword123!

# Use minimal permissions
GRANT SELECT,INSERT,UPDATE,DELETE ON larafolio.* TO 'larafolio'@'localhost';

# Don't use root account
DB_USERNAME=larafolio  # Not 'root'
```

### File Permissions

```bash
# Web server should not write to code
chmod 755 /var/www/html

# Only storage writable
chmod 775 /var/www/html/storage
chmod 775 /var/www/html/bootstrap/cache

# Remove execute from files
chmod 644 /var/www/html/*.php
chmod 644 /var/www/html/routes/*.php
```

### Backup Security

```bash
# Backups must be encrypted and stored securely
# Never store backups in public folder
# Rotate backups regularly
# Test restore procedures

# Example backup (encrypted)
mysqldump larafolio | gzip | gpg --encrypt > backup.sql.gz.gpg
```

---

## Security Checklist

### Development

- [ ] Use HTTPS in development
- [ ] Enable debug logging
- [ ] Validate all input
- [ ] Escape all output
- [ ] Use CSRF tokens
- [ ] Implement policies
- [ ] Write security tests
- [ ] Use parameterized queries
- [ ] Hash passwords
- [ ] Validate file uploads

### Before Deployment

- [ ] Set `APP_DEBUG=false`
- [ ] Generate secure `APP_KEY`
- [ ] Configure proper `.env` values
- [ ] Test all authorization rules
- [ ] Review file permissions
- [ ] Setup SSL/TLS certificate
- [ ] Configure security headers
- [ ] Enable HTTPS redirect
- [ ] Test backup/restore
- [ ] Review sensitive data handling
- [ ] Run security audit
- [ ] Setup monitoring/logging
- [ ] Document security procedures

### Post-Deployment

- [ ] Monitor error logs
- [ ] Monitor access logs
- [ ] Check for suspicious activity
- [ ] Keep Laravel updated
- [ ] Keep dependencies updated
- [ ] Test backups regularly
- [ ] Review security metrics
- [ ] Audit user access
- [ ] Update security documentation
- [ ] Conduct security training

### Regular Maintenance

- [ ] Run `composer update` monthly
- [ ] Check for security vulnerabilities: `composer audit`
- [ ] Review access logs weekly
- [ ] Test backup restoration
- [ ] Update PHP version yearly
- [ ] Review authorization rules
- [ ] Test disaster recovery plan
- [ ] Update security documentation
- [ ] Conduct security reviews quarterly

---

## Vulnerability Response

### Report Security Vulnerability

**Do not open public GitHub issues for security vulnerabilities.**

1. Email security details to: security@example.com
2. Include:
   - Vulnerability description
   - Steps to reproduce
   - Potential impact
   - Suggested fix (if available)

3. Do not:
   - Share vulnerability publicly
   - Exploit vulnerability in production
   - Access other users' data
   - Disrupt service

### Response Time

- Critical: 24 hours
- High: 3 days
- Medium: 7 days
- Low: 14 days

### Disclosure

After fix is released, vulnerability will be disclosed in security advisory with credit to researcher.

---

## Security Resources

- [OWASP Top 10](https://owasp.org/Top10/)
- [Laravel Security](https://laravel.com/docs/12.x/security)
- [CWE Top 25](https://cwe.mitre.org/top25/)
- [PHP Security](https://www.php.net/manual/en/security.php)
- [NIST Cybersecurity Framework](https://www.nist.gov/cyberframework)

---

## Support

For security questions or concerns:
- Email: security@example.com
- Security Advisory: [GitHub Security Advisories](https://github.com/your-username/larafolio/security/advisories)

---

**Security is everyone's responsibility. Stay vigilant! 🔒**
