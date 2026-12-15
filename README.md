# AIStack

> A curated directory for discovering artificial intelligence tools.

## Overview

AIStack is a Symfony web application that helps visitors discover AI tools by category and pricing model. Curated entries, a top ten page and learning content make it easier to explore a rapidly evolving field.

The project includes user accounts and an import command that loads its initial catalogue.

## Project Objectives

- Centralise useful information about AI tools.
- Help visitors find an appropriate solution quickly.
- Make tool categories and pricing easy to understand.
- Provide a maintainable Symfony foundation for a growing directory.

## Features

### Discovery

- Catalogue with descriptions, categories, platforms and links
- Filters by category and pricing model
- Top 10 and category pages
- Tutorial overview

### Account

- Registration, login and logout
- Password recovery request interface

### Interface

- Light and dark themes
- Saved theme preference
- Responsive navigation

## Technologies Used

| Technology | Usage |
|---|---|
| PHP 8.2+ and Symfony 7.1 | Web application |
| Doctrine ORM and Migrations | Data access and schema management |
| MySQL | Configured database |
| Twig | Server-rendered pages |
| Bootstrap 5 and Bootstrap Icons | Layout, components and icons |
| Tailwind CSS 3 | Utility styles |
| JavaScript and Symfony AssetMapper | Interface interactions |
| PHPUnit | Test environment |

## UI/UX Design

AIStack combines violet accents such as `#8B5CF6` with clear cards and generous spacing. Category labels and pricing badges make comparisons quick. Light and dark themes, subtle reveals and consistent navigation support comfortable browsing.

## Project Architecture

The application follows the Symfony MVC structure. Controllers prepare catalogue and account pages, Doctrine repositories retrieve `OutilAI` and `User` entities, and Twig renders the interface. The `app:load-outils-ai` command separates catalogue import from page requests.

## Installation

**Requirements:** PHP 8.2 or later, Composer, Node.js with npm and MySQL.

```bash
git clone https://github.com/dhiasaied/AIStack.git
cd AIStack
composer install
npm install
```

Configure the database as described below, then run:

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console app:load-outils-ai
npm run build
```

## Getting Started

```bash
php -S localhost:8000 -t public
```

Open `http://localhost:8000/home`. During interface development, run `npm run watch` in a second terminal.

## Project Structure

```text
AIStack/
├── assets/          # Styles and JavaScript
├── config/          # Symfony, security and route configuration
├── migrations/      # Database schema changes
├── src/Command/     # Catalogue import command
├── src/Controller/  # Directory and account pages
├── src/Entity/      # AI tool and user models
├── src/Repository/  # Database queries
├── templates/       # Twig pages
└── tests/           # PHPUnit configuration
```

## Configuration

Create `.env.local` with your own values:

```env
APP_ENV=dev
APP_SECRET=replace_with_a_random_secret
DATABASE_URL="mysql://user:password@127.0.0.1:3306/aistack?serverVersion=8.0&charset=utf8mb4"
```

Adapt `serverVersion` to your database and keep local secrets out of Git.

## Screenshots & Preview

Screenshots have not been added to this repository yet. To preview the project, run it locally as described in [Getting Started](#getting-started).

## Video Presentation

No video presentation is currently available for this project.

## Performance & Optimization

- Tailwind output is minified by the build command.
- Server rendering limits client-side processing.
- Doctrine repositories keep catalogue queries separate from page logic.

## Responsive Design

Bootstrap grids, a collapsible navigation menu and a dedicated breakpoint at 768 pixels adapt the directory to desktop, tablet and mobile screens.

## Security

Passwords are hashed with the algorithm selected by Symfony, and the login form uses CSRF protection. Password recovery currently displays a confirmation but does not send an email. It should be completed with expiring, single-use tokens before production.

## Future Improvements

- Complete secure password recovery by email.
- Add favourites, ratings and user reviews.
- Create an administration area for the catalogue.
- Add automated functional tests.

## Author

**Dhia Eddine Saied** - Full Stack Developer and UI/UX Designer

- GitHub: [@dhiasaied](https://github.com/dhiasaied)
- LinkedIn: [saied-dhia](https://www.linkedin.com/in/saied-dhia/)
- TikTok: [@devdhia](https://www.tiktok.com/@devdhia)

## License

© Dhia Eddine Saied — All Rights Reserved.
