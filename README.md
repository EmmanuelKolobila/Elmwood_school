# Elmwood International School Management System & Parent Portal

A modern, secure, and mobile-first School Management System and Parent Portal custom-engineered for **Elmwood International School**.

Built with modern **PHP 8+**, **MySQL / MariaDB (PDO)**, **Bootstrap 5.3**, **JavaScript (Fetch API)**, **Chart.js**, **Leaflet.js**, **HTML5-QRCode**, and **QRCode.js**.

---

## Brand Identity & Design System

The system strictly adheres to the Elmwood International School visual identity:
- **Primary Background**: `#fafaea` (Warm ivory / soft cream surface)
- **Content Surfaces**: `#ffffff` (Cards, modals, forms, data tables)
- **Primary Forest Green**: `#5d7936` (Headings, primary buttons, sidebar active states, branding accents)
- **Secondary Sky Blue**: `#a3d9f9` (Highlight cards, selected pills, badges, secondary icons)

---

## School Structure & Academic Architecture

The application model reflects the complete school organization:

### 1. Early Years Foundation Stage (EYFS)
- **Little Tots** &mdash; Nickname: *Sprouts*
- **Pre Nursery** &mdash; Nickname: *Saplings*
- **Nursery 1** &mdash; Nickname: *Birch Grove*
- **Nursery 2** &mdash; Nickname: *Apple Blossom*
- **Reception** &mdash; Nickname: *Tulip Tree*

### 2. Primary Department
- **Key Stage 1 (KS1)**:
  - **Year 1** &mdash; Nickname: *Cedar*
  - **Year 2** &mdash; Nickname: *Maple*
- **Key Stage 2 (KS2)**:
  - **Year 3** &mdash; Nickname: *Oak*
  - **Year 4** &mdash; Nickname: *Aspen*
  - **Year 5** &mdash; Nickname: *Pine*
  - **Year 6** &mdash; Nickname: *Elm*

### 3. Special Education Needs (SEND)
- **AROA iCan Centre**: Dedicated inclusive education wing with individual sensory programs.

---

## Role-Based Access Control & Default Credentials

The system provides 9 distinct roles with granular permission levels. All demo accounts come pre-configured with active data:

| Role | Username | Password | Full Name / Title | Dashboard URL |
| :--- | :--- | :--- | :--- | :--- |
| **Super Administrator** | `admin` | `Admin@2026` | System Administrator | `/admin/dashboard` |
| **Head Teacher** | `headteacher` | `Head@2026` | Dr. Evelyn Namusoke | `/admin/dashboard` |
| **Class Teacher** | `teacher` | `Teacher@2026` | Mr. David Kigozi (Cedar Class) | `/teacher/dashboard` |
| **Parent / Guardian** | `parent` | `Parent@2026` | Robert & Mary Davis | `/parent/dashboard` |
| **Security Officer** | `security` | `Security@2026` | Officer Patrick Okello | `/security/scanner` |
| **Receptionist** | `reception` | `Reception@2026` | Grace Nambi | `/reception/dashboard` |

---

## Key Modules & Capabilities

### 1. Public School Website
- Responsive public website with subtle hover elevations, smooth 0.3s transitions, and mobile menu drawer.
- Sections: Home, About Us, Academic Departments, Admissions & Enrolment, School Calendar & Events, School Activities & Media Gallery, News & Notices, and Contact Form.
- All public content is dynamically connected to the CMS database.

### 2. Administration Dashboard
- School structure manager (Departments, Key Stages, Classes, Class Nicknames).
- Academic year & term calendar manager.
- Complete student registry with auto-generated student codes (e.g., `EIS/2026/001`), photo uploads, medical records, and sibling linking.
- Class promotion engine and status toggles (Active, Inactive, Transferred, Graduated).
- Parent directory with multi-child account linking.
- Staff & teacher allocation manager (subject assignments and class teacher designation).

