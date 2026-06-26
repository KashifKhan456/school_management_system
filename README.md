# School Management System — Architecture & Build Prompts
Stack: Laravel 10+ · Tailwind CSS · Vue.js 3 · shadcn-vue

---

## 1. High-Level Architecture

```
┌─────────────────────────────────────────────────────────┐
│  Frontend (SPA-style, served via Laravel + Inertia.js)  │
│  Vue 3 (Composition API) + Tailwind + shadcn-vue         │
└───────────────────────┬───────────────────────────────────┘
                         │ Inertia.js bridge (no separate REST needed,
                         │ but expose REST/API for mobile later)
┌───────────────────────▼───────────────────────────────────┐
│  Laravel 10+ Backend                                      │
│  - Controllers (thin) → Form Requests → Services          │
│  - Eloquent Models + Repositories (optional)               │
│  - Policies/Gates for RBAC                                 │
│  - Queues (Redis) for notifications, report generation     │
│  - Events/Listeners for audit logging                      │
│  - Spatie packages: permission, activitylog, media-library │
└───────────────────────┬───────────────────────────────────┘
                         │
┌───────────────────────▼───────────────────────────────────┐
│  MySQL/PostgreSQL  |  Redis (cache/queue)  |  S3/local FS  │
└─────────────────────────────────────────────────────────────┘
```

**Recommended approach:** Laravel + **Inertia.js** + Vue 3, not a separate decoupled SPA. This gives you Laravel routing/auth/sessions for free, while still using Vue components and shadcn-vue for UI. If you later need a mobile app, expose a versioned `/api/v1` using Sanctum tokens alongside the Inertia app.

### Why Inertia over pure API+SPA
- No duplicate auth logic (sessions work normally)
- No CORS headaches
- Faster to ship as a freelancer/solo dev
- Still 100% Vue 3 + Tailwind + shadcn on the frontend

---

## 2. Tech Stack Details

| Layer | Choice |
|---|---|
| Backend framework | Laravel 10+ (PHP 8.2+) |
| Frontend bridge | Inertia.js v1 |
| Frontend framework | Vue 3 (Composition API + `<script setup>`) |
| UI components | shadcn-vue (Radix Vue primitives + Tailwind) |
| Styling | Tailwind CSS 3+ |
| State management | Pinia (for cross-page client state e.g. cart/filters) |
| Auth | Laravel Breeze (Inertia + Vue starter) or Jetstream, customized |
| RBAC | spatie/laravel-permission |
| Multi-tenancy (if SaaS) | stancl/tenancy or single-DB `school_id` scoping |
| File uploads | spatie/laravel-medialibrary |
| Activity/audit log | spatie/laravel-activitylog |
| PDF generation | barryvdh/laravel-dompdf or spatie/laravel-pdf |
| Excel import/export | maatwebsite/excel |
| Notifications | Laravel Notifications (mail, database, broadcast) |
| Real-time (optional) | Laravel Reverb / Pusher (for live attendance, chat) |
| Queue | Redis + Horizon |
| Search | Laravel Scout + Meilisearch (optional, for big student lists) |
| Testing | Pest |
| Payments (fee module) | Stripe / local gateway (e.g. JazzCash/EasyPaisa if Pakistan-based clients) |

---

## 3. Multi-Tenancy Decision (important — decide first)

Two common models for a School Management System:

1. **Single-school instance** — one deployment per school. Simpler, sell as a product per client.
2. **Multi-tenant SaaS** — one deployment, many schools, data isolated by `school_id` (or separate DB per tenant via `stancl/tenancy`).

If you're building this to **sell to multiple schools**, go multi-tenant from day 1 — retrofitting tenancy later is painful. If it's a **single client custom build**, skip tenancy complexity entirely.

---

## 4. Core Modules / Requirements

### 4.1 User & Role Management
- Roles: Super Admin, School Admin, Teacher, Student, Parent, Accountant, Librarian
- Permissions via `spatie/laravel-permission` (roles + granular permissions)
- Multi-role support (e.g., a Teacher who is also a Parent)
- Profile photo, contact info, address
- Email/SMS verification

### 4.2 Academic Structure
- Sessions/Academic Years (e.g., 2025-2026)
- Classes/Grades (e.g., Grade 1–12)
- Sections (A, B, C within a class)
- Subjects (linked to classes, with optional elective flag)
- Class-Subject-Teacher assignment
- Timetable/Period management (day, period, subject, teacher, room)

