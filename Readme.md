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
![index](https://github.com/user-attachments/assets/32733cc1-1c58-4443-a36b-918a68ad96a5)


### Admin Panel
![admin1](https://github.com/user-attachments/assets/3a311762-42e1-4f9a-9c10-7fd27dff1eb9)
![admin2](https://github.com/user-attachments/assets/716e4a24-1626-4af9-a2a1-5ff9e19f06ae)
![admin3](https://github.com/user-attachments/assets/e9413ff2-43f5-43b8-98e6-ededf6261e17)
![admin4](https://github.com/user-attachments/assets/9286e521-49ce-453c-b507-54aa62edfdcf)
![admin5](https://github.com/user-attachments/assets/905c0b71-6f66-4a88-8746-fe0b15298580)
![admin6](https://github.com/user-attachments/assets/f3ffe976-5770-4f61-b410-93106b602ae3)



### Faculty Panel
![faculty1](https://github.com/user-attachments/assets/6347a089-9fa3-4568-9e49-3fdb6bca82aa)
![faculty2](https://github.com/user-attachments/assets/967abf82-3dd5-4a34-ad46-02b2fb497e73)
![faculty3](https://github.com/user-attachments/assets/2fcd6b5c-c5cd-496e-ae65-88d726c2ae5c)
![faculty4](https://github.com/user-attachments/assets/9f1a0527-c42a-4f83-a1ca-2adf3acdcece)
![faculty5](https://github.com/user-attachments/assets/3378e3c4-907b-4085-8628-c439d8a93be7)



### Student Panel
![student1](https://github.com/user-attachments/assets/ad7f9ccb-94cc-47e9-9741-514b1ed962eb)
![student2](https://github.com/user-attachments/assets/f0e697f5-6759-465c-8fb5-de32699cb7a5)




## Project Structure

<pre>
admin_panel1/              # Main admin and core app files
│
├── css/                   # Stylesheets and images
│
├── faculty/               # Faculty module
│   ├── add_student.php         # Add new student
│   ├── attendance.php          # Take attendance
│   ├── dashboard.php           # Faculty dashboard
│   ├── login.php               # Faculty login
│   ├── logout.php              # Faculty logout
│   └── register.php            # Faculty register
│
├── student/               # Student module
│   ├── dashboard.php           # Student dashboard
│   ├── login.php               # Student login
│   └── logout.php              # Student logout
│
├── admin.php              # Admin logic
├── login.php              # Admin/faculty login
├── logout.php             # Admin/faculty logout
├── db_config.php          # Database config
├── pending_faculty.php    # Manage faculty requests
├── profile.php            # Profile management
├── courses.php            # Course management
├── ...more PHP files
│
college_attendance.sql     # Main database schema and sample data
studentattdb.sql           # Legacy/alternate database file
README.md                  # Project documentation
(screenshots, if present)

</pre>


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
