# TaskMaster — A Collaborative Task Management Platform

## Screenshots

![Home screen](screenshots/home.png)

![Mobile view](screenshots/mobile.png)


A full-stack web application for team task management and collaboration.

- **Backend:** Laravel (PHP 8.1+) + MySQL — REST API, JWT auth, projects, Kanban tasks, notifications, file uploads.
- **Frontend:** React + Tailwind CSS — dashboard with charts, real-time stats, activity feed.

## Features

- User authentication & role management
- Project management and Kanban task boards
- Real-time notifications, file uploads
- Dashboard & analytics (charts), search & filters
- Responsive, modern UI (glassmorphism, animations)

## Project structure

```
├── taskmaster-backend/   # Laravel API (see its README for API details)
├── taskmaster-frontend/  # React app (Tailwind CSS)
├── SETUP_GUIDE.md        # Full step-by-step setup instructions
└── composer-setup.php    # Composer installer helper
```

## Quick start

See **[SETUP_GUIDE.md](./SETUP_GUIDE.md)** for the complete setup (PHP, Composer, Node.js, MySQL).

```bash
# Backend (http://localhost:8000)
cd taskmaster-backend && composer install
cp env.example .env && php artisan key:generate
php artisan migrate && php artisan serve

# Frontend (http://localhost:3000)
cd taskmaster-frontend && npm install
npm start   # with REACT_APP_API_URL=http://localhost:8000/api in .env
```

---
Author: Nour el Houda Bouajila (https://github.com/Nourhb)
