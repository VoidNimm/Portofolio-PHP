# Personal Portfolio Website

This repository contains the source code for a personal portfolio website, built from the ground up with a focus on performance, minimal design, and content management.

## Features

*   **Dynamic Content:** All project, award, benefit, and social link content is managed via a headless CMS (Sanity.io).
*   **PHP Backend:** A simple and robust PHP backend handles templating, routing, and form submissions.
*   **Contact Form:** A secure contact form with client-side and server-side validation, a honeypot spam trap, and email notifications via PHPMailer.
*   **Modular Structure:** The code is organized into a clean and understandable structure, separating concerns between public-facing pages, includes, configuration, and assets.
*   **Manual CSS:** A handcrafted CSS file provides a minimal, premium editorial style, designed to be easily upgradeable to a preprocessor like SCSS when the build environment is ready.

## Tech Stack

*   **Backend:** PHP 8.x
*   **Database:** MySQL / MariaDB
*   **Frontend:** HTML5, CSS3, JavaScript
*   **Dependencies:** PHPMailer (managed via Composer)
*   **CMS:** Sanity.io (Headless)

---

## Setup and Deployment Guide

Follow these steps to get the project running on a local or remote server.

### Step 1: Get the Code

Clone this repository to your local machine or server:
```bash
git clone <repository_url>
cd <repository_directory>
```

### Step 2: Server Configuration

Ensure your server (e.g., Apache, Nginx) is configured to serve files from the `/public` directory as the web root. Your server should have PHP 8.0 or newer installed.

### Step 3: Database Setup

1.  Make sure you have a MySQL or MariaDB server running.
2.  Create a new database (e.g., `portfolio_db`).
3.  Import the provided `database.sql` file into your new database. This will create all the necessary tables and populate them with some example seed data.
    ```bash
    mysql -u your_username -p your_database_name < database.sql
    ```

### Step 4: Install PHP Dependencies

Install the required PHP packages (like PHPMailer) using Composer.
```bash
# This will create the /vendor directory with all dependencies
./composer install
```

### Step 5: Sanity.io Setup

1.  Go to [sanity.io](https://www.sanity.io/) and create a new project.
2.  In your Sanity Studio project, navigate to your `schemas` directory.
3.  Copy all the JavaScript files from the `/sanity-schemas` directory of this repository into your Sanity Studio's `schemas` directory.
4.  Update your `schema.js` (or equivalent) in the Sanity Studio to import and use these new schemas.
5.  Deploy your Sanity Studio.
6.  Go to the "Content" tab in your studio and populate the sections (Projects, Awards, etc.) with your own content.

### Step 6: Environment Variables

1.  Copy the example environment file:
    ```bash
    cp .env.example .env
    ```
2.  Open the `.env` file and fill in all the required values:
    *   `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`: Your database credentials.
    *   `SANITY_PROJECT_ID`, `SANITY_DATASET`: Your Sanity project details (found in your sanity.json or on manage.sanity.io).
    *   `SMTP_HOST`, `SMTP_PORT`, etc.: The credentials for your SMTP service for sending emails.
    *   `MAIL_TO_ADDRESS`: The email address where you want to receive contact form submissions.

**Important Note:** To load these `.env` variables, you will need to add a library like `vlucas/phpdotenv`. You can do this by running:
```bash
./composer require vlucas/phpdotenv
```
Then, at the top of each page in `/public`, add:
```php
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();
```

### Step 7: Frontend Build (Note)

The project was originally designed to use Gulp and SCSS for styling. However, due to issues in the development environment, this has been bypassed. The site currently uses a manual stylesheet located at:
`/public/assets/css/style.css`

When the build environment is repaired, you can run `npm install` and then `npm run start` to compile the SCSS files located in the `/scss` directory. You would then need to update `includes/header.php` to point back to `/public/assets/css/style.min.css`.

---

You should now have a fully functional portfolio website!
