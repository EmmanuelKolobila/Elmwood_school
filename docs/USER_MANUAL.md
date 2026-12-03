# Elmwood International School Management System
# Official User & Operational Manual

Welcome to the **Elmwood International School Management System & Parent Portal**. This comprehensive operational guide walks all stakeholders &mdash; Administrators, Head Teachers, Teachers, Parents, Security Officers, and Receptionists &mdash; through every feature and workflow in the application.

---

## Table of Contents
1. [System Overview & Design Philosophy](#1-system-overview--design-philosophy)
2. [Role Directory & Access Credentials](#2-role-directory--access-credentials)
3. [Super Administrator Operational Manual](#3-super-administrator-operational-manual)
   - [3.1 Structure & Department Management](#31-structure--department-management)
   - [3.2 Academic Calendar & Term Control](#32-academic-calendar--term-control)
   - [3.3 Student Enrolment & Profiles](#33-student-enrolment--profiles)
   - [3.4 Parent Directory & Multi-Child Linking](#34-parent-directory--multi-child-linking)
   - [3.5 Staff Allocation & Teacher Assignments](#35-staff-allocation--teacher-assignments)
   - [3.6 Fee Structure & Manual Billing Notices](#36-fee-structure--manual-billing-notices)
   - [3.7 Manual Payment Recording & Receipts](#37-manual-payment-recording--receipts)
   - [3.8 Pickup Security & GPS Geofence Configuration](#38-pickup-security--gps-geofence-configuration)
   - [3.9 Communication Broadcasts & Public CMS](#39-communication-broadcasts--public-cms)
4. [Head Teacher Operational Manual](#4-head-teacher-operational-manual)
   - [4.1 Academic Oversight & Cross-Department KPIs](#41-academic-oversight--cross-department-kpis)
   - [4.2 Assessment Approval & Report Card Publishing](#42-assessment-approval--report-card-publishing)
   - [4.3 Staff Attendance & Teaching Allocations](#43-staff-attendance--teaching-allocations)
5. [Class & Subject Teacher Operational Manual](#5-class--subject-teacher-operational-manual)
   - [5.1 Daily Attendance Register](#51-daily-attendance-register)
   - [5.2 Assessment Markbook & Grade Calculations](#52-assessment-markbook--grade-calculations)
   - [5.3 Term Report Card Generation](#53-term-report-card-generation)
   - [5.4 Homework & Digital Resource Uploads](#54-homework--digital-resource-uploads)
   - [5.5 Classroom Dismissal Radar Alerts](#55-classroom-dismissal-radar-alerts)
6. [Parent & Guardian Portal Manual](#6-parent--guardian-portal-manual)
   - [6.1 Mobile Dashboard & Multi-Child Switcher](#61-mobile-dashboard--multi-child-switcher)
   - [6.2 Term Report Cards & Academic Progress](#62-term-report-cards--academic-progress)
   - [6.3 Fee Invoices & Payment Receipts](#63-fee-invoices--payment-receipts)
   - [6.4 Authorised Pickup Guardians Management](#64-authorised-pickup-guardians-management)
   - [6.5 Generating Single-Use QR Pickup Passes](#65-generating-single-use-qr-pickup-passes)
   - [6.6 GPS Arrival Tracking (*"I Am On My Way"* & Testing Simulator)](#66-gps-arrival-tracking-i-am-on-my-way--testing-simulator)
7. [Security Officer Gate Terminal Manual](#7-security-officer-gate-terminal-manual)
   - [7.1 Gate Scanner Terminal Layout](#71-gate-scanner-terminal-layout)
   - [7.2 Scanning QR Codes via Smartphone / Tablet Camera](#72-scanning-qr-codes-via-smartphone--tablet-camera)
   - [7.3 Manual Token Fallback](#73-manual-token-fallback)
   - [7.4 Side-by-Side Visual Biometric Verification](#74-side-by-side-visual-biometric-verification)
   - [7.5 Web Audio Sound Cues](#75-web-audio-sound-cues)
   - [7.6 Real-Time Radar: Approaching Parents List](#76-real-time-radar-approaching-parents-list)
   - [7.7 Immutable Verification Audit Log](#77-immutable-verification-audit-log)
8. [Receptionist & Front Desk Manual](#8-receptionist--front-desk-manual)
   - [8.1 Front Desk Visitors & Inquiries Inbox](#81-front-desk-visitors--inquiries-inbox)
   - [8.2 Assisting Parents with Pickup Passes](#82-assisting-parents-with-pickup-passes)
9. [Frequently Asked Questions (FAQ)](#9-frequently-asked-questions-faq)

---

## 1. System Overview & Design Philosophy

The **Elmwood International School System** provides an integrated administrative backbone, digital classroom interface, security gate verification hub, and parent mobile portal.

### Visual Design System
The entire application is custom-styled with the school's brand identity:
- **`#fafaea`** &mdash; Primary background (warm cream/ivory).
- **`#ffffff`** &mdash; Content cards, modals, tables, and form inputs.
- **`#5d7936`** &mdash; Forest Green primary brand color for action buttons, headers, and active states.
- **`#a3d9f9`** &mdash; Sky Blue accent color for status badges, highlights, and icons.

### Department & Class Organization
The school comprises four distinct divisions:
1. **Early Years Foundation Stage (EYFS)**:
   - Little Tots (*Sprouts*)
   - Pre Nursery (*Saplings*)
   - Nursery 1 (*Birch Grove*)
   - Nursery 2 (*Apple Blossom*)
   - Reception (*Tulip Tree*)
2. **Primary Key Stage 1 (KS1)**:
   - Year 1 (*Cedar*)
   - Year 2 (*Maple*)
3. **Primary Key Stage 2 (KS2)**:
   - Year 3 (*Oak*)
   - Year 4 (*Aspen*)
   - Year 5 (*Pine*)
   - Year 6 (*Elm*)
4. **SEND (Special Education Needs & Disabilities)**:
   - **AROA iCan Centre**: Individualized multi-sensory support wing.

---

## 2. Role Directory & Access Credentials

To test or operate any role, navigate to `/login` and sign in:

| Role | Username | Password | Operational Scope |
| :--- | :--- | :--- | :--- |
| **Super Administrator** | `admin` | `Admin@2026` | Full administrative, structural, financial, and CMS control |
| **Head Teacher** | `headteacher` | `Head@2026` | Academic governance, report card approval, staff monitoring |
| **Class Teacher** | `teacher` | `Teacher@2026` | Attendance register, gradebook, reports, dismissal alerts |
| **Parent / Guardian** | `parent` | `Parent@2026` | Multi-child academics, fee ledgers, QR pickup pass, GPS ETA |
| **Security Officer** | `security` | `Security@2026` | Camera gate scanning, guardian verification, arrival radar |
| **Receptionist** | `reception` | `Reception@2026` | Front-desk visitor register, website inquiry inbox |

---

## 3. Super Administrator Operational Manual

The Super Administrator has unrestricted access across all school operations.

### 3.1 Structure & Department Management
1. Navigate to **School Structure** from the main navigation sidebar.
2. View existing departments (EYFS, KS1, KS2, SEND).
3. **Add or Edit Classes**: Each class can be assigned an official name (e.g. *Year 1*), a beloved class nickname (e.g. *Cedar*), an assigned classroom location, and student capacity.

### 3.2 Academic Calendar & Term Control
1. Navigate to **Academic Calendar**.
2. Create Academic Years (e.g. *2025/2026*).
3. Add Terms (Term 1, Term 2, Term 3) with start and end dates.
4. **Active Term Toggle**: Click **Set as Current Term** to activate a term. All daily attendance records, fee billing notices, and report cards automatically link to the designated current term.

### 3.3 Student Enrolment & Profiles
1. Navigate to **Students > All Students**.
2. Click **+ Enrol New Student**.
3. Fill in:
   - First Name, Last Name, Date of Birth, Gender, Blood Group.
   - Admission Date and Student Code (auto-generated e.g. `EIS/2026/042`).
   - Assigned Class and Department.
   - Medical Profile: Allergies, chronic conditions, emergency medical contacts.
   - Upload Passport Photo (automatically stored in `public/uploads/students/`).
4. **Promotion Engine**: At the end of the academic year, use the **Promote Students** tool to move classes forward in bulk (e.g. Cedar &rarr; Maple, Oak &rarr; Aspen) or mark students as *Graduated*.

### 3.4 Parent Directory & Multi-Child Linking
1. Navigate to **Parents > Parent Directory**.
2. Click **+ Add Parent / Guardian**.
3. Create the user account with email, phone, and relationship (Father, Mother, Legal Guardian).
4. **Link Children**: In the parent profile, click **Link Child** and select one or more students. A single parent login can seamlessly oversee multiple siblings across different classes.

### 3.5 Staff Allocation & Teacher Assignments
1. Navigate to **Staff Directory**.
2. Assign staff members to their respective roles: Class Teacher, Subject Teacher, Security Officer, or Receptionist.
3. For Class Teachers, designate their primary class so that attendance and student dismissal alerts route directly to their dashboard.

### 3.6 Fee Structure & Manual Billing Notices
*Elmwood strictly adheres to an offline/manual financial management workflow. No third-party online payment gateways are integrated.*
1. Navigate to **Fee Management > Fee Structures**.
2. Define standard fee tariffs per department/class for the active term (e.g. Tuition Fee, Meals, Transport, Swimming/Sports, Sensory Room fee).
3. Click **Generate Term Fee Notices**: The system automatically generates serialized billing notices (e.g. `EIS-FN-2026-0001`) for each active student, displaying detailed breakdowns and bank deposit instructions.

### 3.7 Manual Payment Recording & Receipts
1. Navigate to **Fee Management > Record Payment**.
2. Search for the student by name or code.
3. Enter:
   - Payment Date and Amount Paid.
   - Payment Method: **Bank Deposit Slip**, **Bank Wire Transfer**, **Cheque**, **Cash at Bursar**, **POS Terminal**, or **Mobile Money Teller Ref**.
   - Reference Number (e.g., Bank slip number `BNK-98231` or Cheque `#004812`).
   - Cashier Notes.
4. Click **Save & Generate Official Receipt**:
   - The system records the ledger transaction.
   - An official serialized receipt (`EIS-REC-2026-0001`) is generated instantly with printable PDF formatting and stamp space.

### 3.8 Pickup Security & GPS Geofence Configuration
1. Navigate to **Pickup Security > Settings & Geofence** (`/admin/pickup/settings`).
2. An interactive **Leaflet.js OpenStreetMap** interface displays:
   - **Campus Center Pin**: Drag the pin or enter coordinates (`0.34759600, 32.58252000`).
   - **1,000m Approaching Circle**: Blue perimeter triggering the *Parent Approaching* status and classroom dismissal alerts.
   - **120m Gate Geofence Circle**: Green perimeter triggering the *Parent on Campus* status and gate scanner radar alerts.
3. Click **Save Coordinates & Radii** to apply live updates immediately.

### 3.9 Communication Broadcasts & Public CMS
1. **Broadcast Messages**: Navigate to **Communication > Send Broadcast**. Select audience (*All Parents*, *Cedar Class Parents*, *All Staff*) and send notices with instant delivery tracking.
2. **Public CMS**: Navigate to **Website CMS > Page Editor**. Update public website hero headlines, subtitles, about us text, school calendar events, and photo gallery uploads without touching HTML code.

---

## 4. Head Teacher Operational Manual

The Head Teacher maintains academic leadership, quality assurance, and pastoral oversight.

### 4.1 Academic Oversight & Cross-Department KPIs
1. Log in with `headteacher` / `Head@2026`.
2. View the Head Teacher Dashboard displaying:
   - Total Enrolment across EYFS, Primary KS1, Primary KS2, and AROA iCan Centre.
   - Daily School-Wide Attendance percentages.
   - Academic GPA distribution charts.

### 4.2 Assessment Approval & Report Card Publishing
1. Navigate to **Academic Reports > Report Card Review**.
2. Filter by Class (e.g. *Oak Class - Year 3*).
3. Review Class Teacher comments and subject marks.
4. Add the official **Head Teacher Remarks** (e.g. *"An exemplary term of academic and creative growth. Well done!"*).
5. Click **Approve & Publish**:
   - The status switches from `Draft` to `Published`.
   - Parents immediately gain access to download/print the official Report Card with Elmwood branding and crest.

---

## 5. Class & Subject Teacher Operational Manual

Teachers use the portal directly in the classroom for morning registers, markbooks, and dismissal alerts.

### 5.1 Daily Attendance Register
1. Log in with `teacher` / `Teacher@2026`.
2. From the teacher dashboard, click **Take Attendance**.
3. Select your class and today's date.
4. Click **Mark All Present** to quickly set everyone to *Present*.
5. Adjust any individual students to **Late**, **Absent**, **Excused**, or **Sick Bay** (with optional notes).
6. Click **Save Attendance Register**.

### 5.2 Assessment Markbook & Grade Calculations
1. Navigate to **Assessments > Gradebook**.
2. Select your Subject (e.g. *Mathematics, English, Science, Creative Arts*) and Assessment Type (*Quiz, Project, Mid-Term Exam, End-of-Term Exam*).
3. Enter raw scores (e.g. out of 100).
4. The system automatically computes:
   - Percentage score.
   - British Curriculum Letter Grade (A*, A, B, C, D, E, F).
   - GPA Weighting and Rank in Class.

### 5.3 Term Report Card Generation
1. Navigate to **Report Cards**.
2. Select your student and enter:
   - General Class Teacher Remarks.
   - Social, Emotional & Physical Development Ratings (1 to 5 stars).
   - Effort & Conduct remarks.
3. Click **Submit to Head Teacher for Approval**.

### 5.4 Homework & Digital Resource Uploads
1. Navigate to **Homework & Resources**.
2. Click **+ Add Assignment**.
3. Enter Title, Instructions, Due Date, and attach worksheet files (PDF, DOCX, Images).
4. Parents and students can immediately view the assignment on their portal.

### 5.5 Classroom Dismissal Radar Alerts
1. When dismissal time arrives, keep the **Teacher Dashboard** open on your classroom screen or tablet.
2. As parents trigger their GPS on their way to school:
   - When a parent crosses the **1,000 meter approaching perimeter**, a prominent alert banner appears on your dashboard:
     > **Parent Approaching Alert**: Robert Davis is 850m away approaching campus. Please have **Liam Davis (Cedar Class)** pack his backpack and proceed to the dismissal area.
3. This eliminates chaotic loudspeaker paging and ensures children are packed and ready at the gate.

---

## 6. Parent & Guardian Portal Manual

Designed as a mobile-first Progressive Web App (PWA) experience, parents can access the portal from any smartphone, tablet, or desktop browser.

### 6.1 Mobile Dashboard & Multi-Child Switcher
1. Log in with `parent` / `Parent@2026`.
2. The dashboard displays:
   - Active Child Selector (tap between siblings to switch profiles).
   - Recent Attendance Rate (%) and Today's Status.
   - Current Term Fee Balance and Quick Links.
   - Active School Notices.

### 6.2 Term Report Cards & Academic Progress
1. Tap **Academic Reports** from the bottom navigation or sidebar.
2. Select the Term (e.g. *2025/2026 Term 1* or *Term 2*).
3. View subject breakdown, teacher comments, and GPA.
4. Tap **Print / Download PDF Report Card** to save or print the official document.

### 6.3 Fee Invoices & Payment Receipts
1. Tap **Fee Accounts**.
2. View total billed, total paid, and outstanding balance.
3. View or print official payment receipts (`EIS-REC-2026-0001`).
4. Read school bank account details for wire transfers or teller deposits.

### 6.4 Authorised Pickup Guardians Management
1. Tap **Pickup Security > Authorised Persons** (`/parent/pickup/persons`).
2. Parents can register trusted individuals permitted to collect their child:
   - Full Name, Relationship (e.g. *Aunt, Driver, Grandfather, Nanny*).
   - Phone Number.
   - National Identification Number (NIN) or Passport Number.
   - Upload Guardian Photo (used by gate security officers to visually verify identity).

### 6.5 Generating Single-Use QR Pickup Passes
To authorize a child's collection at dismissal:
1. Tap **Generate Pickup Pass** (`/parent/pickup`).
2. Select the child to collect.
3. Select who is collecting:
   - **I will pick up my child myself** (uses parent's own credentials), OR
   - **Select an Authorised Person** (e.g. Driver or Nanny).
4. Select Pass Validity Date & Window (e.g. Today 3:00 PM - 5:30 PM).
5. Tap **Generate Secure Pickup Pass**:
   - An encrypted single-use pass is created with a unique token (`EIS-PK-20260330-A1B2C3`).
   - A high-density digital boarding pass is displayed with a scannable QR code.
   - The pass can be displayed on your phone screen or shared with your driver via WhatsApp/SMS.

### 6.6 GPS Arrival Tracking (*"I Am On My Way"* & Testing Simulator)
1. On the digital pass page (`/parent/pickup/pass`), scroll to the **Campus Arrival & GPS Tracking** section.
2. Tap **"I Am On My Way to Campus"**:
   - The browser requests permission to access your device's GPS.
   - Tap **Allow**.
   - Your smartphone automatically transmits periodic high-accuracy coordinate pings via W3C Geolocation.
   - When you reach within **1,000 meters**, the school marks your status as `Approaching Campus` and notifies your child's teacher.
   - When you reach the gate (**120 meters**), your status changes to `Arrived at Campus`.
3. **Quick Geofence Testing Simulator**:
   - For desktop testing or evaluation without physical travel, three instant simulator buttons are provided:
     - `Simulate 3.5 km Away` &rarr; Status: *Parent On The Way*.
     - `Simulate 800m Approaching` &rarr; Status: *Approaching Campus (Teacher Alert Fired)*.
     - `Simulate 50m At Gate` &rarr; Status: *At Campus Gate (Security Radar Fired)*.

---

## 7. Security Officer Gate Terminal Manual

The Gate Security Terminal is specifically optimized for high-throughput, outdoor tablet or smartphone operation at the school entrance.

### 7.1 Gate Scanner Terminal Layout
1. Log in with `security` / `Security@2026`.
2. The system automatically launches the **Gate Scanner Terminal** (`/security/scanner`).
3. The interface features high-contrast cards, large touch targets, live radar status, and camera viewfinder.

### 7.2 Scanning QR Codes via Smartphone / Tablet Camera
1. Tap **Start Camera Scanner**.
2. Point the device camera at the parent or driver's digital boarding pass QR code.
3. The camera recognizes the token in milliseconds.

### 7.3 Manual Token Fallback
If the parent's phone screen is cracked or camera scan is obstructed:
1. Type or paste the 16-character alphanumeric pass code (e.g. `EIS-PK-20260330-A1B2C3`) into the **Manual Token Input** box.
2. Click **Verify Pass**.

### 7.4 Side-by-Side Visual Biometric Verification
Once scanned, a modal pops up displaying:
- **Left Column**: Student Photo, Name, Class (*e.g. Liam Davis - Cedar Class*), and Student Code.
- **Right Column**: Collector Photo, Name, Relationship, Phone, and National ID Number.
- Officer verifies that the live person standing at the gate matches the verified photo and National ID.

### 7.5 Web Audio Sound Cues
The terminal provides instant audio feedback:
- **Success Chime** (Two-tone ascending chord): Valid, active pass confirmed.
- **Warning Buzz** (Low-pitch warning buzz): Invalid, expired, already-used, or revoked token.

### 7.6 Real-Time Radar: Approaching Parents List
The top right panel displays the **Live Radar**:
- Automatically lists parents currently within 1.0 km approaching radius.
- Shows student name, class, driver name, and current distance (e.g. *Liam Davis - 780m away*).

### 7.7 Immutable Verification Audit Log
1. Click **Confirm Student Handover**:
   - The token status is permanently updated to `used`. Single-use tokens cannot be scanned again.
   - An immutable record is created storing: Officer ID, Student ID, Collector ID, Date/Time Stamp, and Gate Location.
2. View the full audit trail anytime at **Security > Audit Trail** (`/security/audit`).

---

## 8. Receptionist & Front Desk Manual

Receptionists manage campus visitors and assist parents with queries.

### 8.1 Front Desk Visitors & Inquiries Inbox
1. Log in with `reception` / `Reception@2026`.
2. View the **Website Inquiries Inbox** to reply to prospective parents who submitted admission questions through the public website.
3. Register on-campus visitors and log daily visitor passes.

### 8.2 Assisting Parents with Pickup Passes
1. If an elderly grandparent or guardian arrives without a smartphone:
   - The receptionist can search for the student in the Parent Directory.
   - Confirm phone authorization with the registered parent.
   - Issue an emergency printed QR pickup pass on the spot.

---

## 9. Frequently Asked Questions (FAQ)

### Q1: Can a single parent account manage multiple children in different classes?
**Yes.** The system natively supports family linking. On the Parent Portal, a child switcher dropdown is available at the top of the screen. Switching children updates all grades, attendance, fees, and pickup passes instantly.

### Q2: Can a pickup pass be reused the next day?
**No.** All pickup tokens are strictly single-use and time-bounded. Once Officer Patrick Okello scans the pass at the gate and clicks *"Confirm Student Handover"*, the token becomes permanently marked as `used`. Any subsequent scan attempt sounds the warning buzzer and alerts the guard.

### Q3: Why doesn't the fee module have a "Pay with Credit Card" or "Stripe" button?
Elmwood International School strictly mandates offline/manual fee accounting. School policy requires official bank deposit slips, wire transfers, or direct bursar cash/cheque settlements. Cashiers record payments against verified bank statements, maintaining airtight reconciliation without transaction processing surcharges.

### Q4: Does the GPS feature track parents when they are not going to school?
**No.** The W3C Geolocation API is strictly opt-in and only activates when the parent explicitly taps *"I Am On My Way to Campus"*. The session automatically terminates once the child is picked up or the pass expires.

---
&copy; 2026 Elmwood International School. All Rights Reserved.
