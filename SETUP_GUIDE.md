# TaskMaster Setup Guide

## Prerequisites Installation

### 1. Install PHP 8.1+

#### Option A: Using XAMPP (Recommended for Windows)
1. Download XAMPP from: https://www.apachefriends.org/download.html
2. Install XAMPP (includes PHP, MySQL, Apache)
3. Add PHP to your system PATH:
   - Open System Properties > Environment Variables
   - Add `C:\xampp\php` to the PATH variable

#### Option B: Manual PHP Installation
1. Download PHP from: https://windows.php.net/download/
2. Extract to `C:\php`
3. Copy `php.ini-development` to `php.ini`
4. Add `C:\php` to your system PATH

### 2. Install Composer

#### Option A: Using Composer-Setup.exe (Recommended)
1. Download from: https://getcomposer.org/Composer-Setup.exe
2. Run the installer
3. Follow the installation wizard

#### Option B: Manual Installation
```powershell
# Download the installer
Invoke-WebRequest -Uri "https://getcomposer.org/installer" -OutFile "composer-setup.php"

# Install Composer globally
php composer-setup.php --install-dir=C:\composer --filename=composer

# Add to PATH: C:\composer
```

### 3. Install Node.js
1. Download from: https://nodejs.org/
2. Install Node.js (includes npm)
3. Verify installation: `node --version` and `npm --version`

### 4. Install MySQL
1. Download MySQL Community Server from: https://dev.mysql.com/downloads/mysql/
2. Or use XAMPP's MySQL (if using XAMPP)

## Backend Setup (Laravel)

### 1. Navigate to backend directory
```bash
cd taskmaster-backend
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Environment setup
```bash
# Copy environment file
copy env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskmaster
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Create database
```sql
CREATE DATABASE taskmaster;
```

### 6. Run migrations
```bash
php artisan migrate
```

### 7. Seed database (optional)
```bash
php artisan db:seed
```

### 8. Start Laravel server
```bash
php artisan serve
```

The backend will be available at: http://localhost:8000

## Frontend Setup (React)

### 1. Navigate to frontend directory
```bash
cd taskmaster-frontend
```

### 2. Install dependencies
```bash
npm install
```

### 3. Create environment file
Create `.env` file:
```env
REACT_APP_API_URL=http://localhost:8000/api
```

### 4. Start development server
```bash
npm start
```

The frontend will be available at: http://localhost:3000

## Features Overview

### 🎨 Beautiful UI Design
- Modern gradient backgrounds
- Smooth animations and transitions
- Responsive design for all devices
- Glassmorphism effects
- Interactive hover states

### 📊 Dashboard
- Real-time statistics
- Interactive charts (Bar charts, Pie charts)
- Quick action cards
- Recent activity feed
- Progress tracking

### 🔐 Authentication
- Beautiful login/register forms
- Social login options
- Protected routes
- JWT token management
- User profile management

### 📋 Project Management
- Create and manage projects
- Team member management
- Project statistics
- File attachments
- Real-time updates

### ✅ Task Management
- Kanban board with drag-and-drop
- Task assignment
- Priority levels
- Due date tracking
- Comments and discussions

### 👥 Team Collaboration
- User roles and permissions
- Real-time notifications
- Team member profiles
- Activity tracking

## Troubleshooting

### Composer Issues
If you get "composer not recognized":
1. Restart your terminal/command prompt
2. Check if Composer is in your PATH
3. Try running: `composer --version`

### PHP Issues
If you get "php not recognized":
1. Restart your terminal/command prompt
2. Check if PHP is in your PATH
3. Try running: `php --version`

### Database Issues
1. Make sure MySQL is running
2. Check database credentials in `.env`
3. Verify database exists: `taskmaster`

### Port Issues
- Laravel default: 8000
- React default: 3000
- If ports are busy, change them in the respective configuration

## Development Commands

### Backend (Laravel)
```bash
# Start server
php artisan serve

# Run migrations
php artisan migrate

# Clear cache
php artisan cache:clear

# Generate API documentation
php artisan route:list --path=api
```

### Frontend (React)
```bash
# Start development server
npm start

# Build for production
npm run build

# Run tests
npm test
```

## API Endpoints

### Authentication
- `POST /api/auth/register` - Register user
- `POST /api/auth/login` - Login user
- `POST /api/auth/logout` - Logout user
- `GET /api/auth/me` - Get current user

### Projects
- `GET /api/projects` - List projects
- `POST /api/projects` - Create project
- `GET /api/projects/{id}` - Get project
- `PUT /api/projects/{id}` - Update project
- `DELETE /api/projects/{id}` - Delete project

### Tasks
- `GET /api/tasks` - List tasks
- `POST /api/tasks` - Create task
- `GET /api/tasks/{id}` - Get task
- `PUT /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Delete task
- `GET /api/tasks/kanban` - Get Kanban data

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is licensed under the MIT License. 