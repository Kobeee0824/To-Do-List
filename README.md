Simple PHP + SQLite To Do List

Files created:
- `index.php` — frontend UI
- `api.php` — backend API (uses SQLite `todos.db` in the same folder)
- `style.css`, `script.js` — static assets

How to run
1. Place the folder inside your XAMPP `htdocs` (looks like yours already is). Prefer a folder name without spaces, e.g. `todo-list` to avoid URL encoding issues.
2. Start Apache from XAMPP control panel.
3. Open in your browser: `http://localhost/to%20do%20list/index.php` (or `http://localhost/todo-list/index.php` if you renamed the folder).

Notes
- The app uses a simple SQLite file `todos.db` created automatically when the API is called.
- This is intentionally minimal. If you want authentication, multiple users, or MySQL support, tell me and I'll extend it.
