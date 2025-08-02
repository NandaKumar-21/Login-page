# 🔐 Simple Login & Signup Web Page

A basic web login system using HTML, CSS, PHP, and MySQL. Designed to run locally using XAMPP.

---

## 📁 Project Structure

```
Login page/
├── index.html          # Sign-in page
├── signup.html         # Sign-up form
├── login.php           # Handles login logic
├── signup.php          # Handles signup and DB insert
├── db.php              # MySQL database connection script
├── welcome.html        # Welcome page after login
└── style.css           # Basic styling
```

---

## ⚙️ Requirements

- [XAMPP](https://www.apachefriends.org/index.html) (Apache + MySQL)
- PHP 7+
- MySQL

---

## 🚀 How to Run Locally

1. **Place the folder** inside:
   ```
   C:\xampp\htdocs\
   ```

2. **Start Apache & MySQL** via XAMPP Control Panel.

3. **Create a MySQL Database:**
   - Open `http://localhost/phpmyadmin`
   - Create a new database (e.g., `login_db`)
   - Create a table `users` using this SQL:
     ```sql
     CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(100) NOT NULL,
       password VARCHAR(255) NOT NULL
     );
     ```

4. **Update `db.php`** with your local MySQL credentials if needed:
   ```php
   $conn = mysqli_connect("localhost", "root", "", "login_db");
   ```

5. **Open your browser** and go to:
   ```
   http://localhost/Login%20page/
   ```

---

## 🛡️ Security Notes

This is a basic example and not secure for production. To improve:
- Hash passwords (e.g., `password_hash`)
- Use prepared statements to prevent SQL injection
- Add CSRF protection
- Validate inputs more strictly

---

## 📄 License

This project is for educational purposes only.

---

## 🙌 Acknowledgements

Thanks to [XAMPP](https://www.apachefriends.org/) for the local server environment.
