# Studify – Student Attendance Tracker

Studify is a web-based attendance management application for academic institutions, built using PHP and MySQL. It automates attendance tracking, provides role-based dashboards for Admins, Faculty, and Students, and streamlines course and user management through an intuitive and modern interface.

---

## Features

- **Multi-user Login:**  
  Separate dashboards and workflows for Admin, Faculty, and Student roles.
- **Course Management:**  
  Admins can create courses and assign them to faculty members.
- **Faculty Operations:**  
  - Mark attendance for each course & date  
  - Manage enrolled students  
  - View attendance records and statistics  
- **Student Dashboard:**  
  - Secure login to check attendance records  
  - See attendance by course and percentage
- **Admin Operations:**  
  - View/manage all students, faculty, and courses  
  - Review pending faculty registrations  
  - Assign courses, approve requests
- **Simple, Responsive UI:**  
  Clean layouts, mobile-friendly design, and visual dashboards for all users.
- **Reporting:**  
  Real-time attendance statistics, lists, and easy course/student management.

---

## Screenshots

### Welcome and Role Selection
![Welcome](path/to/your/welcome-screenshot.jpg)

### Admin Dashboard
![Admin Dashboard](path/to/your/admin-dashboard.jpg)

### Faculty Dashboard & Attendance
![Faculty Dashboard](path/to/your/faculty-dashboard.jpg)
![Take Attendance](path/to/your/take-attendance.jpg)

### Student Dashboard
![Student Dashboard](path/to/your/student-dashboard.jpg)

### Assign Courses, Create Courses, Pending Requests
![Assign Courses](path/to/your/assign-courses.jpg)
![Create Courses](path/to/your/create-courses.jpg)
![Pending Faculty](path/to/your/pending-faculty.jpg)

*Replace the above paths with your actual screenshot filenames or folders.  
(You can remove/add screenshot sections as needed).*

---

## Project Structure

studify/
├── admin_panel1/
│ ├── css/
│ │ └── stylesheets, images
│ ├── faculty/ # Faculty features
│ │ ├── add_student.php
│ │ ├── attendance.php
│ │ └── ...
│ ├── student/ # Student dashboard, login
│ ├── admin.php
│ ├── login.php
│ ├── db_config.php
│ ├── profile.php
│ ├── courses.php
│ └── ...more php files...
├── college_attendance.sql # Sample database
├── studentattdb.sql # Legacy/alternative database file
├── README.md
└── (screenshots, if present)

text

---

## How to Run

### Requirements

- **XAMPP, WAMP, or any Apache server with PHP and MySQL**
- Web browser (Chrome, Firefox, etc.)

### Setup Steps

1. **Clone or Download this repository**:
    ```
    git clone https://github.com/YourUsername/studify-student-attendance-tracker.git
    ```
2. **Move the project folder to your web server root directory**  
   For XAMPP, place inside `htdocs` (e.g. `C:/xampp/htdocs/studify`)
3. **Import the database**:
    - Open PHPMyAdmin at `localhost/phpmyadmin`
    - Create a new database (e.g., `college_attendance`)
    - Import `college_attendance.sql` to this database
4. **Configure database connection**:
    - Edit `db_config.php` with your local MySQL username and password (default is root/blank for XAMPP)
5. **Run the app**:
    - Go to [http://localhost/studify/admin_panel1/](http://localhost/studify/admin_panel1/) in your browser
    - Use provided default accounts or register as needed

---

## Default Logins (for Demo)

- **Admin:**  
  Username: `admin` | Password: `admin123`
- **Faculty/Student:**  
  Register or use demo data from sample database

*Change these demo logins as per your project's setup.  
Remove if your app auto-generates accounts.*

---

## Customization & Deployment

- Update `db_config.php` and all config files with production credentials before real deployment.
- Secure admin/faculty registration for live usage.
- Update README images and features list as you improve the project.

---

## Credits

Developed by:  
**Hardik H S** – MCA Graduate, Web Developer, Full Stack Developer, Cybersecurity Enthusiast  
[LinkedIn](https://www.linkedin.com/in/hardikhs1705)

---

## License

This project is for educational and demonstration purposes.  
You are free to use, adapt, and extend the code for your own academic projects.

---

**Enjoy using Studify! If you like this project, star the repo or connect with me on LinkedIn.**