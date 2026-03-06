# AIStack - AI Tools Directory

## Introduction

AIStack is a comprehensive web application that serves as a directory for artificial intelligence tools. The platform allows users to discover, explore, and filter AI tools by category, pricing type, and platform. Built with Symfony 7.1 and modern web technologies, AIStack provides an intuitive interface for finding the perfect AI solution for any need.

### Key Features

- Comprehensive directory of AI tools with detailed information
- Advanced filtering by category, pricing type (Free, Freemium, Paid, Free Trial), and platform
- User authentication and account management
- Top 10 AI tools showcase
- Category-based browsing
- Tutorials and guides section
- Responsive design with dark/light theme support
- Modern UI built with Bootstrap 5 and Tailwind CSS

## Architecture du projet

### Technology Stack

**Backend:**
- PHP 8.2+
- Symfony 7.1 Framework
- Doctrine ORM 3.3
- MySQL/PostgreSQL database

**Frontend:**
- Twig templating engine
- Bootstrap 5.3.3
- Tailwind CSS 3.4.0
- Bootstrap Icons
- JavaScript (ES6+)

**Development Tools:**
- Composer (PHP dependency management)
- NPM (Node.js package management)
- Symfony CLI
- PHPUnit (testing)

### Project Structure

```
AIStack/
├── assets/                 # Frontend assets
│   ├── styles/            # CSS files
│   ├── controllers/       # Stimulus controllers
│   └── vendor/            # Vendor assets
├── bin/                   # Executable scripts
│   ├── console            # Symfony console
│   └── phpunit            # PHPUnit test runner
├── config/                # Configuration files
│   ├── packages/          # Package configurations
│   └── routes/            # Route definitions
├── migrations/            # Database migrations
├── public/                # Public web directory
│   ├── assets/            # Compiled assets
│   ├── front/             # Frontend assets
│   └── index.php          # Application entry point
├── src/                   # Source code
│   ├── Command/           # Console commands
│   ├── Controller/        # Controllers
│   ├── Entity/            # Doctrine entities
│   ├── Form/              # Form types
│   ├── Repository/        # Doctrine repositories
│   └── Kernel.php         # Application kernel
├── templates/             # Twig templates
│   ├── base.html.twig     # Base template
│   ├── home/              # Home page templates
│   └── security/          # Authentication templates
├── tests/                 # Test files
├── translations/          # Translation files
└── var/                   # Variable data (cache, logs)
```

### Design Patterns

- **MVC (Model-View-Controller)**: Symfony follows the MVC pattern
- **Repository Pattern**: Data access abstraction through Doctrine repositories
- **Dependency Injection**: Symfony's service container manages dependencies
- **Entity-Attribute Mapping**: Doctrine ORM uses PHP 8 attributes for entity mapping

## Installation et configuration

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js 16+ and NPM
- MySQL 8.0+ or PostgreSQL 13+
- Symfony CLI (optional but recommended)

### Step 1: Clone the Repository

```bash
git clone <repository-url>
cd AIStack
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Node Dependencies

```bash
npm install
```

### Step 4: Configure Environment

Copy the `.env` file and configure your environment variables:

```bash
cp .env .env.local
```

Edit `.env.local` and set the following variables:

```env
APP_ENV=dev
APP_SECRET=your-secret-key-here

DATABASE_URL="mysql://user:password@127.0.0.1:3306/aistack?serverVersion=8.0.32&charset=utf8mb4"
# Or for PostgreSQL:
# DATABASE_URL="postgresql://user:password@127.0.0.1:5432/aistack?serverVersion=13&charset=utf8"
```

### Step 5: Create Database

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

### Step 6: Load Initial Data

```bash
php bin/console app:load-outils-ai
```

### Step 7: Build Frontend Assets

```bash
npm run build
# Or for development with watch mode:
npm run watch
```

### Step 8: Start Development Server

```bash
symfony server:start
# Or using PHP built-in server:
php -S localhost:8000 -t public
```

The application will be available at `http://localhost:8000`

### Configuration Files

- `.env` / `.env.local`: Environment variables
- `config/packages/`: Package-specific configurations
- `config/services.yaml`: Service definitions
- `config/routes.yaml`: Route definitions

## Entités et Base de données

### Database Schema

The application uses two main entities:

#### User Entity

Stores user account information:

