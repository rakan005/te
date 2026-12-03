# Campus Workshop Registration System — Lecture Style Edition

An academic PHP + MySQL workshop registration website, redesigned with a Grayscale-inspired homepage and clear student/organizer dashboards.

- **Backend:** procedural PHP, `mysqli_connect`, `mysqli_query`, `mysqli_fetch_assoc`, `$_GET`, `$_POST`, `include`, `$_SESSION`, `SELECT/INSERT/UPDATE`, `ORDER BY`, `COUNT`.
- **Front-end:** HTML, a dedicated CSS file (the hybrid Grayscale styling), and a small JavaScript file only for mobile navigation.
- **No:** PDO, PHP framework, Composer, AJAX, advanced ORM, REST API.
- **Security exceptions beyond the lectures:** `password_hash` and `password_verify`; `mysqli_real_escape_string`, `htmlspecialchars`, `session_regenerate_id`.
- **Database:** same 5 original related tables; add `password_hash` to students and instructors for student/organizer authentication.

## Setup

Please follow **README-AR.md** for detailed Arabic instructions. Import the correct SQL script from the database directory, configure `config.php`, then open `http://localhost/campus-workshop/` through XAMPP.

**Important:** Classroom project for local development, not production-ready. The user-registration and booking forms intentionally avoid more advanced techniques not covered by the course; implement CSRF protection, prepared statements, login rate limits, and transactional bookings before any public deployment.

Based on the Grayscale visual direction from Start Bootstrap (MIT); see `GRAYSCALE-LICENSE.txt`.
