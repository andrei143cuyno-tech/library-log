# Library Book Borrowing Log

A simple web-based Library Book Borrowing Log developed using Laravel and MySQL. This system helps manage library books, borrowers, borrowing records, and book returns.

## Features

- **Book Management (CRUD)**
  - Add new books.
  - View book information.
  - Edit book details.
  - Delete books.

- **Borrowing Management**
  - Borrow available books.
  - Record borrower information.
  - Set borrowing due dates.
  - Return borrowed books.

- **Borrowing Log**
  - View all borrowing records.
  - Filter records by Borrowed, Overdue, and Returned status.

- **Validation and Restrictions**
  - Prevent duplicate ISBN numbers.
  - Prevent negative available copies.
  - Prevent borrowing books with zero available copies.
  - Prevent invalid due dates.
  - Prevent deleting books with active borrowings.
  - Prevent returning the same book twice.

## Technologies Used

- PHP
- Laravel 13
- MySQL
- HTML
- CSS
- Bootstrap
- Blade Templates

## Installation Guide

1. Clone or download this repository.
2. Open the project folder in VS Code.
3. Install dependencies:

   ```bash
   composer install
   ```

4. Copy `.env.example` and rename the copy to `.env`.
5. Configure your database in the `.env` file:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=library_log
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Generate the application key:

   ```bash
   php artisan key:generate
   ```

7. Run database migrations and seeders:

   ```bash
   php artisan migrate --seed
   ```

8. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

9. Open your browser and visit:

   `http://127.0.0.1:8000`

## Sample Data

The database seeders provide:

- 15 sample books.
- 10 sample borrowing records.
- Borrowed, Overdue, and Returned statuses.

## Developer

**Andrei Aban**  
BSIT Student

## Project Purpose

This project was developed as an academic requirement to demonstrate web development, database management, and CRUD operations using the Laravel framework.
## Screenshots

### 1. Books Page
![Books Page](screenshots/books.png)

### 2. Add Book Page
![Add Book Page](screenshots/add-book.png)

### 3. Borrow a Book Page
![Borrow a Book Page](screenshots/borrow-book.png)

### 4. Borrowing Log
![Borrowing Log](screenshots/borrowing-log.png)

### 5. Book Details Page
![Book Details](screenshots/book-details.png)