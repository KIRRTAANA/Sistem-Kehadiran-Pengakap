# e-Pengakap Attendance System (Sistem Kehadiran Unit Uniform Pengakap)

A web-based attendance and member management system developed for the Scout Uniform Unit at **SMK Clifford**. Built using the **Agile methodology**, this project replaces manual, paper-based logbooks with a centralized relational database to eliminate data redundancy, prevent record loss, and streamline administrative reporting.

---

## 🎯 Project Objectives
* **Digital Member Registration:** Register new Scout members with real-time Identity Card (IC) format validation (14-character upper/lower limit checks).
* **Activity Attendance Tracking:** Record and manage student attendance for co-curricular meetings and Scout activities (e.g., *Kawad Kaki*, *Ikatan*, *Bantu Mula*, *Buku Log*).
* **Automated Analytics & Reporting:** Generate real-time relational reports analyzing attendance by **gender**, **activity**, and **member commitment levels by position/role**.

---

## 👥 Target Users & Roles
* **System Admin (`Penyelaras`):** Manages overall system records, user accounts, bulk CSV imports, and full analytical reports.
* **Club Advisors / Committee Users (`Guru Penasihat` & Student Committee):** Registers members, records activity attendance, and searches/filters attendance lists.

---

## ✨ Key Features
* **Role-Based Authentication:** Separate secure login portals for Scout Members/Committee, Club Advisors (*Guru Penasihat*), and System Admins (*Pentadbir Sistem*).
* **Input Validation:** Built-in boundary testing (Upper and Lower Limit alerts) to ensure accurate 14-character IC number entries.
* **Bulk Data Import:** CSV file upload module allowing administrators to batch-import user/teacher records directly into MySQL.
* **Dynamic Search & Filter:** Instant search functionality to filter attendance records by **student name** or **class/form (*Tingkatan*)**.
* **Relational Reporting (`INNER JOIN`):**
  * *Statistik Jantina:* Total attendance breakdown by gender.
  * *Statistik Aktiviti:* Participant count per Scout activity.
  * *Analisis Komitmen Mengikut Jawatan:* Attendance frequency and active commitment status across committee roles (*Pengerusi, Setiausaha, Bendahari, AJK, Ahli Biasa*).

---

## 🛠️ Tech Stack & Database Schema
* **Frontend:** HTML, CSS, JavaScript
* **Backend:** PHP
* **Database:** MySQL (hosted locally via XAMPP)

### Database Tables (`pengakap`)
1. `penyelaras` — Stores system administrator credentials (`id_penyelaras`, `nama`, `email`, `password`).
2. `pengguna` — Stores registered advisors/users (`id_pengguna`, `nama`, `alamat`, `no_telefon`, `email`, `password`, `id_penyelaras`).
3. `kemasukkan` — Stores student attendance and activity logs (`id_kemasukan`, `murid`, `ic`, `tingkatan`, `aktiviti`, `tarikh`, `jawatan`, `jantina`, `asrama`, `id_pengguna`).

---

## 🚀 Local Setup (XAMPP)
1. Clone or download this repository and place the `pengakapdb` folder inside your XAMPP `htdocs` directory (`C:\xampp\htdocs\pengakapdb`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open **phpMyAdmin**, create a database named `pengakap`, and import the provided `daftar.sql` file.
4. Open your browser and navigate to:
   ```text
   http://localhost/pengakapdb/index.php
   ```

---

## 📋 Project Credits
* **Author:** Kirrtaana A/P Ganesan (MC2517120569 | K1T2)
* **Course:** Database 2 (CD125) — Semester 2, 2025/2026
* **Institution:** Kolej Matrikulasi Perak
* **Lecturer:** Hazrra Binti Abdul Malek