### 3. Teacher Portal & Academic Management
- Class daily attendance register (Present, Late, Absent, Excused, Sick Bay) with quick "Mark All Present" button.
- Continuous assessment gradebook with automatic letter grade calculation and GPA weighting.
- Official Term Report Card generator with class teacher comments, head teacher approval workflow, and printable PDF format.
- Learning hub: homework assignment uploads and digital resource sharing.

### 4. Fee Management & Accounts (Manual / Offline)
- **Strictly Offline**: No automated online payment gateways. Managed manually by school cashier/bursar.
- Fee tariff catalog configurable per academic year, term, department, or class.
- Automated bulk term billing notices (e.g., `EIS-FN-2026-0001`).
- Manual payment recording: Bank Deposit Slip, Bank Wire Transfer, Cheque, Cash, POS, Mobile Money.
- Official payment receipt generation (e.g., `EIS-REC-2026-0001`) with printable PDF styling.
- Student fee ledgers tracking billed, paid, and outstanding balances.

### 5. QR Code Student Pickup Verification
- Parent registers trusted authorised pickup guardians with National ID, Passport, or Driving License details and photos.
- Parents generate secure, single-use pickup tokens (`EIS-PK-YYYYMMDD-HEX`) with sha256 cryptographic hashing and time-bounded validity.
- Mobile-first digital boarding pass with high-contrast scannable QR code (`qrcode.js`).
- Camera-based gate scanner terminal powered by `html5-qrcode` supporting smartphone rear/front cameras and manual code fallback.
- Web Audio API synthesized sound cues (two-tone chime for valid pass, low warning buzz for already-used/expired/revoked passes).
- Side-by-side gate visual verification card (Student photo vs. Authorised Guardian photo).
- Immutable security verification audit log with officer timestamps.

### 6. GPS Geofencing & Parent Arrival Notifications
- W3C Geolocation API live tracking on the Parent Portal (*"I Am On My Way"* button).
- Mathematical Haversine geofence calculation:
  - **1.0 km Approaching Radius**: Automatically flags `Parent Approaching Campus` and alerts teachers to prepare the child.
  - **120 m Campus Gate Geofence**: Automatically flags `Parent on Campus` and alerts gate officers.
- Interactive OpenStreetMap (Leaflet.js) settings in Admin to customize school GPS coordinates and geofence radii.
- Real-time dismissal alert banner on the Teacher Dashboard so teachers can help students pack their bags before reaching the gate.
- Built-in Geofence Arrival Simulator for instant desktop evaluation.

### 7. Communication & CMS
- Bulk broadcast messaging targeting *All Parents*, *Class Parents*, *All Teachers*, *All Staff*, or *Individual Parents*.
- Dispatched message log with recipient read receipts and percentage progress bars.
- School notice board manager with active date scheduling.
- Public website content manager (CMS) for updating hero headers, subtitles, and body text.
- School events calendar scheduler and photo gallery manager.
- Website contact inquiry inbox.

---

## Quick Start on XAMPP (Local Development)

1. Clone or copy this repository into your XAMPP web root:
   ```text
   C:\xampp\htdocs\1_ElmWood
   ```
2. Start **Apache** and **MySQL** in your XAMPP Control Panel.
3. Open phpMyAdmin (`http://localhost/phpmyadmin`).
4. Click **Import**, select `database/elmwood_school.sql`, and click **Go**.
5. Open your web browser and navigate to:
   ```text
   http://localhost/1_ElmWood/public/
   ```
6. Sign in with any of the demo accounts listed above.

---

## Detailed Documentation Guides

- [Local & Production Deployment Guide](file:///c:/xampp/htdocs/1_ElmWood/docs/DEPLOYMENT_GUIDE.md)
- [Complete School Operational User Manual](file:///c:/xampp/htdocs/1_ElmWood/docs/USER_MANUAL.md)

---
&copy; 2026 Elmwood International School. All Rights Reserved.
