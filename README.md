# 🍲 Food Aid Distribution Management System

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-8-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Status-Development-success?style=for-the-badge" alt="Status">
</p>

<p align="center">
  A web-based platform designed to organize, manage, and monitor food aid distribution to families in Gaza.
</p>

<p align="center">
  <a href="https://food-aid-distribution-system.ethiodeploy.app">🌐 Live Demo</a> •
  <a href="https://github.com/yazannazzal321/food-aid-distribution-system">GitHub Repository</a>
</p>

---

## 🌍 About the Project

The **Food Aid Distribution Management System** is a web application developed to improve the management and organization of food assistance distribution.

The system aims to help administrators and employees manage family records, warehouses, food packages, and distribution cycles while ensuring that eligible families are selected fairly and that duplicate distributions are avoided.

It also provides citizens with a portal to access relevant information about their family records and aid eligibility.

## ✨ Main Features

### 👨‍👩‍👧‍👦 Family Management
- Register and manage family records.
- Store family information and household details.
- Manage family members and their information.
- Track family status and eligibility information.
- Validate family records and identify missing information.

### 📦 Inventory Management
- Manage warehouse inventory.
- Add and update food items.
- Monitor available quantities.
- Track inventory transactions.
- Manage food packages and package contents.

### 🔄 Distribution Management
- Create and manage distribution cycles.
- Select eligible families based on priority criteria.
- Prevent duplicate distributions within the same cycle.
- Track pending, received, and cancelled distributions.
- Maintain distribution history.

### 📊 Distribution Selection & Review
- Automatically select eligible families.
- Organize selected families according to priority.
- Review family information before approval.
- Track selection status and review history.

### 👤 Citizen Portal
- Citizen login.
- Access family-related information.
- Check relevant aid and distribution information.
- Submit family data correction requests.

### 📈 Reports & Dashboard
- View important system statistics.
- Monitor distribution activities.
- Track inventory information.
- Review system records and activities.

### 🔐 Security & Access Control
- Role-based access control.
- Separate administrator, employee, and citizen access.
- Password hashing.
- Account activation controls.
- Authentication and protected routes.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| Laravel 13 | Backend framework |
| PHP 8.4 | Server-side programming |
| MySQL | Database management |
| Blade | Frontend templating |
| HTML5 | Page structure |
| CSS3 | Styling |
| JavaScript | Interactive functionality |
| Git & GitHub | Version control and collaboration |
| EthioDeploy | Application hosting |

## 🚀 Live Demo

The application is deployed and accessible online:

**Website:** https://food-aid-distribution-system.ethiodeploy.app

**Login Page:** https://food-aid-distribution-system.ethiodeploy.app/login

### Demo Account

Use the following credentials to explore the application:

| Field | Credentials |
|---|---|
| Username (National ID) | `123456789` |
| Password | `123456789` |

> **Note:** This is a demonstration account provided for testing the application. Do not use this account for real data or sensitive operations.

## 💻 Installation & Setup

### Requirements

Make sure the following tools are installed:

- PHP 8.4 or later
- Composer
- Node.js and npm
- MySQL
- Git

### 1. Clone the Repository

```bash
git clone https://github.com/yazannazzal321/food-aid-distribution-system.git
```

### 2. Navigate to the Project Directory

```bash
cd food-aid-distribution-system
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Install Frontend Dependencies

```bash
npm install
```

### 5. Configure Environment Variables

Create your local environment file:

```bash
cp .env.example .env
```

Configure your database connection inside `.env`:

```env
APP_NAME="Food Aid Distribution System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=food_aid_system
DB_USERNAME=root
DB_PASSWORD=
```

Update the database credentials according to your local environment.

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Configure the Database

Create a MySQL database named:

```text
food_aid_system
```

Import the database schema or the provided database SQL file according to the project's database setup.

**Important:** Do not import production data or real citizens' personal information into a public development environment.

### 8. Start the Application

Run:

```bash
php artisan serve
```

In another terminal, run:

```bash
npm run dev
```

Open the application:

```text
http://127.0.0.1:8000
```

## 🗄️ Database

The application uses MySQL to manage its data.

Main database tables include:

- `users`
- `families`
- `family_members`
- `aid_packages`
- `inventory_items`
- `inventory_transactions`
- `package_items`
- `package_batches`
- `distributions`
- `distribution_cycles`
- `distribution_history`
- `distribution_selections`
- `distribution_selection_items`
- `distribution_selection_history`
- `family_data_reports`
- `family_validation_issues`

## 🧪 Testing

The project includes automated tests using Laravel's testing tools.

Run the test suite:

```bash
php artisan test
```

## 🔒 Security & Privacy

- Passwords are stored using secure hashing.
- Environment files and sensitive credentials must never be committed.
- Real beneficiary information must not be exposed publicly.
- Production and development environments should use separate credentials.
- Public demonstrations should use dedicated demo accounts and fictional data.

## 👨‍💻 Team Members

This project was developed collaboratively by:

| Name | Student ID |
|---|---|
| Yazan Adli Nazzal | 120221235 |
| Ahmad Monther Shoblaq | 120220369 |
| Mohamed Essam Abushahla | 120220717 |

## 🎓 Project Purpose

Developed as a university graduation project at the **Islamic University of Gaza**.

The project aims to demonstrate how web technologies can support better organization, transparency, and management of food aid distribution.

---

<p align="center">
  Made with Laravel ❤️
  <br>
  Food Aid Distribution Management System
</p>
