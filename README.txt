NOTESPACE — ONLINE NOTES SHARING MINI PROJECT
================================================

TECHNOLOGY
- PHP 8.0+
- MySQL 8.0 / MariaDB
- PDO database access
- HTML, CSS and JavaScript (no frontend build step)

FEATURES
- Registration, login and logout
- Password hashing and protected pages
- Dashboard with live database statistics
- Create, edit, view and delete notes
- Create, rename, delete and open folders
- Move notes between folders using the note editor
- Search note titles and content
- Public sharing links with random 64-character tokens
- Notes private by default; sharing can be disabled
- Ownership checks on note and folder operations
- CSRF protection on POST forms
- Responsive layout and reduced-motion support

INSTALLATION (XAMPP / WINDOWS)
1. Extract the NoteSpace folder into C:\xampp\htdocs\
2. Start Apache in XAMPP.
   You may use your existing MySQL Server 8.0 on port 3306. XAMPP MySQL does not need to be started if another MySQL service is already running.
3. Open phpMyAdmin or MySQL Workbench and import database.sql.
   The SQL creates a database named `notespace`.
4. Open config/config.php and set:
   DB_HOST = 127.0.0.1
   DB_NAME = notespace
   DB_USER = your MySQL username (often root)
   DB_PASS = your MySQL password
   DB_PORT = 3306 (or your server's configured port)
5. If using Apache at http://localhost/NoteSpace, you can leave BASE_URL blank.
6. Visit http://localhost/NoteSpace/
7. Register your own account.

IMPORTANT DATABASE NOTE
The MySQL root password is the password configured for your MySQL Server installation.
This project does not reset or modify your MySQL password. If you do not know it, recover/reset it separately before connecting.

SECURITY / PROJECT SCOPE
- Use HTTPS in deployment.
- Set strong database credentials; do not expose config files publicly.
- Add rate limiting and email verification before public production use.
- This is a university mini-project starter, not a hardened commercial SaaS.
- The app uses a simple plain-text note editor (not rich-text formatting).
- Trash/restore, attachments, password reset, admin panel and email notifications are not included.
- Public links grant read-only access to the explicitly shared note. Anyone with the link can view it until sharing is disabled.

TROUBLESHOOTING
- "could not find driver": enable pdo_mysql in the PHP configuration used by Apache.
- "Access denied": verify DB_USER and DB_PASS in config/config.php.
- "Unknown database": import database.sql first.
- "404": ensure folder is C:\xampp\htdocs\NoteSpace and URL is http://localhost/NoteSpace/.
