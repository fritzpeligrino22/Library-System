# Library System (LibraryHub)

A library management web app built with **Laravel** and **SQLite**, extended with a dashboard, search and filters, ratings and reviews, and a personal reading list. The design uses a navy and blue theme on top of Pico CSS.

## Features

1. **Dashboard** - totals, average rating, top rated books, rating breakdown, latest reviews, books per category, and your own reading list and review counts.
2. **Search and filters** - search by title or author, filter by category and by minimum rating, and sort by title, top rated, newest, or year.
3. **Ratings and reviews** - logged-in users rate a book from 1 to 5 stars and write a comment. One review per person per book, which can be updated or deleted.
4. **Reading list** - save books to read later and see them on a separate page.
5. **Category management** - add, rename, and delete categories (librarian and admin).
6. **Book management** - add, edit, and delete books with a cover photo and description.

### Roles

| Action                              | Visitor | Member | Librarian | Admin |
|-------------------------------------|:-------:|:------:|:---------:|:-----:|
| Browse, search, filter books        | yes     | yes    | yes       | yes   |
| Dashboard, reviews, reading list    |         | yes    | yes       | yes   |
| Add / edit books, manage categories |         |        | yes       | yes   |
| Delete books and categories         |         |        |           | yes   |

New registrations are **Members**.

## Setup

Requirements: PHP 8.3+, Composer.

```bash
composer install
cp .env.example .env          # on Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed    # answer "yes" if asked to create the SQLite database
php artisan storage:link      # so uploaded book covers show up
php artisan serve
```

Open http://localhost:8000

To reset everything with fresh sample data: `php artisan migrate:fresh --seed`

## Sample accounts

Password for all accounts: `password`

| Email                  | Role      |
|------------------------|-----------|
| admin@libraryhub.test  | Admin     |
| staff@libraryhub.test  | Librarian |
| ana@libraryhub.test    | Member    |

The seeder also creates 7 categories, 27 books, and sample reviews.

## Main parts of the code

- `app/Models` - `Book`, `Category`, `Review`, `User`
- `app/Http/Controllers` - `BookController`, `CategoryController`, `ReviewController`, `ReadingListController`, `DashboardController`, `AuthController`
- `database/migrations` - books, categories, reviews, reading_list, user roles
- `resources/views` - Blade views and components
- `public/css/hub.css` - custom theme