### 4.3 Student Management
- Admission workflow (inquiry → application → admitted)
- Student profile (personal, guardian, medical, previous school)
- Document uploads (birth cert, previous transcripts)
- Class/section assignment, roll number
- Promotion to next class (year-end batch operation)
- Transfer Certificate generation
- Student ID card generation (PDF)

### 4.4 Attendance
- Daily attendance per class/section (Present/Absent/Late/Leave)
- Teacher marks attendance per period or per day
- Bulk attendance entry UI
- Attendance reports (daily, monthly, per student)
- SMS/Email auto-notify parents on absence (queued job)

### 4.5 Examination & Grading
- Exam types (Quiz, Midterm, Final, etc.)
- Exam schedule per class/subject
- Marks entry (teacher UI, per subject per student)
- Grading scale configuration (A/B/C or GPA)
- Report card generation (PDF, templated)
- Result publishing toggle (visible to parents only after publish)

### 4.6 Fee Management
- Fee structure per class (tuition, transport, lab, etc.)
- Fee heads and discounts/scholarships
- Invoice generation (monthly/term-based)
- Online payment (Stripe/local gateway) + manual/cash recording
- Payment history, receipts (PDF)
- Defaulter reports

### 4.7 Timetable & Scheduling
- Period/slot configuration
- Conflict detection (teacher double-booked)
- Per-class and per-teacher timetable views
- Substitute teacher assignment

### 4.8 Library Management (optional module)
- Book catalog, ISBN, copies
- Issue/return tracking, due dates, fines

### 4.9 Transport Management (optional module)
- Routes, vehicles, drivers
- Student-route assignment, fee linkage

### 4.10 Communication
- Announcements (school-wide, class-wide)
- Direct messaging (teacher ↔ parent)
- SMS/Email integration (queued notifications)
- Push notifications (optional, via Laravel Reverb/FCM)

### 4.11 HR / Staff Management
- Staff profiles, departments, designations
- Leave applications/approvals
- Payroll (optional, can integrate with separate accounting tool)

### 4.12 Dashboard & Reports
- Role-based dashboards (Admin sees school stats, Teacher sees their classes, Parent sees their kids)
- Charts (attendance trends, fee collection, performance) — use a Vue chart lib (e.g., Chart.js via vue-chartjs, styled to match shadcn theme)
- Exportable reports (PDF/Excel)

### 4.13 System Settings
- School profile (logo, address, academic year settings)
- Notification templates
- Backup/restore (queue scheduled DB backups via spatie/laravel-backup)

---

## 5. Database Schema (key tables — not exhaustive)

```
schools (if multi-tenant)
users (id, name, email, password, school_id, ...)
roles, permissions, model_has_roles, model_has_permissions  (spatie)
academic_sessions (id, school_id, name, start_date, end_date, is_current)
school_classes (id, school_id, name, session_id)
sections (id, class_id, name)
subjects (id, school_id, name, code)
class_subject_teacher (id, class_id, section_id, subject_id, teacher_id)
students (id, user_id, school_id, class_id, section_id, roll_no, admission_no, guardian info...)
guardians (id, name, phone, relation_to_student)
student_guardian (student_id, guardian_id)
attendances (id, student_id, class_id, section_id, date, status, marked_by)
exams (id, school_id, name, session_id)
exam_schedules (id, exam_id, class_id, subject_id, date, max_marks)
marks (id, exam_schedule_id, student_id, obtained_marks)
fee_heads (id, school_id, name)
fee_structures (id, class_id, fee_head_id, amount, frequency)
invoices (id, student_id, month/term, total_amount, status)
invoice_items (id, invoice_id, fee_head_id, amount)
payments (id, invoice_id, amount, method, paid_at, transaction_ref)
timetables (id, class_id, section_id, day, period, subject_id, teacher_id)
announcements (id, school_id, title, body, audience, published_at)
activity_log (spatie)
media (spatie media-library)
```

---

## 6. Frontend Structure (Vue 3 + Inertia + shadcn)

```
resources/js/
├── Components/
│   ├── ui/                 ← shadcn-vue generated components (Button, Dialog, Table, etc.)
│   ├── shared/              ← AppLayout, Sidebar, Navbar, DataTable wrapper
│   └── charts/
├── Composables/
│   ├── useAuth.js
│   ├── usePermissions.js
│   └── useDataTable.js
├── Layouts/
│   ├── AuthenticatedLayout.vue
│   └── GuestLayout.vue
├── Pages/
│   ├── Dashboard/
│   │   ├── AdminDashboard.vue
│   │   ├── TeacherDashboard.vue
│   │   └── ParentDashboard.vue
│   ├── Students/
│   │   ├── Index.vue
│   │   ├── Create.vue
│   │   └── Show.vue
│   ├── Attendance/
│   ├── Exams/
│   ├── Fees/
│   └── Settings/
├── stores/                 ← Pinia stores
└── app.js
```

