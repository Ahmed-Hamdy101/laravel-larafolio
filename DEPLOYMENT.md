# 🚀 Deployment Guide - Larafolio

Complete guide to deploying Larafolio to production environments.

---

## Table of Contents

1. [Pre-Deployment Checklist](#pre-deployment-checklist)
2. [Shared Hosting Deployment](#shared-hosting-deployment)
3. [VPS Deployment](#vps-deployment)
4. [Docker Deployment](#docker-deployment)
5. [Cloud Platforms](#cloud-platforms)
6. [Post-Deployment](#post-deployment)
7. [Monitoring & Maintenance](#monitoring--maintenance)
8. [Troubleshooting](#troubleshooting)

---

## Pre-Deployment Checklist

### Code Review

- [ ] All tests pass locally: `php artisan test`
- [ ] No debug code left: `APP_DEBUG=false`
- [ ] `.env` keys are generated: `php artisan key:generate`
- [ ] No sensitive data in version control
- [ ] Security audit completed
- [ ] All dependencies updated: `composer update`
- [ ] Performance profiled

### Security

- [ ] Set `APP_DEBUG=false` in production
- [ ] Generate strong `APP_KEY`
- [ ] SSL/TLS certificate obtained
- [ ] Security headers configured
- [ ] Password hashing algorithm set
- [ ] Database credentials secured
- [ ] File permissions verified
- [ ] Backup strategy documented
- [ ] Disaster recovery plan created

### Environment

- [ ] PHP 8.2+ available
- [ ] MySQL 8.0+ or compatible database
- [ ] Node.js 16+ installed (for builds)
- [ ] Composer latest version
- [ ] Required PHP extensions installed
- [ ] Adequate disk space available
- [ ] Adequate memory available (min 512MB)

---

## Shared Hosting Deployment

### Step 1: Prepare Local Environment

```bash
# Update dependencies
composer update --no-dev

# Build assets
npm install --omit=dev
npm run build

# Create `.env` file
cp .env.example .env

# Generate key
php artisan key:generate

# Clear caches
php artisan optimize:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Step 2: Upload to Server

```bash
# Using FTP/SFTP
# Upload all files except:
# - node_modules/
# - .git/
# - .env (create manually on server)
# - storage/ (create manually)
# - bootstrap/cache/ (create manually)
```

Or using Git:

```bash
# On server
git clone https://github.com/your-username/larafolio.git
cd larafolio
```

### Step 3: Configure on Server

```bash
# SSH into server
ssh user@host.com
cd public_html/larafolio

# Create environment file
cp .env.example .env

# Configure database in .env
nano .env
```

`.env` contents:
```env
APP_NAME="Larafolio"
APP_ENV=production
APP_DEBUG=false
APP_KEY=              # Leave empty, will generate
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=larafolio_prod
DB_USERNAME=larafolio_user
DB_PASSWORD=SecurePassword123!

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Step 4: Install Dependencies

```bash
# Install composer packages
composer install --no-dev --optimize-autoloader

# Install npm packages
npm install --omit=dev

# Build assets
npm run build
```

### Step 5: Setup Application

```bash
# Generate application key
php artisan key:generate

# Create storage link
php artisan storage:link

# Run migrations
php artisan migrate --force

# Seed database (optional)
php artisan db:seed --force

# Cache configuration
php artisan optimize
```

### Step 6: Configure Web Server

**For Apache (.htaccess already in `public/`):**

Ensure `mod_rewrite` is enabled:
```bash
a2enmod rewrite
systemctl restart apache2
```

Update `.htaccess`:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)/$ /$1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

**For Nginx:**

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name yourdomain.com www.yourdomain.com;

    # Redirect to HTTPS
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name yourdomain.com www.yourdomain.com;

    # SSL certificates
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;

    root /var/www/larafolio/public;
    index index.php;

    # Security headers
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Static files caching
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

### Step 7: Set File Permissions

```bash
# Set correct permissions
chmod -R 755 .
chmod -R 775 storage bootstrap/cache
chmod 644 .env
chmod 644 public/.htaccess

# Set ownership
chown -R www-data:www-data /var/www/larafolio
```

### Step 8: Verify Installation

```bash
# Check artisan works
php artisan --version

# Check database connection
php artisan db:show

# Run tests
php artisan test

# Check configuration
php artisan config:show
```

---

## VPS Deployment

### Step 1: Server Setup

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install dependencies
sudo apt install -y php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring \
    php8.2-xml php8.2-bcmath php8.2-gd php8.2-curl php8.2-zip \
    mysql-server nginx git curl composer nodejs npm

# Start services
sudo systemctl start php8.2-fpm
sudo systemctl start mysql
sudo systemctl start nginx

# Enable on boot
sudo systemctl enable php8.2-fpm php8.2-mysql nginx
```

### Step 2: Create Database

```bash
# Login to MySQL
sudo mysql -u root

# In MySQL:
CREATE DATABASE larafolio_prod;
CREATE USER 'larafolio_user'@'localhost' IDENTIFIED BY 'SecurePassword123!';
GRANT ALL PRIVILEGES ON larafolio_prod.* TO 'larafolio_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Step 3: Deploy Application

```bash
# Create app directory
sudo mkdir -p /var/www/larafolio
sudo chown -R www-data:www-data /var/www/larafolio

# Clone repository
cd /var/www/larafolio
git clone https://github.com/your-username/larafolio.git .

# Install dependencies
composer install --no-dev --optimize-autoloader
npm ci --omit=dev

# Build assets
npm run build
```

### Step 4: Configure Application

```bash
# Copy .env
cp .env.example .env

# Generate key
php artisan key:generate

# Edit .env with production values
nano .env
```

### Step 5: Setup Database

```bash
# Run migrations
php artisan migrate --force

# (Optional) Seed data
php artisan db:seed --force

# Create storage link
php artisan storage:link
```

### Step 6: Configure Nginx

Create `/etc/nginx/sites-available/larafolio`:

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name yourdomain.com www.yourdomain.com;

    ssl_certificate /etc/letsencrypt/live/yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/yourdomain.com/privkey.pem;

    root /var/www/larafolio/public;
    index index.php;

    # Security headers
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/larafolio /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Step 7: SSL Certificate (Let's Encrypt)

```bash
# Install certbot
sudo apt install -y certbot python3-certbot-nginx

# Get certificate
sudo certbot certonly --nginx -d yourdomain.com -d www.yourdomain.com

# Auto-renewal
sudo systemctl enable certbot.timer
sudo systemctl start certbot.timer
```

### Step 8: Setup Supervisor (Queue Workers)

```bash
# Install supervisor
sudo apt install -y supervisor

# Create config
sudo nano /etc/supervisor/conf.d/larafolio.conf
```

Content:
```ini
[program:larafolio-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/larafolio/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
numprocs=4
redirect_stderr=true
stdout_logfile=/var/log/larafolio-queue.log
user=www-data
```

Start supervisor:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start larafolio-queue:*
```

---

## Docker Deployment

### Dockerfile

```dockerfile
FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    nginx \
    mysql-client \
    git \
    curl \
    zip \
    unzip \
    libxml2-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    nodejs \
    npm

# PHP extensions
RUN docker-php-ext-install -j$(nproc) \
    pdo \
    pdo_mysql \
    mbstring \
    xml \
    gd \
    bcmath \
    curl \
    zip

# Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /app

COPY . /app

RUN composer install --no-dev --optimize-autoloader
RUN npm ci --omit=dev
RUN npm run build

RUN chmod -R 775 storage bootstrap/cache

EXPOSE 80

CMD ["php-fpm"]
```

### docker-compose.yml

```yaml
version: '3.8'

services:
  app:
    build: .
    container_name: larafolio-app
    working_dir: /app
    volumes:
      - ./:/app
      - ./docker/nginx.conf:/etc/nginx/conf.d/default.conf
    ports:
      - "80:80"
      - "443:443"
    depends_on:
      - db
    environment:
      - DB_CONNECTION=mysql
      - DB_HOST=db
      - DB_PORT=3306
      - DB_DATABASE=larafolio
      - DB_USERNAME=larafolio
      - DB_PASSWORD=secret

  db:
    image: mysql:8.0
    container_name: larafolio-db
    volumes:
      - dbdata:/var/lib/mysql
    environment:
      - MYSQL_DATABASE=larafolio
      - MYSQL_USER=larafolio
      - MYSQL_PASSWORD=secret
      - MYSQL_ROOT_PASSWORD=root
    ports:
      - "3306:3306"

volumes:
  dbdata:
    driver: local
```

Deploy:
```bash
docker-compose up -d
docker-compose exec app php artisan migrate --force
docker-compose exec app php artisan storage:link
```

---

## Cloud Platforms

### Heroku

```bash
# Install Heroku CLI
# https://devcenter.heroku.com/articles/heroku-cli

# Create app
heroku create larafolio-app

# Add buildpacks
heroku buildpacks:add heroku/php
heroku buildpacks:add heroku/nodejs

# Setup database
heroku addons:create cleardb:ignite

# Set environment
heroku config:set APP_DEBUG=false
heroku config:set APP_KEY=$(php artisan key:generate --show)

# Deploy
git push heroku main

# Migrate
heroku run php artisan migrate --force
```

### AWS (Elastic Beanstalk)

```bash
# Install EB CLI
pip install awsebcli

# Create app
eb init -p "PHP 8.2 running on 64bit Amazon Linux 2" larafolio

# Configure .ebignore (like .gitignore but for EB)
echo "node_modules/" >> .ebignore

# Create environment
eb create larafolio-env

# Set environment variables
eb setenv APP_KEY=$(php artisan key:generate --show)
eb setenv APP_DEBUG=false

# Deploy
eb deploy

# Connect to database
eb ssh
# Then run migrations
php artisan migrate --force
```

### DigitalOcean App Platform

```bash
# Create app.yaml
cat > app.yaml << 'EOF'
name: larafolio
services:
- name: web
  github:
    repo: your-username/larafolio
    branch: main
  build_command: npm install --omit=dev && npm run build && composer install --no-dev
  http_port: 80
  run_command: php artisan migrate --force && vendor/bin/serve
databases:
- name: db
  engine: MYSQL
  version: "8"
EOF

# Push to DigitalOcean
doctl apps create --spec app.yaml
```

---

## Post-Deployment

### Verification

```bash
# Test application
curl https://yourdomain.com

# Check logs
tail -f /var/log/nginx/error.log
tail -f /var/log/php-fpm.log
tail -f storage/logs/laravel.log

# Test database
php artisan db:show

# Test email configuration
php artisan tinker
>>> Mail::raw('Test', fn($m) => $m->to('test@example.com'));
```

### Optimization

```bash
# Cache configuration
php artisan optimize

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --no-dev --optimize-autoloader

# Clear all caches
php artisan optimize:clear
```

### SSL Configuration

```bash
# Redirect HTTP to HTTPS
// In AppServiceProvider or middleware
if (app()->environment('production')) {
    URL::forceScheme('https');
}
```

### Monitoring Setup

```bash
# Application logs
tail -f storage/logs/laravel.log

# System monitoring
htop
df -h
free -h

# Database monitoring
mysql -u root -p -e "SHOW PROCESSLIST;"
```

---

## Monitoring & Maintenance

### Daily Tasks

```bash
# Check error logs
grep "ERROR\|Exception" storage/logs/laravel.log

# Monitor disk space
df -h

# Check failed jobs
php artisan queue:failed
```

### Weekly Tasks

```bash
# Backup database
mysqldump larafolio_prod > larafolio_backup_$(date +%Y%m%d).sql

# Update packages
composer update
npm update

# Check security advisories
composer audit
npm audit
```

### Monthly Tasks

```bash
# Full backup
tar -czf larafolio_full_$(date +%Y%m%d).tar.gz /var/www/larafolio

# Review access logs
tail -n 1000 /var/log/nginx/access.log | less

# Security audit
php artisan security:audit

# Test disaster recovery
# Restore from backup to test environment
```

### Automated Backups

```bash
# Create backup script
cat > /home/user/backup-larafolio.sh << 'EOF'
#!/bin/bash
BACKUP_DIR="/backups/larafolio"
DATE=$(date +%Y%m%d_%H%M%S)

mkdir -p $BACKUP_DIR

# Database backup
mysqldump -u larafolio_user -p"$DB_PASS" larafolio_prod | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Files backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/larafolio/storage

# Keep only 30 days
find $BACKUP_DIR -mtime +30 -delete
EOF

chmod +x /home/user/backup-larafolio.sh

# Add cron job
crontab -e
# Add: 0 2 * * * /home/user/backup-larafolio.sh
```

---

## Troubleshooting

### Common Issues

**"Permission denied" errors**
```bash
sudo chown -R www-data:www-data /var/www/larafolio
sudo chmod -R 775 storage bootstrap/cache
```

**"500 Internal Server Error"**
```bash
# Check PHP logs
tail -f /var/log/php-fpm.log

# Check storage permissions
ls -la storage/logs/

# Check file permissions
ls -la /var/www/larafolio/
```

**Database connection error**
```bash
# Test connection
php artisan db:show

# Check credentials in .env
cat .env | grep DB_

# Test MySQL directly
mysql -h DB_HOST -u DB_USERNAME -p
```

**Assets not loading**
```bash
# Rebuild assets
npm run build

# Check storage link
ls -la public/storage

# Verify permissions
chmod -R 775 storage/app/public
```

**Email not sending**
```bash
# Test mail configuration
php artisan tinker
>>> Mail::raw('Test', fn($m) => $m->to('test@example.com'));

# Check MAIL_* environment variables
grep MAIL_ .env
```

---

## Support

For deployment issues:
- Check [Laravel Deployment Docs](https://laravel.com/docs/12.x/deployment)
- Check application logs: `storage/logs/laravel.log`
- Review web server error logs

---

**Happy Deploying! 🚀**
