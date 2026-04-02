# Smart Leave and Attendance Calculator System

## Overview
The Smart Leave and Attendance Calculator System is a web-based application developed to help students manage their attendance and leave applications efficiently. The system calculates subject-wise and overall attendance, predicts the impact of leave on attendance, and categorizes leave requests based on a scoring algorithm.

This project is developed using HTML, CSS, JavaScript, PHP, and MySQL and runs on a local server using XAMPP.

---

## Features
- Student Registration and Login System
- Subject-wise Attendance Tracking
- Overall Attendance Calculation
- Leave Application System
- Leave Scoring Algorithm (Approved / Conditional / Absent)
- Attendance Prediction (Warning if attendance < 75%)
- File Upload for Leave Proof
- Leave History Tracking
- Dashboard with Attendance Summary
- Full Attendance Record Page

---

## Technologies Used
| Technology | Purpose |
|------------|---------|
| HTML | Structure of web pages |
| CSS | Styling and layout |
| JavaScript | Calculations and prediction |
| PHP | Backend logic |
| MySQL | Database |
| XAMPP | Local server |

---

## Database Tables
The system uses three main tables:

1. **students**
   - student_id
   - name
   - password
   - department
   - semester

2. **attendance**
   - student_id
   - subject
   - total_classes
   - classes_attended

3. **leave_applications**
   - leave_id
   - student_id
   - subject
   - leave_days
   - reason_type
   - urgency
   - proof
   - proof_file
   - score
   - status

---

## Leave Scoring Algorithm
The leave decision is based on a scoring system:

| Condition | Score |
|-----------|------|
| Medical | 4 |
| Family | 3 |
| Personal | 2 |
| Urgency High | 3 |
| Urgency Medium | 2 |
| Urgency Low | 1 |
| Proof Available | 2 |

**Decision:**
- Score ≥ 8 → Approved
- Score 5–7 → Conditional (Professor Decision)
- Score < 5 → Absent

---

## Attendance Prediction Formula
New Total Classes = Total Classes + Leave Days
New Attendance % = (Classes Attended / New Total Classes) × 100

If attendance falls below **75%**, the system shows a warning.

---

## How to Run the Project
1. Install **XAMPP**.
2. Copy the project folder into:

C:\xampp\htdocs\

3. Start **Apache** and **MySQL** from XAMPP Control Panel.
4. Open phpMyAdmin and create a database (e.g., `attendance_system`).
5. Import the SQL file into the database.
6. Open a browser and go to:

http://localhost/smart-attendance-system

7. Register a new student account and login.

---

## Project Modules
- Login Module
- Registration Module
- Dashboard Module
- Attendance Record Module
- Leave Application Module
- Leave Decision Module
- Leave History Module
- Attendance Prediction Module

---

## Future Improvements
- Admin panel for teachers
- Email notifications
- Attendance charts and graphs
- Mobile application
- Biometric attendance integration

---

## Authors
**Name:** Ashmit Pradhan, Jestin Jaison, Bhabadeep Behera, Anjani Kumar   
**Course:** Web Technology   
**Institution:** XIM University  

---

## License
This project is for educational purposes only.