- `id` (INT, Primary Key, Auto-increment)
- `email` (VARCHAR(180), Unique, Not Null)
- `password` (VARCHAR, Not Null) - Hashed password
- `roles` (JSON, Not Null) - User roles array
- `firstName` (VARCHAR(255), Nullable)
- `lastName` (VARCHAR(255), Nullable)
- `createdAt` (DATETIME_IMMUTABLE, Nullable)

#### OutilAI Entity

Stores AI tool information:

- `id` (INT, Primary Key, Auto-increment)
- `nom` (VARCHAR(255), Not Null) - Tool name
- `logo` (VARCHAR(500), Nullable) - Logo URL
- `description` (TEXT, Nullable) - Tool description
- `categorie` (VARCHAR(255), Not Null) - Tool category
- `type` (VARCHAR(50), Not Null) - Pricing type: Free, Freemium, Paid, Free Trial
- `lien` (VARCHAR(500), Not Null) - Tool URL
- `plateforme` (VARCHAR(255), Nullable) - Platform name

### Entity Relationships

Currently, the entities are independent. Future enhancements may include:
- User favorites/bookmarks
- User reviews and ratings
- Tool usage statistics

### Database Migrations

Migrations are managed through Doctrine Migrations:

```bash
# Create a new migration
php bin/console make:migration

# Execute migrations
php bin/console doctrine:migrations:migrate

# View migration status
php bin/console doctrine:migrations:status
```

## Routes et Contrôleurs

### Main Routes

#### HomeController

- `GET /home` - `app_home`: Home page with tool listing and filters
  - Query parameters: `type` (all, gratuite, freemium, payante, essai), `categorie`
  
- `GET /categories` - `app_categories`: Display all AI tool categories
  
- `GET /top10` - `app_top10`: Display top 10 AI tools
  
- `GET /tutoriels` - `app_tutoriels`: Display tutorials and guides

#### SecurityController

- `GET /connexion` - `app_login`: User login page
- `POST /connexion` - `app_login`: Process login form
- `GET /deconnexion` - `app_logout`: User logout
- `GET /inscription` - `app_register`: User registration page
- `POST /inscription` - `app_register`: Process registration form
- `GET /mot-de-passe-oublie` - `app_forget_password`: Password reset request page
- `POST /mot-de-passe-oublie` - `app_forget_password`: Process password reset request

### Controller Responsibilities

**HomeController:**
- Handles tool filtering and display logic
- Manages category organization
- Provides data for home, categories, top10, and tutorials pages

**SecurityController:**
- Manages user authentication
- Handles user registration
- Processes password reset requests
- Validates user input

### Route Configuration

Routes are defined using PHP 8 attributes in controller classes:

```php
#[Route('/home', name: 'app_home')]
public function index(Request $request, OutilAIRepository $outilAIRepository): Response
```

Route definitions can also be found in:
- `config/routes.yaml`: Framework routes
- `config/routes/`: Route configuration files

## Templates et Frontend

### Template Structure

Templates are organized in the `templates/` directory:

- `base.html.twig`: Base template with navigation, footer, and theme toggle
- `home/index.html.twig`: Main home page with tool grid
- `home/categories.html.twig`: Category listing page
- `home/top10.html.twig`: Top 10 tools showcase
- `home/tutoriels.html.twig`: Tutorials gallery
- `security/connexion.html.twig`: Login page
- `security/register.html.twig`: Registration page
- `security/forget_password.html.twig`: Password reset page

### Frontend Technologies

**CSS Framework:**
- Bootstrap 5.3.3 for responsive layout and components
- Tailwind CSS 3.4.0 for utility classes
- Custom CSS in `assets/styles/app.css`

**Icons:**
- Bootstrap Icons for UI icons

**JavaScript:**
- Vanilla JavaScript for theme toggle and interactions
- Stimulus controllers for enhanced interactivity

### Theme System

The application supports light and dark themes:
- Theme preference is stored in localStorage
- Toggle button in navigation bar
- CSS variables for theme colors
- Bootstrap's dark mode support

### Responsive Design

- Mobile-first approach
- Breakpoints: sm (576px), md (768px), lg (992px), xl (1200px)
- Flexible grid system using Bootstrap's grid
- Responsive navigation with collapsible menu

## Fonctionnalités

### Tool Discovery

**Filtering System:**
- Filter by pricing type: All, Free, Freemium, Paid, Free Trial
- Filter by category
- Combined filters support
- Real-time filter updates via URL parameters

