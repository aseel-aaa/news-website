# Aseel News Network

A simple news website built with PHP and MySQL.

## Tech Stack
- PHP (PDO)
- MySQL
- HTML & CSS
- Font Awesome

## Project Structure
```
e-news/
├── index.php        # Home page
├── category.php     # Articles by category
├── article.php      # Single article view
├── header.php       # Site header
├── footer.php       # Site footer
├── db_connect.php   # Database connection
├── style.css        # Stylesheet
└── news_db.sql      # Database schema & data
```

## Setup

1. Clone the repo and move it to your server's web root
2. Create a database named `news_db` and import `news_db.sql`
3. Update credentials in `db_connect.php` if needed
4. Visit `http://localhost/e-news/`
