# Project Tracker (PHP + MySQL)

A web app where users register, log in, and add and update their software projects. A public homepage lists every user's projects.

Built in my first year at Aston University for the module **Internet Application & Database Design**. It's published as it was submitted, along with a security review I did later as a cybersecurity student.

**Tech:** PHP, MySQL (mysqli), HTML/CSS, sessions

## Features

- Register and log in. Passwords are hashed with `password_hash()` and checked with `password_verify()`.
- A dashboard to add projects (title, dates, phase, description) and list your own projects.
- Update a project's details.
- A public homepage and project detail pages.

## Files

| File | Purpose |
|---|---|
| `User_Interface.html` | Landing page with links to log in, register and the homepage |
| `register.php` / `login.php` / `logout.php` | Account creation and sessions |
| `dashboard.php` | Add projects and list your own |
| `update_project.php` | Edit one of your projects |
| `homepage.php` / `project_details.php` | Public project listing and detail view |
| `db_connection.php` | Database connection. The credentials are replaced with `CHANGE_ME`. |

## Running it

1. Create a MySQL database with the tables the code expects:
   - `users(uid, username, password, email)`
   - `projects(pid, title, start_date, end_date, phase, description, uid)`
2. Put your own database details in `db_connection.php`.
3. Serve the folder with PHP (for example XAMPP) and open `User_Interface.html`.

## Security review (written later, as a cybersecurity student)

Looking back at this code with a security eye, I found these issues:

| Issue | Where | Fix |
|---|---|---|
| SQL injection | `project_details.php` puts `pid` straight into the query; `dashboard.php` does the same in its update | Prepared statements (`mysqli_prepare` with bound parameters) everywhere |
| Broken access control | `update_project.php` checks you own the project before showing the form, but not when saving it | Add `AND uid = ?` to the `UPDATE` query |
| Stored XSS | Titles, descriptions and usernames are echoed without encoding | `htmlspecialchars()` on all output |
| Privacy leak | The public homepage shows every user's email address | Don't show emails publicly |
| No CSRF protection | All forms | Add a per-session CSRF token to each form |
| Session fixation | `login.php` | Call `session_regenerate_id(true)` after a successful login |
| Error leakage | `mysqli_error()` is shown to users | Log errors server-side and show a generic message |
| Password bug | `register.php` escapes the password before hashing, so passwords containing `'` stop working | Hash the raw password |
| Hard-coded credentials | `db_connection.php` (now removed) | Load them from environment variables or a config file kept out of Git |

**Next step:** fix these issues in a separate commit, so the before and after can be compared.
