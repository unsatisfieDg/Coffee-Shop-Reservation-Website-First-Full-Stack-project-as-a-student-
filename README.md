# Daddy D's Coffee Shop - Reservation Website

This is a full-stack website for a coffee shop that allows users to book tables. It features user accounts, a reservation system, and a responsive design. I built this as my first full-stack project while I was a student.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

## Features

### User Accounts
- **Registration**: Users can create an account with their name and contact details. Passwords are hashed for security.
- **Login**: A secure system that manages user sessions once they are logged in.
- **Security**: Includes measures to prevent common issues like SQL injection and session hijacking.

### Reservation System
- **Table Options**: Users can choose from different types of tables, such as study tables for individuals or larger tables for groups.
- **Booking Process**: Allows users to select a date and time, specify the number of guests, and provide their contact information.
- **Availability**: Users can see which tables are available in real-time.

### Design and Layout
- **Responsive Interface**: The site is designed to work on various devices, including mobile phones, tablets, and laptops.
- **User Interface**: Uses a clean design with simple animations and a slider to preview the different table options.

## Technical Details

### Frontend
- **HTML5** and **CSS3** for the structure and styling.
- **JavaScript** for interactive elements like the table slider and mobile menu.
- **Font Awesome** for basic icons.

### Backend
- **PHP 8** for handling the server-side logic and database connections.
- **MySQL** for storing user and reservation data.
- **Sessions** to keep users logged in as they browse the site.

## Installation and Setup

### Prerequisites
- A local server environment like XAMPP (which includes PHP and MySQL).
- A web browser.

### Setup Steps
1. **Clone the Repository**:
   ```bash
   git clone https://github.com/unsatisfieDg/Coffee-Shop-Reservation-Website-First-Full-Stack-project-as-a-student-.git
   ```
2. **Move Files**: Place the project files in your server's root directory (e.g., `htdocs` for XAMPP).
3. **Database Setup**:
   - Start Apache and MySQL in your server control panel.
   - Open phpMyAdmin and create a new database named `coffee_shop`.
   - Create the necessary tables (`account` and `contact`) using the SQL structure provided in the documentation.
4. **Access the Site**: Open your browser and go to `http://localhost/integrative2/dashboard.php`.

## Usage
1. **Create an Account**: Go to the login page and sign up with your details.
2. **Book a Table**: Once logged in, go to the reservation section, pick a table, and fill out the booking form.

## Learning Outcomes
This project helped me understand the fundamentals of full-stack development, including:
- How to connect a frontend to a database.
- Managing user authentication and session security.
- Designing responsive layouts that work on mobile devices.
- Using SQL for data management.

## Future Improvements
- Adding an admin panel to manage all bookings.
- Implementing email confirmations for successful reservations.
- Adding the ability for users to reset their passwords or update their profiles.

## Team
- Danie Sapdaan (Team Leader)
- Job Ballocanag
- Alexis John Cabael
- Russel James Rapisura

## Contact
- Location: Vigan City, Ilocos Sur
- Hours: 7:00 AM - 10:00 PM

---
**Thank you for checking out our project.**