**Tool Display:**
- Grid layout with tool cards
- Tool information: name, logo, description, category, type, platform
- Direct links to tool websites
- Responsive card design

### Category System

Organized into main categories:
- AI Productivity Tools
- AI Assistants
- AI Video Tools
- AI Text Generators
- AI Art Generators
- AI Automation
- AI Audio and Music
- AI Business Tools
- AI Data and Research
- AI Code Tools
- AI Entertainment
- Industry-Specific AI Tools
- AI Selections
- Extras

Each category contains multiple subcategories for precise filtering.

### Top 10 Showcase

- Displays top 10 AI tools
- Ranking based on popularity, performance, and user satisfaction
- Detailed tool information
- Category and type distribution statistics

### Tutorials Section

- Gallery of tutorial images
- Modal view for detailed tutorials
- Organized tutorial collection
- Easy navigation

## Gestion des utilisateurs

### User Registration

**Registration Process:**
1. User provides email, password, first name, and last name
2. Email validation
3. Password strength validation (minimum 6 characters)
4. Password confirmation matching
5. Account creation with hashed password
6. Automatic role assignment (ROLE_USER)

**Validation Rules:**
- Email must be valid format
- Password minimum 6 characters
- Passwords must match
- Email must be unique

### User Authentication

**Login Process:**
1. User enters email and password
2. Symfony Security component validates credentials
3. Session creation on success
4. Redirect to home page

**Security Features:**
- Password hashing using Symfony's password hasher
- CSRF protection on forms
- Remember me functionality
- Session management

### Password Reset

