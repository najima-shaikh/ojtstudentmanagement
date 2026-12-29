# EduPulse School Management System (Class 5th to 10th)

A complete, full-stack School Management System built with **Laravel 9, Blade, Tailwind CSS, Alpine.js, Chart.js, Lucide Icons, SweetAlert2, DomPDF, OpenSpout (Excel), QR Code, and MySQL/MariaDB**.

## Features Implemented
- **9 Role-Based Dashboards & RBAC**: Super Admin, School Admin, Principal, Teacher, Student, Parent, Accountant, Librarian, Transport Manager.
- **Core School Management**: Academic Years, Classes 5th–10th, Divisions (A/B/C), Subjects, Teachers, Parents (linked to children), Students (UID/Admission/Roll generation, 5th–10th history, promotion, Excel import/export, QR ID cards).
- **Academics & Finance**: Daily & QR Attendance, Low Attendance Alerts, Examinations, Marks (Written/Practical/Oral/Internal) with auto-grading, PDF Report Cards with Class Rank, Fee Structures, Installments, Partial Payments & PDF Receipts, Timetable with teacher conflict detection, Homework & Online Submissions, Curriculum & Syllabus Tracking.
- **Student Life & Operations**: Curricular & Co-Curricular Activities, Sports Events, House System (Red/Blue/Green/Yellow), Library Catalog & Issue/Return, Online Admissions, Certificates with QR Verification, School Calendar & Events, Leave Management, PTMs, Behaviour & Discipline, Health Records, Awards, Transport, Hostel, Feedback & Complaints, Audit Logs, Multi-language (EN/HI/MR), Dark/Light Mode.

## Local Installation & Setup
1. Configure `.env` with your MySQL database (`DB_DATABASE=sms_db`).
2. Install dependencies:
   ```bash
   composer install
   npm install && npm run build
   ```
3. Run migrations and seeders:
   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --seed
   ```
4. Start the server:
   ```bash
   php artisan serve
   ```

## Demo Login Credentials (Password: `password123`)
- **Super Admin**: `admin@school.edu`
- **Principal**: `principal@school.edu`
- **Teacher**: `teacher@school.edu`
- **Student**: `student@school.edu`
- **Parent**: `parent@school.edu`
- **Accountant**: `accountant@school.edu`
- **Librarian**: `librarian@school.edu`
- **Transport Manager**: `transport@school.edu`

## Production Deployment Checklist
- Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`.
- Run `npm run build`, `php artisan config:cache`, `php artisan route:cache`, and `php artisan view:cache`.
- Point Apache/Nginx document root to `/public` with HTTPS enabled.
- Ensure `storage/` and `bootstrap/cache/` are writable by the web server user.
