# Library Management System
# 📚 Library Management System (LMS)

A fully functional **Library Management System** built using **HTML, CSS, JavaScript, PHP (PDO), and MySQL**, running on **XAMPP**.  
It supports **book issuing**, **returning**, **fines**, **membership management**, **user management**, **reports**, and **role-based access**.

---

# 🏷️ Badges

<p>
  <img src="https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/XAMPP-Localhost-FB7A24?style=for-the-badge&logo=xampp&logoColor=white" />
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" />
  <img src="https://img.shields.io/badge/Contributions-Welcome-blue?style=for-the-badge" />
</p>

---

## 🚀 Features

### 🔐 Authentication
- Admin & User login  
- Secure sessions  
- Role-based access control  

### 🏠 Dashboard  
Real-time statistics:
- Total Books / Movies  
- Books Issued  
- Active Members  
- Global Search  
- Availability Status  

### 🛠️ Maintenance (Admin Only)
- Add/Update Books & Movies  
- Manage Memberships  
- User Management  

### 🔄 Transactions
- Issue Books  
- Return Books  
- Auto Fine Calculation (₹5/day late)  
- Optional Remarks  

### 📊 Reports
- Today’s Issued Books  
- Overdue Books  
- Active Memberships  
- Expiring This Month  

---

## 🖼️ Screenshots

> Replace the image names below with your actual screenshot file names stored in `/assets/screenshots/`.

### 🔐 Login Page
![Login](assets/screenshots/login.png)

### 🏠 Dashboard  
![Dashboard](assets/screenshots/dashboard.png)

### 📘 Issue Book  
![Issue Book](assets/screenshots/issue_book.png)

### 📊 Reports  
![Reports](assets/screenshots/reports.png)

---

## 🎥 Demo Video (Optional)

> Upload your video to YouTube or GitHub and paste the link.

### ▶️ Watch the Full Demo  
**[👉 Click Here to Watch the Demo](https://www.youtube.com/your-demo-link)**

---

## 📁 Project Structure

```
/root-folder
│
├── config.php
├── header.php
├── dashboard.php
│
├── login.php
├── logout.php
│
├── maintenance_items.php
├── maintenance_membership.php
├── books_list.php
│
├── transactions_issue.php
├── transactions_return.php
├── fine_pay.php
│
├── reports.php
├── chart.php
│
└── assets/
```

---

## 🗄️ Database Schema

### **items**
| Column | Type |
|--------|------|
| id | INT |
| type | ENUM('book','movie') |
| title | VARCHAR |
| author_director | VARCHAR |
| serial_no | VARCHAR |
| category | VARCHAR |
| created_at | TIMESTAMP |

### **members**
| Column | Type |
|--------|------|
| id | INT |
| membership_no | VARCHAR |
| name | VARCHAR |
| start_date | DATE |
| expiry_date | DATE |
| status | ENUM('active','cancelled') |

### **issues**
| Column | Type |
|--------|------|
| id | INT |
| item_id | INT |
| member_id | INT |
| issue_date | DATE |
| due_date | DATE |
| return_date | DATE |
| fine_amount | INT |
| remarks | TEXT |

### **users**
| Column | Type |
|--------|------|
| id | INT |
| username | VARCHAR |
| password | VARCHAR |
| role | ENUM('admin','user') |

---

## 🔧 Installation Guide

### **1️⃣ Clone Repository**
```
git clone https://github.com/your-username/library-management-system.git
```

### **2️⃣ Import Database**
- Open phpMyAdmin  
- Create database: **library_system**  
- Import the SQL file  

### **3️⃣ Update `config.php`**
```php
$host = 'localhost';
$db   = 'library_system';
$user = 'root';
$pass = '';
```

### **4️⃣ Run the Project**
Place folder inside `htdocs/`

Open in browser:
```
http://localhost/library-management-system/
```

---

## 🔐 Default Login Credentials

### Admin  
**Username:** mshaw9753@gmail.com  
**Password:** 1274

### User  
**Username:** user  
**Password:** user123  

---

## 👨‍💻 Developed By  
**Manish Shaw**  
📧 Email: **mshaw9753@gmail.com**  
🔗 LinkedIn: https://www.linkedin.com/in/manish-shaw-272172251/

---

## 🤝 Contributing
Pull Requests are welcome.  
Open an issue to request features or report bugs.

---

## 📜 License
Licensed under the **MIT License**.