---

## 7. Backend Structure (Laravel)

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   ├── Teacher/
│   │   ├── Parent/
│   │   └── Api/V1/            ← optional REST for mobile
│   ├── Requests/              ← Form Request validation per action
│   ├── Middleware/
│   │   ├── EnsureSchoolContext.php   (multi-tenant scoping)
│   └── Resources/             ← API resources if exposing REST
├── Models/
├── Policies/                  ← one per model (StudentPolicy, ExamPolicy...)
├── Services/
│   ├── AttendanceService.php
│   ├── FeeInvoiceService.php
│   ├── ResultService.php
│   └── PromotionService.php
├── Jobs/
│   ├── SendAbsenceNotification.php
│   ├── GenerateReportCardPdf.php
│   └── GenerateMonthlyInvoices.php
├── Events/ & Listeners/
└── Notifications/
```

---

## 8. Suggested Build Order (Phased Roadmap)

1. **Phase 0** — Project setup, auth scaffolding, roles/permissions, school settings
2. **Phase 1** — Academic structure (sessions, classes, sections, subjects)
3. **Phase 2** — Student admission & profile management
4. **Phase 3** — Attendance module
5. **Phase 4** — Examination & marks/report cards
6. **Phase 5** — Fee management & payments
7. **Phase 6** — Timetable
8. **Phase 7** — Communication/announcements
9. **Phase 8** — Dashboards, reports, charts
10. **Phase 9** — Optional modules (library, transport, HR)
11. **Phase 10** — Polish, testing, deployment

---

## 9. Complete Build Prompts (use sequentially with Claude Code / Claude)

Copy-paste these one at a time into Claude Code (or this chat) as you build. Each is self-contained but assumes the previous phase exists.

### Prompt 0 — Project Bootstrap
```
Set up a new Laravel 10 project for a School Management System.
Requirements:
- Install and configure Laravel Breeze with the Inertia + Vue 3 stack (`breeze:install vue`)
- Configure Tailwind CSS (already comes with Breeze) and install shadcn-vue with its dependencies (radix-vue, class-variance-authority, tailwind-merge, lucide-vue-next)
- Set up a base AppLayout.vue with a collapsible sidebar (Dashboard, Students, Attendance, Exams, Fees, Timetable, Settings links) and a top navbar with user dropdown
- Install spatie/laravel-permission and run its migration
- Install spatie/laravel-activitylog
- Install spatie/laravel-medialibrary
- Set up a `School` model (id, name, logo, address, contact_email, contact_phone) and seed one default school
- Add a `school_id` foreign key + global scope/trait `BelongsToSchool` that auto-scopes queries (we'll use single-tenant for now but build it tenant-ready)
- Create seeders for default roles: super-admin, school-admin, teacher, student, parent, accountant
- Create a basic role-based redirect after login (admin → /admin/dashboard, teacher → /teacher/dashboard, parent → /parent/dashboard)
Deliver folder structure and all generated files.
```

### Prompt 1 — Academic Structure Module
```
Build the Academic Structure module for the School Management System (Laravel + Inertia + Vue 3 + shadcn-vue, building on the existing project).
Requirements:
- Migrations + models: AcademicSession (name, start_date, end_date, is_current), SchoolClass (name, session_id), Section (class_id, name), Subject (name, code, is_elective)
- A pivot table `class_subject_teacher` linking class, section, subject, and teacher (user)
- CRUD controllers (Admin namespace) with Form Request validation for all four entities
- Policies restricting create/edit/delete to school-admin role
- Vue pages using shadcn-vue components (Table, Dialog for create/edit modals, DropdownMenu for row actions, Toast for success/error feedback) for:
  - Sessions/Index.vue (mark one session as "current")
  - Classes/Index.vue (list classes with section count, link to manage sections)
  - Subjects/Index.vue
  - A "Class Subject Teacher" assignment page where admin assigns subjects+teachers to a class/section via a clean form
- Use Inertia's shared data to expose the "current academic session" globally so other modules can default to it
Write Pest feature tests for the CRUD endpoints.
```

### Prompt 2 — Student Admission & Profile Management
```
Build the Student Management module.
Requirements:
- Migrations: students (user_id, school_id, class_id, section_id, admission_no, roll_no, dob, gender, address, status[inquiry/admitted/alumni]), guardians (name, phone, email, relation), student_guardian pivot
- When a student is admitted, auto-create a `User` with role "student" and send them a welcome email with login credentials (queued)
- Student profile page with tabs (shadcn Tabs component): Personal Info, Guardian Info, Documents, Academic History
- Document upload using spatie/medialibrary (birth certificate, previous school transcript) shown as a file list with preview/download
- Students/Index.vue: searchable, filterable (by class/section/status) data table with pagination, using shadcn Table + Input + Select for filters
- Students/Create.vue: multi-step form (shadcn Steps-like pattern using Tabs or a custom stepper) — Step 1: Student info, Step 2: Guardian info, Step 3: Document upload
- Generate a printable Student ID Card (PDF) via a "Generate ID Card" button — implement using spatie/laravel-pdf with a Blade template
- Add a "Promote Students" admin action: bulk-select students in a class and move them to the next class for a new academic session (as a queued Job `PromoteStudentsJob`)
Write Pest tests for student creation and the promotion job.
```

### Prompt 3 — Attendance Module
```
Build the Attendance module.
Requirements:
- Migration: attendances (student_id, class_id, section_id, date, status[present/absent/late/leave], marked_by, remarks), unique constraint on (student_id, date)
- Teacher-facing page Attendance/Mark.vue: select class+section+date, shows a list of students with a radio/toggle group (shadcn ToggleGroup or RadioGroup) per student for status, with a "Mark all present" quick action and a save button
- Prevent duplicate marking for the same date — if attendance already exists for that date/class, load existing values for editing instead of erroring
- Admin-facing Attendance/Report.vue: filter by class/section/date range, show a summary table (% attendance per student) and allow Excel export via maatwebsite/excel
- Job `SendAbsenceNotification` — queued, triggered when a student is marked absent, sends an email/SMS (use Laravel Notification class, channel-agnostic) to the linked guardian
- Parent-facing Attendance/MyChildren.vue: shows attendance calendar view (highlight absent/late days) for each linked child
Write Pest tests covering: marking attendance, editing existing day's attendance, and the notification job being dispatched on absence.
```

### Prompt 4 — Examination & Report Cards
```
Build the Examination & Grading module.
Requirements:
- Migrations: exams (name, session_id, type), exam_schedules (exam_id, class_id, subject_id, exam_date, max_marks), marks (exam_schedule_id, student_id, obtained_marks, remarks)
- Grading scale config table: grade_scales (school_id, label, min_percent, max_percent, gpa) — admin can configure (e.g., A=90-100)
- Admin: Exams/Index.vue to create exams and schedule subjects/dates per class
- Teacher: Marks/Entry.vue — select exam+class+subject, shows a spreadsheet-like entry table (shadcn Table with inline editable Input cells) for all students in that class, with client-side validation (marks can't exceed max_marks), bulk save
- Service class `ResultService` to compute total marks, percentage, and grade per student per exam, with caching since this is computation-heavy
- Report card PDF: Blade template + spatie/laravel-pdf showing per-subject marks, total, percentage, grade, and rank in class
- "Publish Results" toggle per exam — students/parents can only view results after publish=true (enforce via Policy, not just UI hiding)
- Parent/Student-facing Results/Show.vue displaying the report card with a "Download PDF" button
Write Pest tests for grade calculation logic and the publish-gating policy.
```

### Prompt 5 — Fee Management & Payments
```
Build the Fee Management module.
Requirements:
- Migrations: fee_heads (name), fee_structures (class_id, fee_head_id, amount, frequency[monthly/term/annual]), invoices (student_id, period_label, due_date, total_amount, status[pending/paid/overdue/partial]), invoice_items (invoice_id, fee_head_id, amount), payments (invoice_id, amount, method[cash/online], transaction_ref, paid_at, recorded_by)
- Job `GenerateMonthlyInvoices` (schedulable via Laravel Console scheduler) that creates invoices for all active students based on their class's fee structure
- Admin: FeeStructures/Index.vue to configure fee heads and amounts per class
- Admin: Invoices/Index.vue — searchable table of all invoices with status badges (shadcn Badge component, color-coded), filters by class/status/period
- Parent/Student: Invoices/MyInvoices.vue — view pending/paid invoices, click "Pay Now" to trigger Stripe Checkout (or a configurable gateway), with a webhook handler `StripeWebhookController` that marks invoice as paid and records the Payment
- "Record Manual Payment" admin action for cash payments, generates a PDF receipt (spatie/laravel-pdf)
- Defaulters report: Reports/Defaulters.vue listing students with overdue invoices, exportable to Excel
Write Pest tests for invoice generation job and the Stripe webhook handler (mock the Stripe event payload).
```

### Prompt 6 — Timetable Module
```
Build the Timetable module.
Requirements:
- Migrations: periods (school_id, name, start_time, end_time, order), timetables (class_id, section_id, day_of_week, period_id, subject_id, teacher_id)
- Conflict validation: a teacher cannot be assigned to two different class/section/period combos at the same day+period — enforce in a Form Request with a custom validation rule `TeacherNotDoubleBooked`
- Admin: Timetable/Builder.vue — a grid UI (days as columns, periods as rows) where admin clicks a cell to open a shadcn Dialog and assign subject+teacher for that class/section
- Teacher-facing Timetable/MyTimetable.vue — read-only grid showing only that teacher's periods across all classes
- Student/Parent-facing Timetable/ClassTimetable.vue — read-only grid for their class/section
- "Substitute Teacher" feature: for a specific date, admin can override the assigned teacher for a period (store in a separate `timetable_substitutions` table keyed by date) without altering the permanent timetable
Write Pest tests for the double-booking validation rule.
```

### Prompt 7 — Communication & Announcements
```
Build the Communication module.
Requirements:
- Migration: announcements (school_id, title, body, audience[all/class/role], target_class_id nullable, published_at, created_by)
- Admin: Announcements/Create.vue using a rich text editor (Tiptap, styled with Tailwind to match shadcn theme) for body content, audience selector (shadcn Select)
- Dashboard widget showing latest 5 announcements relevant to the logged-in user's role/class
- Simple direct messaging: migration `messages` (sender_id, recipient_id, body, read_at), Messages/Inbox.vue and Messages/Thread.vue using shadcn ScrollArea for the message list
- Use Laravel broadcasting (Reverb) to push new messages/announcements in real-time to an in-app notification bell (shadcn Popover + Badge for unread count)
Write Pest tests for announcement visibility scoping (a parent should only see announcements for their child's class or "all").
```

### Prompt 8 — Dashboards & Reports
```
Build role-specific dashboards and reporting.
Requirements:
- AdminDashboard.vue: stat cards (total students, total teachers, today's attendance %, this month's fee collection) using shadcn Card, plus charts (attendance trend line chart, fee collection bar chart) via vue-chartjs styled with Tailwind CSS variables to match the shadcn theme
- TeacherDashboard.vue: today's timetable, pending marks-entry tasks, recent announcements
- ParentDashboard.vue: per-child summary cards (attendance %, latest exam grade, pending fee amount)
- A generic `Reports` controller with endpoints for: attendance summary, academic performance summary, fee collection summary — each exportable as PDF or Excel
- Implement caching (Redis, 5-10 min TTL) on dashboard stat queries since they aggregate across large tables
Write Pest tests verifying dashboard stats return correct scoped data per role (a teacher should not see another teacher's class stats).
```

### Prompt 9 — Polish, Security & Deployment Readiness
```
Final hardening pass on the School Management System.
Requirements:
- Audit every controller action against its Policy — write a checklist and verify with Pest tests that unauthorized roles get 403
- Add rate limiting to login and password reset routes
- Add database indexes on frequently filtered columns (student_id+date on attendances, class_id+section_id combos, invoice status)
- Set up Laravel Horizon for queue monitoring
- Configure spatie/laravel-backup for scheduled DB+file backups
- Add a `.env.example` with all required keys documented (mail, queue, Stripe, broadcasting)
- Write a deployment checklist for a typical shared VPS (Nginx, PHP-FPM, Supervisor for queue workers, cron for scheduler) and an alternative for Laravel Forge/Vapor
- Run `php artisan test` and fix any failing tests; ensure test coverage exists for every module's critical path (auth, attendance marking, fee payment, result publishing)
```

---

## 10. Notes Specific to Your Workflow

Since you already work with Laravel/Blade and have done client-facing scoping work (e.g., your recent static-site quoting and the invoice PDF/`FRONTEND_URL` env work), a few practical tips for this build:
- Reuse the same `.env`/`FRONTEND_URL`-per-environment pattern for any report card/invoice PDFs that need absolute asset URLs (logo, signatures) — same brittleness risk as your earlier invoice template.
- If a client wants this as a sellable product across multiple schools, decide tenancy **before** writing migrations — it changes nearly every table.
- shadcn-vue is community-maintained (not the official shadcn, which is React-only) — pin versions carefully since the component APIs move faster than the React original.
