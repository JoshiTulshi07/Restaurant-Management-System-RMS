# 🍽️ Restaurant Management System (RMS)

A full-stack web application built with **PHP, MySQL, HTML5, CSS3, Bootstrap, and JavaScript** for managing restaurant operations, online food ordering, and customer interactions.

## ✨ Key Features

### 👤 Customer Side
* **Menu Browsing:** View food items categorized by cuisine and dish type.
* **User Authentication:** Secure registration, login, and logout (`registration.php`, `login.php`).
* **Cart & Checkout:** Add/remove items from the cart (`addcart.php`, `cart.php`) and complete orders (`checkout.php`, `order.php`).
* **Gallery & Reviews:** Explore restaurant photos (`gallery.php`) and submit customer feedback (`review.php`, `contact.php`).

### 🛠️ Admin Panel (`/admin`)
* **Food & Category Management:** Add, edit, view, and delete food items and categories.
* **Order & Cart Tracking:** View customer cart and order details (`viewcart.php`).
* **Gallery & Review Management:** Manage uploaded gallery images and customer reviews.

## 💻 Tech Stack
* **Frontend:** HTML5, CSS3, Bootstrap, JavaScript, jQuery
* **Backend:** PHP
* **Database:** MySQL (`database/maher.sql`)
* **Local Server:** XAMPP (Apache & MySQL)

## 🚀 How to Run Locally
1. Download or clone this repository into your `C:\xampp\htdocs\` folder.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create a new database, and import `database/maher.sql`.
4. Update database credentials in `connect.php` and `admin/connect.php` if needed.
5. Open your browser and visit `http://localhost/Restaurant-Management-System-RMS/`.
