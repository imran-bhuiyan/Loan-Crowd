# Loan-Crowd

Loan-Crowd is a lightweight PHP-based micro-lending / crowdfunding platform. It provides a simple interface for users to register, create loan requests, browse and fund requests, and for admins to create and manage campaigns and users. This repository contains the front-end PHP pages, basic session handling, and a minimal database connection file suitable for running on a LAMP/LEMP stack.

---

## Features

- User registration, login, and profile management
- Create and browse loan requests
- Submit and manage proposals
- User dashboards: my proposals, my loans, my contracts
- Admin dashboard and admin-only pages for campaign management and contacting users
- Simple session-based authentication

---

## Tech stack

- PHP (procedural style)
- MySQL / MariaDB (via mysqli)
- HTML/CSS (Bootstrap-like UI classes appear to be used)
- Intended to run on Apache or Nginx + PHP-FPM

---

## Repository structure (key files)

- `index.php` — Landing / homepage  
- `db.php` — Database connection (edit with your credentials)  
- `register.php`, `login.php`, `logout.php` — Authentication flows  
- `profile.php` — User profile page  
- `loan_request.php` — Create loan requests  
- `browse_loan_request.php` — Browse loan requests  
- `my_proposals.php`, `my_loans.php`, `my_contracts.php` — User dashboards  
- `admin_*.php` — Admin pages (dashboard, create/manage campaigns, contact)  
- `navbar.php`, `sidebar.php`, `footer.php` — Shared UI components  
- `session.php` — Session helper

---

## Prerequisites

- PHP 7.4+ (mysqli extension enabled)
- MySQL 5.7+ or MariaDB
- Web server: Apache or Nginx
- Basic knowledge of setting up virtual hosts / document roots

---

## Quick install (development)

1. Clone the repo:
   ```
   git clone https://github.com/imran-bhuiyan/Loan-Crowd.git
   cd Loan-Crowd
   ```

2. Create a MySQL database and user:
   ```sql
   CREATE DATABASE loan_crowd;
   CREATE USER 'loanuser'@'localhost' IDENTIFIED BY 'strongpassword';
   GRANT ALL PRIVILEGES ON loan_crowd.* TO 'loanuser'@'localhost';
   FLUSH PRIVILEGES;
   ```

3. Update `db.php` with your database credentials (host, username, password, database name).

4. (Optional) Import a SQL schema. If the repo doesn't contain one, use the sample schema below to create the minimum tables.

5. Place the project in your web server root (e.g. `/var/www/html/loan-crowd`) or configure a virtual host, ensure web server user can read the files.

6. Open the app in your browser (e.g. `http://localhost/loan-crowd/`) and register a user. Use the `create_admin.php` page to create an admin account if available.

---

## Sample minimal database schema

This is a minimal starting point. Adapt columns and constraints to your needs.

```sql
-- users
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL, -- store hashed passwords
  role ENUM('user','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- loan requests
CREATE TABLE loan_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  amount DECIMAL(12,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- proposals (funding offers)
CREATE TABLE proposals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  loan_id INT NOT NULL,
  user_id INT NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  status ENUM('pending','accepted','rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (loan_id) REFERENCES loan_requests(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- campaigns (admin-managed)
CREATE TABLE campaigns (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  description TEXT,
  start_date DATE,
  end_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Note: This sample schema is illustrative. The actual application may expect different column names/types — inspect code files that perform SQL queries and adapt the schema accordingly.

---

## Configuration & security notes

- db.php: Replace database credentials and consider moving DB configuration outside webroot or into environment variables/config file.
- Passwords: Use `password_hash()` and `password_verify()` — do not store plaintext passwords.
- SQL queries: Replace raw queries with prepared statements (mysqli prepared statements or PDO) to prevent SQL injection.
- Input validation: Sanitize and validate all user input (server-side).
- Sessions & cookies: Use secure session configuration, set `session.cookie_httponly = 1`, and serve the site over HTTPS in production.
- Admin access: Ensure admin pages are protected with role checks — do not rely on obscurity.
- File uploads: If implemented, validate file types and store them securely.

---

## Suggestions for improvement

- Migrate to an MVC structure or use a micro-framework for clearer separation of concerns.
- Use prepared statements or an ORM to improve security.
- Add automated tests (PHPUnit) for critical flows.
- Add a documented SQL schema or migration files (e.g. using Phinx or simple SQL files).
- Add a LICENSE file (MIT is a common choice for small projects).

---

## Contributing

Contributions welcome. Please open an issue to discuss larger changes and submit pull requests for fixes and improvements.

---

## License

Add an open-source license (for example, MIT) by creating a `LICENSE` file in the repository.

---

## Contact

For questions or help, open an issue in this repository or contact the repository owner.
