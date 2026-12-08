# Jonash Valencia — Personal Portfolio

A personal portfolio website showcasing my background, technical skills, selected projects, education, and professional experience.

The website is designed as a creative digital experience with responsive layouts, interactive elements, and a light/dark theme.

## Built With

| Technology | Purpose |
|---|---|
| PHP 8.5 | Backend language |
| Laravel 13 | Web application framework |
| Blade | Templating engine |
| Tailwind CSS 4 | Styling |
| JavaScript | Interactive functionality |
| Vite | Frontend build tool |
| PostgreSQL | Database |
| Git & GitHub | Version control |

## Features

- Responsive single-page portfolio
- Creative editorial-inspired design
- Light and dark themes
- Interactive navigation
- Scroll progress indicator
- Animated section reveals
- Project showcase
- Skills and technologies section
- Education and professional background
- Contact information and external links

## Portfolio Sections

1. Introduction
2. About Me
3. Skills & Technologies
4. Selected Projects
5. Professional Background
6. Education
7. Certificates & Achievements
8. Contact

## Getting Started

### Prerequisites

- PHP 8.5 or compatible version
- Composer
- Node.js and npm
- PostgreSQL

### Installation

Clone the repository:

```bash
git clone https://github.com/jonash18/Portfolio-V.2.git
cd Portfolio-V.2
```

Install dependencies:

```bash
composer install
npm install
```

Create your environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure your database connection in `.env`, then run:

```bash
php artisan migrate
```

### Run the Application

Start the Laravel development server:

```bash
php artisan serve
```

In another terminal, start Vite:

```bash
npm run dev
```

Visit `http://127.0.0.1:8000` in your browser.

### Production Build

To compile frontend assets for production:

```bash
npm run build
```

## Project Structure

```text
developer-portfolio/
├── app/
├── database/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── tests/
├── composer.json
└── package.json
```

## Author

**Jonash Valencia**

- GitHub: [@jonash18](https://github.com/jonash18)
- Email: valencianash1018@gmail.com
- Location: Philippines

---

This project is part of my personal learning journey and portfolio development.
