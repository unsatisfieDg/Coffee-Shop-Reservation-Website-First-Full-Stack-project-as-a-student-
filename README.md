# ☕ Daddy D's Coffee Shop - Reservation Website

A full-stack coffee shop reservation website featuring user authentication, table booking system, and responsive design. This is my first full-stack project as a student!

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

## ✨ Features

### 🔐 User Authentication
- **Secure Signup System**
  - Password hashing using `password_hash()`
  - Username encryption using SHA-256
  - Input validation and sanitization
  - SQL injection prevention with prepared statements

- **Login System**
  - Session management
  - Password verification
  - Session fixation prevention
  - Secure session regeneration

### 📅 Table Reservation System
- **3 Table Types:**
  - Study Table - Perfect for individual work
  - Meeting Table - Ideal for group discussions
  - Group Table - Great for larger gatherings

- **Reservation Features:**
  - Date and time selection
  - Guest count specification
  - Customer contact information
  - Real-time availability

### 📱 Fully Responsive Design
Optimized for all devices:
- 📱 **Mobile:** iPhone SE to iPhone 16 Pro Max (320px - 430px)
- 📱 **Tablets:** iPad Mini, iPad Air (768px - 1024px)
- 💻 **Laptops:** Standard laptops (1024px - 1439px)
- 🖥️ **Desktops:** Large monitors (1440px+)
- 🔄 **Landscape Mode:** Special optimization for horizontal viewing

### 🎨 Modern UI/UX
- Clean and elegant design
- Smooth animations and transitions
- Interactive slider for table preview
- Modal-based login/signup forms
- Sticky navigation header
- Mobile-friendly hamburger menu

## 🛠️ Tech Stack

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Custom styling with CSS variables
- **JavaScript (ES6+)** - Interactive functionality
- **Font Awesome** - Icons

### Backend
- **PHP 8.x** - Server-side logic
- **MySQL** - Database management
- **Session Management** - User state handling

### Security Features
- ✅ Prepared statements (SQL injection prevention)
- ✅ Password hashing (bcrypt)
- ✅ Input sanitization and validation
- ✅ Session security (fixation prevention)
- ✅ CSRF protection ready
- ✅ Generic error messages (information disclosure prevention)

## 📁 Project Structure

```
integrative2/
├── assets/
│   ├── css/
│   │   ├── style.css          # Main stylesheet with responsive design
│   │   └── style2.css         # Additional form styles
│   ├── images/                # Coffee shop images and icons
│   └── js/
│       └── script.js          # Client-side JavaScript
├── dashboard.php              # Main landing page
├── login.php                  # Login handler
├── logout.php                 # Logout handler
├── signup.php                 # User registration handler
├── table.php                  # Reservation handler
├── .gitignore                 # Git ignore file
└── README.md                  # Project documentation
```

## 🚀 Installation & Setup

### Prerequisites
- XAMPP (or similar local server with PHP and MySQL)
- Web browser (Chrome, Firefox, Edge, Safari)
- Git (for cloning)

### Step 1: Clone the Repository
```bash
git clone https://github.com/YOUR_USERNAME/Coffee-Shop-Reservation-Website-First-Full-Stack-project-as-a-student-.git
cd Coffee-Shop-Reservation-Website-First-Full-Stack-project-as-a-student-
```

### Step 2: Move to XAMPP Directory
```bash
# Windows
move * C:\xampp\htdocs\integrative2\

# Mac/Linux
mv * /Applications/XAMPP/htdocs/integrative2/
```

### Step 3: Database Setup

1. **Start XAMPP** - Start Apache and MySQL services

2. **Open phpMyAdmin** - Navigate to `http://localhost/phpmyadmin`

3. **Create Database:**
```sql
CREATE DATABASE coffee_shop;
USE coffee_shop;
```

4. **Create Account Table:**
```sql
CREATE TABLE account (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(255) NOT NULL UNIQUE,
    Pssword VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    date_created DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

5. **Create Contact/Reservation Table:**
```sql
CREATE TABLE contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_number VARCHAR(20) NOT NULL,
    number_of_guest INT NOT NULL,
    table_type VARCHAR(50) NOT NULL,
    date_of_reservation DATE NOT NULL,
    time_of_reservation TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Step 4: Access the Website
Open your browser and navigate to:
```
http://localhost/integrative2/dashboard.php
```

## 📖 Usage Guide

### Creating an Account
1. Click the **Login** button in the navigation
2. Click **"Don't have an account? Signup"**
3. Fill in all required fields:
   - Username (will be encrypted)
   - Password (minimum 8 characters, must include uppercase, lowercase, symbol, and number)
   - Full Name
   - Contact Number
   - Account Creation Date
4. Click **Signup Now**

### Making a Reservation
1. **Log in** to your account
2. Click **"Reserve Now"** in the navigation
3. Browse available tables using the image slider
4. Fill in the reservation form:
   - Your name
   - Contact number
   - Number of guests
   - Table type
   - Reservation date
   - Reservation time
5. Click **Send Message** to confirm

## 🎓 Learning Outcomes

This project helped me learn:
- ✅ Full-stack web development
- ✅ Database design and management
- ✅ User authentication and security
- ✅ Responsive web design
- ✅ PHP session management
- ✅ SQL and prepared statements
- ✅ Form validation (client and server-side)
- ✅ Git version control

## 🐛 Known Issues & Future Improvements

### Planned Features
- [ ] Email confirmation for reservations
- [ ] Admin panel for managing bookings
- [ ] Password reset functionality
- [ ] User profile management
- [ ] Payment integration
- [ ] Real-time availability checking
- [ ] Booking history

### Security Enhancements (Future)
- [ ] HTTPS enforcement
- [ ] CSRF token implementation
- [ ] Rate limiting
- [ ] Two-factor authentication
- [ ] Environment variable configuration

## 📱 Responsive Breakpoints

| Device | Width | Font Size |
|--------|-------|-----------|
| Small Phones | 320px - 359px | 40% |
| iPhone 10/X | 360px - 375px | 43% |
| iPhone SE/Mini | 375px - 390px | 45% |
| Standard Phones | 390px - 414px | 47% |
| iPhone Pro Max | 430px | 48% |
| Tablets | 768px - 1024px | 55% |
| Laptops | 1024px - 1439px | 60% |
| Desktops | 1440px+ | 65% |

## 🤝 Contributing

As this is a student project, contributions, suggestions, and feedback are welcome!

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is open source and available for educational purposes.

## 👥 Team

**Group 7**
- Danie Sapdaan - Team Leader
- Job Ballocanag - Member
- Alexis John Cabael - Member
- Russel James Rapisura - Member

## 📧 Contact

For questions or feedback:
- Email: Group07@gmail.com
- Location: Vigan City, Ilocos Sur
- Operating Hours: 7:00 AM - 10:00 PM

## 🙏 Acknowledgments

- Font Awesome for icons
- Google Fonts for typography
- XAMPP team for the local server environment
- Our instructors and mentors

---

**⭐ If you found this project helpful, please consider giving it a star!**

*Made with ☕ and 💻 by Group 7*

