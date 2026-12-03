# Deploy Campus Workshop on Railway

Production deployment branch: `deploy-railway`. The coursework on `main` is unchanged.

## 1. Add the website and MySQL
1. On Railway, create a project and **Deploy from GitHub repo** `rakan005/te`.
2. In website service **Settings > Source**, choose branch **deploy-railway**.
3. Add a MySQL database to the **same project**.
4. In the website service **Variables**, add these Reference Variables (adjust `MySQL` if you renamed that service):
   - `MYSQLHOST=${{MySQL.MYSQLHOST}}`
   - `MYSQLPORT=${{MySQL.MYSQLPORT}}`
   - `MYSQLUSER=${{MySQL.MYSQLUSER}}`
   - `MYSQLPASSWORD=${{MySQL.MYSQLPASSWORD}}`
   - `MYSQLDATABASE=${{MySQL.MYSQLDATABASE}}`
5. To provision an initial organizer securely, additionally set these website service variables:
   - `INITIAL_ADMIN_EMAIL`: your real organizer email
   - `INITIAL_ADMIN_NAME`: organizer's name
   - `INITIAL_ADMIN_PASSWORD`: a long **unique** password of at least 12 characters
6. Apply staged variable changes and deploy. Railway detects the Dockerfile.
7. Open website **Settings > Networking**, generate a **public HTTPS domain**.
8. After the first successful deploy, remove `INITIAL_ADMIN_PASSWORD` from the variables and apply the change. The account remains in MySQL.

At startup, the service runs `bin/init_database.php` to create the original five tables and the three subject categories if missing. Existing records are not deleted and demo student credentials are not imported. Then Apache starts.

## 2. First test
Use your initial organizer email and password at `/admin_login.php` to create a workshop. Then use `/register.php` to create a new student account and register for that workshop.

## Important
- This is a publicly accessible **educational pilot**, not a production-hardened student service. It still needs CSRF protection, rate limiting, and transactional seat reservations before real student data is collected.
- Do **not** import `database/install.sql` or `database/upgrade_existing.sql` to Railway: they contain known classroom demo credentials. The production schema is initialized automatically.
- Avoid sharing any DB or admin passwords in chats or commits. Railway's MySQL service stays private.
- Review Railway usage and billing settings, and enable MySQL backups.
