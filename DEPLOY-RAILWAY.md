# Railway deployment (PHP + MySQL)

This branch is an isolated deployment branch. The classroom version remains on main.

## Railway project setup
1. Add a service from GitHub repository `rakan005/te` and choose branch `deploy-railway`.
2. Add a **MySQL** service in the same Railway project.
3. On the web service, add the following **reference variables** from MySQL (service name must match):
   - `MYSQLHOST=${{MySQL.MYSQLHOST}}`
   - `MYSQLPORT=${{MySQL.MYSQLPORT}}`
   - `MYSQLUSER=${{MySQL.MYSQLUSER}}`
   - `MYSQLPASSWORD=${{MySQL.MYSQLPASSWORD}}`
   - `MYSQLDATABASE=${{MySQL.MYSQLDATABASE}}`
4. Railway will use the root Dockerfile and the container will listen on the runtime PORT.
5. Create a public domain on the web service under Settings > Networking.

## Database setup
Import `database/production_schema.sql` **once into the MySQL database supplied by Railway**. It creates the five tables and categories, but no accounts with known passwords.

For initial organizer access, run `php bin/create_organizer.php` in a secure Railway shell with ADMIN_EMAIL, ADMIN_NAME, ADMIN_PASSWORD (at least 12 characters) set, then remove ADMIN_PASSWORD afterwards.

Add workshops from the organizer dashboard. Students can create accounts from Register.

## Security and limitations
- **DO NOT import** `database/install.sql` or `upgrade_existing.sql` into public Railway MySQL. They contain classroom/demo credentials.
- Review before opening to real university users. Current code is coursework and still lacks CSRF tokens, login-rate limiting, and transactional seat reservation.
- Use test records only until these are hardened. Enable backups and monitor usage/cost.
- Never commit database passwords to GitHub. Railway Reference Variables pass them privately.
