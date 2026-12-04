# Class Students (PHP + MySQL)

A small web app to keep track of students in a kids coding class. You can add a student (name, age, level, notes), see the list, and delete a student.

This is a learning project. It is simple on purpose and has no login, so do not put it on a public server as is.

## What it uses
- PHP 8 with PDO
- MySQL / MariaDB
- Plain HTML and CSS

## How to run
1. Install PHP and MySQL (for example with XAMPP).
2. Import the database: `mysql -u root < schema.sql`
3. Open `config.php` and set your MySQL user and password.
4. In this folder run: `php -S localhost:8000`
5. Open http://localhost:8000

## Files
- `schema.sql`: creates the database and the `students` table
- `config.php`: connection settings and a helper that escapes text for HTML
- `index.php`: the whole page (form handling and list)
- `style.css`: basic styling

## What I practiced
- Prepared statements to avoid SQL injection
- Escaping output to avoid XSS
- Validating form input on the server
- Post/Redirect/Get so refreshing does not resubmit the form
