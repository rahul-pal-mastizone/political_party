### PHP News Website (ABSS)

This is a lightweight PHP + SQLite news website with an admin panel, built to match the provided homepage layout. It requires no external dependencies and can run with PHP's built-in server.

### Quick Start

1) Ensure PHP 8.1+ is installed with SQLite3 support.

2) Initialize the database and seed default data:

```bash
php init_db.php
```

3) Start a local dev server:

```bash
php -S 0.0.0.0:8000 -t public
```

4) Visit the site:

- Public: http://localhost:8000/
- Admin:  http://localhost:8000/admin/

### Default Admin

- Username: admin
- Password: admin123

Please change the password immediately after logging in.

### Project Structure

```
public/            # Web root (public site + assets)
admin/             # Admin panel
lib/               # Reusable libraries (db, auth, helpers)
storage/uploads/   # Uploaded images and files
config.php         # Global config
init_db.php        # One-time database initialization script
```

### Notes

- All content blocks (sections) on the homepage are driven by the `sections` and `posts` tables. You can manage content from the admin panel.
- Polls, quick links, and ads have dedicated admin pages.