**Reset Process:**
1. User requests password reset with email
2. System validates email (security: doesn't reveal if email exists)
3. Reset token generation (to be implemented)
4. Email sent with reset link (to be implemented)
5. User resets password via link

### User Roles

Current role system:
- `ROLE_USER`: Default role for all registered users
- Future roles: `ROLE_ADMIN`, `ROLE_MODERATOR` (to be implemented)

## API et intégrations

### Current API Status

The application currently focuses on web interface. API endpoints are not yet implemented but can be added using Symfony's API Platform or custom API controllers.

### Future API Endpoints (Planned)

- `GET /api/tools`: List all tools with filtering
- `GET /api/tools/{id}`: Get specific tool details
- `GET /api/categories`: List all categories
- `GET /api/top10`: Get top 10 tools
- `POST /api/users/register`: User registration
- `POST /api/users/login`: User authentication
- `GET /api/users/profile`: Get user profile

### External Integrations

Currently, the application links to external AI tool websites. Future integrations may include:
- API connections to AI tool providers
- OAuth authentication
- Social media sharing
- Analytics integration

## Tests

### Test Structure

Tests are located in the `tests/` directory. The project uses PHPUnit for testing.

### Running Tests

```bash
# Run all tests
php bin/phpunit

# Run specific test suite
php bin/phpunit tests/Controller/

# Run with coverage
php bin/phpunit --coverage-html coverage/
```

### Test Configuration

Test configuration is in `phpunit.xml.dist`:
- Test environment uses separate database
- Test database suffix: `_test`
- Bootstrap file: `tests/bootstrap.php`

### Writing Tests

Example test structure:

```php
namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class HomeControllerTest extends WebTestCase
{
    public function testHomePage(): void
    {
        $client = static::createClient();
        $client->request('GET', '/home');
        
        $this->assertResponseIsSuccessful();
    }
}
```

### Test Coverage

Current test coverage areas to implement:
- Controller actions
- Entity validation
- Form submissions
- Authentication flows
- Security checks

## Sécurité

### Security Measures

**Authentication & Authorization:**
- Symfony Security Component
- Password hashing (bcrypt/argon2)
- CSRF token protection
- Session security

**Input Validation:**
- Form validation using Symfony Validator
- Email format validation
- Password strength requirements
- XSS protection via Twig auto-escaping

**Database Security:**
- Prepared statements via Doctrine ORM
- SQL injection prevention
- Parameter binding

**Configuration Security:**
- Environment variables for sensitive data
- `.env.local` excluded from version control
- Secret key for encryption

### Security Best Practices

1. **Never commit `.env.local`** - Contains sensitive credentials
2. **Use strong passwords** - Minimum 6 characters (consider increasing)
3. **Keep dependencies updated** - Regular `composer update` and `npm update`
4. **HTTPS in production** - Always use HTTPS for production deployments
5. **Regular security audits** - Check for vulnerabilities in dependencies

### Security Headers

Consider adding security headers in production:
- Content-Security-Policy
- X-Frame-Options
- X-Content-Type-Options
- Strict-Transport-Security

## Déploiement

### Production Requirements

- PHP 8.2+ with required extensions
- Web server (Apache/Nginx)
- MySQL 8.0+ or PostgreSQL 13+
- Composer
- Node.js and NPM

### Deployment Steps

**1. Server Setup**

```bash
# Install dependencies
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

**2. Environment Configuration**

```bash
# Set production environment
APP_ENV=prod
APP_DEBUG=false

# Generate secret key
php bin/console secrets:generate-keys
php bin/console secrets:set APP_SECRET
```

**3. Database Setup**

```bash
# Run migrations
php bin/console doctrine:migrations:migrate --no-interaction

# Load initial data
php bin/console app:load-outils-ai
```

**4. Cache Warmup**

```bash
php bin/console cache:warmup
```

**5. Permissions**

```bash
# Set proper permissions
chmod -R 755 var/
chmod -R 755 public/
```

### Web Server Configuration

**Apache (.htaccess)**

The `public/.htaccess` file handles URL rewriting. Ensure mod_rewrite is enabled.

**Nginx Configuration**

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/AIStack/public;

    location / {
        try_files $uri /index.php$is_args$args;
    }

    location ~ ^/index\.php(/|$) {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_split_path_info ^(.+\.php)(/.*)$;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT $realpath_root;
    }

    location ~ \.php$ {
        return 404;
    }
}
```

### Environment Variables for Production

```env
APP_ENV=prod
APP_DEBUG=false
APP_SECRET=your-production-secret-key

DATABASE_URL="mysql://user:password@localhost:3306/aistack_prod?serverVersion=8.0.32&charset=utf8mb4"

# Mailer configuration (if needed)
MAILER_DSN=smtp://user:pass@smtp.example.com:587
```

### Performance Optimization

**1. Enable OPcache**

```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.max_accelerated_files=20000
```

**2. Enable HTTP Caching**

Configure reverse proxy caching or use Symfony's HTTP cache.

**3. Asset Optimization**

```bash
npm run build  # Minifies CSS
```

**4. Database Optimization**

- Add indexes on frequently queried columns
- Regular database maintenance
- Query optimization

## Maintenance et évolutions

### Regular Maintenance Tasks

**Weekly:**
- Check application logs in `var/log/`
- Monitor database size and performance
- Review error logs

**Monthly:**
- Update dependencies: `composer update` and `npm update`
- Review and update AI tools database
- Check for security vulnerabilities
- Backup database

**Quarterly:**
- Review and optimize database queries
- Update documentation
- Performance testing
- Security audit

### Database Maintenance

```bash
# Backup database
mysqldump -u user -p aistack > backup.sql

# Optimize tables
php bin/console doctrine:query:sql "OPTIMIZE TABLE user, outil_ai"
```

### Logging

Logs are stored in `var/log/`:
- `dev.log`: Development environment logs
- `prod.log`: Production environment logs

Configure logging in `config/packages/monolog.yaml`.

### Future Enhancements

**Short-term:**
- Complete password reset functionality with email sending
- Add user favorites/bookmarks
- Implement search functionality
- Add tool ratings and reviews

**Medium-term:**
- Admin panel for tool management
- User profiles and preferences
- API endpoints for external integrations
- Advanced filtering and sorting

**Long-term:**
- Machine learning recommendations
- Social features (sharing, comments)
- Multi-language support
- Mobile application
- Analytics dashboard

### Contributing

When contributing to the project:

1. Follow PSR-12 coding standards
2. Write tests for new features
3. Update documentation
4. Use meaningful commit messages
5. Create pull requests for review

### Version Control

- Main branch: `main` or `master`
- Development branch: `develop`
- Feature branches: `feature/feature-name`
- Hotfix branches: `hotfix/issue-name`

### Dependency Updates

**Check for updates:**
```bash
composer outdated
npm outdated
```

**Update dependencies:**
```bash
composer update
npm update
```

**Security updates:**
```bash
composer audit
npm audit
npm audit fix
```

### Monitoring

Consider implementing:
- Application performance monitoring (APM)
- Error tracking (Sentry, Rollbar)
- Uptime monitoring
- Database query monitoring
- User analytics

---

## Support and Contact

For issues, questions, or contributions, please refer to the project repository or contact the development team.

## License

This project is proprietary software. All rights reserved.
