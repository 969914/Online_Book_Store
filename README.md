# Online_Book_Store

Simple PHP + MySQL online bookstore (frontend: HTML/CSS/JS, backend: PHP). Designed for local development with XAMPP.

Quick start
1. Put the project in XAMPP's htdocs: `C:\xampp\htdocs\Online_Book_Store`
2. Start Apache & MySQL from the XAMPP Control Panel.
3. Import the DB: open phpMyAdmin (http://localhost/phpmyadmin) and import `database.sql`, or run:

```powershell
& 'C:\xampp\mysql\bin\mysql.exe' -u root -p < .\database.sql
```
4. Update DB creds in `backend/config.php` (host, username, password, dbname).
5. Open the app: `http://localhost/Online_Book_Store/frontend/index.html`

Main endpoints
- GET `/backend/books/getBooks.php` — list books
- POST `/backend/books/addBook.php` — add book
- PUT `/backend/books/updateBooks.php` — update book
- DELETE `/backend/books/deleteBooks.php` — delete book
- POST `/backend/login.php` — login
- POST `/backend/register.php` — register

Troubleshooting
- Use the XAMPP URL (http://localhost/...) — don't open files with `file://` or Live Server port 5500.
- If CSS/JS don't load, check the link/script paths and open DevTools Network to see 404s.
- If DB connection fails, verify credentials in `backend/config.php` and that MySQL is running.

Notes
- API responses are JSON. Frontend JS expects these endpoints under `/Online_Book_Store/backend/`.
- For production, move secrets out of `config.php` and secure CORS.

If you want, I can add a quick PowerShell test script or convert inline `onclick` handlers to event listeners.
