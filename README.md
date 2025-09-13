# 🎨 CloneFest Gallery

A feature-rich Laravel-based image gallery application with AI image generation capabilities, user authentication, album management, and personal AI configuration support.

![Laravel](https://img.shields.io/badge/Laravel-12.28.1-FF2D20?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## ✨ Features

### 🖼️ Image Management
- **Smart Upload System** - Drag & drop or click to upload multiple images
- **Automatic Thumbnails** - Generated thumbnails for fast gallery browsing
- **EXIF Data Extraction** - View detailed metadata for uploaded images
- **Image Renaming** - Edit image titles and captions
- **Privacy Controls** - Manage image visibility settings

### 📁 Album Organization
- **Create & Manage Albums** - Organize images into custom collections
- **Drag & Drop Management** - Easy image-to-album assignment
- **Bulk Operations** - Add/remove multiple images from albums
- **Album Search** - Find specific albums and images quickly

### 🤖 AI Image Generation
- **Multiple AI Providers** - Support for Hugging Face, OpenAI DALL-E, and Replicate
- **Personal API Configuration** - Users can configure their own AI provider and API keys
- **Encrypted Storage** - API keys are securely encrypted in the database
- **Style Controls** - Choose from various art styles (photorealistic, anime, cyberpunk, etc.)
- **Size Options** - Generate images in different resolutions
- **Generation History** - Track and revisit your AI-generated images

### 👤 User Management
- **Laravel Breeze Authentication** - Secure registration and login
- **Profile Management** - Update personal information and passwords
- **AI Settings Configuration** - Personal AI provider and model selection
- **Account Security** - Secure account deletion with confirmation

### 🚀 Developer Features
- **Docker Support** - Containerized deployment
- **Modern Stack** - Laravel 12, Tailwind CSS, Alpine.js, Vite
- **Database Flexibility** - SQLite, MySQL, or PostgreSQL support
- **Production Ready** - Optimized for Render and other cloud platforms

---

## 🛠️ Technology Stack

### Backend
- **Laravel 12.28.1** - PHP framework
- **PHP 8.2.12** - Runtime environment
- **Intervention Image** - Image processing library
- **Laravel Breeze** - Authentication scaffolding
- **PostgreSQL/MySQL/SQLite** - Database options

### Frontend
- **Tailwind CSS** - Utility-first CSS framework
- **Alpine.js** - Lightweight JavaScript framework
- **Vite** - Build tool and asset bundling
- **Blade Templates** - Laravel's templating engine

### Infrastructure
- **Docker** - Containerization
- **Apache** - Web server
- **GD & EXIF Extensions** - Image processing

---

## 📋 Requirements

### System Requirements
- **PHP 8.2+** with extensions: GD, EXIF, PDO, BCMath, PCNTL
- **Composer** - PHP dependency manager
- **Node.js 20+** - For frontend asset compilation
- **npm** - Node package manager
- **Git** - Version control

### Database Options
- **SQLite** (default) - No additional setup required
- **PostgreSQL** - Recommended for production
- **MySQL** - Alternative production option

---

## 🚀 Installation & Setup

### Quick Start (Local Development)

```bash
# Clone the repository
git clone https://github.com/yourusername/clonefest-gallery.git
cd clonefest-gallery

# Install PHP dependencies
composer install

# Install Node.js dependencies (optional, for frontend builds)
npm install

# Copy environment configuration
cp .env.example .env

# Generate application key
php artisan key:generate

# Create SQLite database (default)
touch database/database.sqlite

# Run database migrations
php artisan migrate

# Create storage symlink
php artisan storage:link

# Start development server
php artisan serve
```

Open your browser to **http://localhost:8000** 🎉

### Production Deployment (Render)

1. **Environment Variables** (Set in Render dashboard):
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-app.onrender.com
ASSET_URL=https://your-app.onrender.com
DB_CONNECTION=pgsql
DB_HOST=your-postgres-host
DB_DATABASE=your-database
DB_USERNAME=your-username
DB_PASSWORD=your-password
```

2. **Docker Deployment** - The included Dockerfile handles:
   - PHP extensions (GD, EXIF, PostgreSQL)
   - Node.js and asset compilation
   - Apache configuration
   - File permissions
   - Database migrations

---

## 🎯 User Guide

### Getting Started
1. **Register Account** - Create your user account
2. **Upload Images** - Use the upload page to add your photos
3. **Create Albums** - Organize images into collections
4. **Configure AI** - Set up your AI provider for image generation

### Image Upload
- Drag & drop multiple files onto the upload area
- Supported formats: JPEG, PNG, WebP
- Automatic thumbnail generation
- EXIF data extraction for photos

### Album Management
- Create albums from the Albums page
- Add images to albums from the image detail view
- Bulk manage album contents
- Search and filter within albums

### AI Image Generation
1. **Configure Provider** (Profile → AI Settings):
   - Choose: Hugging Face, OpenAI, or Replicate
   - Select model (FLUX.1, Stable Diffusion, DALL-E, etc.)
   - Enter your API key (encrypted storage)

2. **Generate Images**:
   - Navigate to AI Generator
   - Enter detailed prompt
   - Select style and size
   - Generate and save to gallery

### Profile Settings
- **Personal Info** - Update name, email, password
- **AI Configuration** - Manage AI providers and API keys
- **Account Security** - Secure account deletion

---

## 👨‍💻 Developer Guide

### Project Structure
```
clonefest-gallery/
├── app/
│   ├── Http/Controllers/     # Request handlers
│   ├── Models/              # Eloquent models
│   ├── Services/            # Business logic
│   └── Policies/            # Authorization policies
├── database/migrations/     # Database schema
├── resources/views/         # Blade templates
├── routes/                  # Application routes
├── public/                  # Web root
│   ├── images/             # Direct image access
│   └── thumbnails/         # Direct thumbnail access
├── storage/                 # File storage
└── tests/                   # Test suites
```

### Key Components

#### Models
- **User** - Authentication and AI configuration
- **Image** - Image metadata and file handling
- **Album** - Image collections
- **AIGeneration** - AI generation tracking

#### Services
- **ImageService** - Handle image uploads and processing
- **AIImageService** - AI image generation with multiple providers

#### Controllers
- **GalleryController** - Image viewing and management
- **AlbumController** - Album operations
- **AIController** - AI image generation
- **ProfileController** - User settings and AI configuration

### Database Schema

#### Users Table
```sql
- id, name, email, password
- ai_provider (huggingface|openai|replicate)
- ai_model (provider-specific model)
- ai_api_key (encrypted)
```

#### Images Table
```sql
- uuid, filename, title, caption
- width, height, size_bytes, mime_type
- exif_data (JSON), user_id
```

#### Albums Table
```sql
- id, name, description, user_id
- Many-to-many relationship with images
```

### Development Commands

```bash
# Clear all caches
php artisan optimize:clear

# Run migrations
php artisan migrate

# Run tests
php artisan test

# Build frontend assets
npm run build

# Development asset watching
npm run dev

# Generate IDE helper files
php artisan ide-helper:generate
```

### Adding New AI Providers

1. **Update User Model**:
```php
// Add to getAIProviders() method
'newprovider' => 'New Provider Name'
```

2. **Add Provider Method**:
```php
// In AIImageService
private function generateWithNewProviderUser($user, $prompt, $options) {
    // Implementation
}
```

3. **Update Frontend**:
```javascript
// In profile AI settings form
const modelOptions = {
    newprovider: {
        'model-1': 'Model 1 Name',
        'model-2': 'Model 2 Name'
    }
};
```

### Testing

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

---

## 🔧 Configuration

### Environment Variables

#### Core Application
```env
APP_NAME="CloneFest Gallery"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
ASSET_URL=https://your-domain.com
```

#### Database
```env
# PostgreSQL (Production)
DB_CONNECTION=pgsql
DB_HOST=your-host
DB_PORT=5432
DB_DATABASE=your-database
DB_USERNAME=your-username
DB_PASSWORD=your-password

# SQLite (Development)
DB_CONNECTION=sqlite
DB_DATABASE=/path/to/database.sqlite
```

#### AI Providers (Global Fallback)
```env
# Hugging Face
HUGGINGFACE_API_KEY=your-key
HUGGINGFACE_MODEL=black-forest-labs/FLUX.1-dev

# OpenAI
OPENAI_API_KEY=your-key

# Replicate
REPLICATE_API_TOKEN=your-token
```

### File Storage

The application uses a dual storage strategy:
- **Storage Directory** - Laravel's standard storage (backup)
- **Public Directory** - Direct web access (primary for production)

This ensures images work reliably across different hosting environments.

---

## 🔒 Security

### Data Protection
- **Encrypted API Keys** - User API keys are encrypted using Laravel's encryption
- **CSRF Protection** - All forms include CSRF tokens
- **SQL Injection Prevention** - Eloquent ORM protects against SQL injection
- **XSS Protection** - Blade templating auto-escapes output

### Best Practices
- Never commit `.env` files with real credentials
- Use environment variables for all sensitive data
- Regularly update dependencies
- Monitor application logs

### File Upload Security
- File type validation
- Size limits enforced
- Secure filename generation
- EXIF data sanitization

---

## 🐛 Troubleshooting

### Common Issues

#### Images Not Displaying
```bash
# Check storage link
php artisan storage:link

# Verify file permissions
chmod -R 775 storage/ public/
```

#### AI Generation Fails
```bash
# Check logs
tail -f storage/logs/laravel.log

# Verify API keys in profile settings
# Ensure GD extension is installed
php -m | grep -i gd
```

#### Cache Issues
```bash
# Clear all caches
php artisan optimize:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

#### Database Connection
```bash
# Test database connection
php artisan tinker
> DB::connection()->getPdo();
```

### Performance Optimization

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Build production assets
npm run build
```

---

## 📝 API Documentation

### AI Provider Integration

#### Hugging Face
- **Endpoint**: `https://api-inference.huggingface.co/models/{model}`
- **Authentication**: Bearer token
- **Supported Models**: FLUX.1, Stable Diffusion variants

#### OpenAI DALL-E
- **Status**: Framework ready (implementation pending)
- **Models**: DALL-E 2, DALL-E 3

#### Replicate
- **Status**: Framework ready (implementation pending)
- **Models**: Various open-source models

---

## 🤝 Contributing

### Development Workflow
1. Fork the repository
2. Create a feature branch
3. Make changes with tests
4. Submit a pull request

### Code Standards
- Follow PSR-12 coding standards
- Write tests for new features
- Update documentation
- Use meaningful commit messages

### Testing Requirements
- Unit tests for services
- Feature tests for controllers
- Browser tests for critical flows

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 🙏 Acknowledgments

- **Laravel Team** - For the amazing framework
- **Intervention Image** - For image processing capabilities
- **Tailwind CSS** - For the utility-first CSS framework
- **AI Providers** - Hugging Face, OpenAI, Replicate for AI capabilities

---

## 📞 Support

For support, please:
1. Check the [troubleshooting section](#🐛-troubleshooting)
2. Search existing issues
3. Create a new issue with detailed information

---

**Made with ❤️ using Laravel**