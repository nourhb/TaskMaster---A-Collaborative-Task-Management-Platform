# TaskMaster - Collaborative Task Management Platform

A full-stack web application built with Laravel (backend) and React (frontend) for team task management and collaboration.

## Features

- User Authentication & Role Management
- Project Management
- Task Management with Kanban Board
- Real-time Notifications
- File Uploads
- Dashboard & Analytics
- Search & Filters
- Responsive Design

## Prerequisites

Before setting up this project, you need to install:

1. **PHP 8.1+**
   - Download from: https://windows.php.net/download/
   - Add PHP to your system PATH

2. **Composer**
   - Download from: https://getcomposer.org/download/
   - Install globally

3. **Node.js 18+**
   - Download from: https://nodejs.org/

4. **MySQL/PostgreSQL**
   - For database storage

## Installation

### Backend (Laravel)

1. Install PHP dependencies:
   ```bash
   composer install
   ```

2. Copy environment file:
   ```bash
   cp .env.example .env
   ```

3. Generate application key:
   ```bash
   php artisan key:generate
   ```

4. Configure database in `.env` file

5. Run migrations:
   ```bash
   php artisan migrate
   ```

6. Seed database:
   ```bash
   php artisan db:seed
   ```

7. Start the server:
   ```bash
   php artisan serve
   ```

### Frontend (React)

1. Navigate to frontend directory:
   ```bash
   cd taskmaster-frontend
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Start development server:
   ```bash
   npm run dev
   ```

## API Documentation

The Laravel backend provides RESTful APIs for:

- Authentication (`/api/auth/*`)
- Projects (`/api/projects`)
- Tasks (`/api/tasks`)
- Users (`/api/users`)
- Comments (`/api/comments`)

## Real-time Features

Uses Laravel WebSockets for real-time notifications and updates.

## License

MIT License 