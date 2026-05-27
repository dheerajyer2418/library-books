# Manage Library Books

CodeIgniter 4 CRUD application for the AMSB volunteer prep assignment. The app lets a librarian create, read, update, and delete book records in a MySQL database.

## Features

- Add book records with title, author, genre, and publication year.
- View all books in a table.
- Edit existing book records with pre-filled form values.
- Delete book records after a browser confirmation prompt.
- Validate required fields before saving.
- Show success messages after create, update, and delete actions.

## Tech Stack

- Backend: PHP 8.3 with CodeIgniter 4
- Frontend: HTML, CSS, JavaScript confirmation dialog, and embedded PHP views
- Database: MySQL 8
- Local runtime: Docker Compose

## Requirements

- Docker Desktop
- Git

You do not need to install PHP, Composer, MySQL, or CodeIgniter globally when using Docker.

## Run Locally

From PowerShell:

```powershell
cd "D:\Projects\AMSB\Librarian Web App\library-books"
copy .env.example .env
docker compose build
docker compose up -d
docker compose exec app php spark migrate
```

Open the app:

```text
http://localhost:8080/
```

The root URL redirects to:

```text
http://localhost:8080/books
```

## Common Commands

Start the containers:

```powershell
docker compose up -d
```

Stop the containers:

```powershell
docker compose down
```

Rebuild after code changes:

```powershell
docker compose build
docker compose up -d
```

Run database migrations:

```powershell
docker compose exec app php spark migrate
```

Check running containers:

```powershell
docker compose ps
```

## Database

The Docker setup creates a MySQL database with these credentials:

```text
Host inside Docker: db
Host from Windows: localhost
Windows port: 3307
Database: library_books
Username: app
Password: app
```

## Development Notes

- The optional book cover image feature from the PDF was not implemented because it is listed as optional. The required CRUD workflow and validation are implemented.
- The app uses a migration to create the `books` table so the schema can be recreated on a new machine.
- `.env` is ignored by Git. Use `.env.example` as the local setup template.
- The PDF and `notepad.txt` are ignored by Git so assignment notes are not submitted as source code.
