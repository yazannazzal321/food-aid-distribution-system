# 🍲 Food Aid Distribution Management System

\<p align="center">   A Laravel-based web application designed to manage and organize food aid distribution to families in Gaza. \</p>

\<p align="center">   \<img src="[https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge\&logo=laravel\&logoColor=white)" alt="Laravel 13">   \<img src="[https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white](https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=for-the-badge\&logo=php\&logoColor=white)" alt="PHP 8.4+">   \<img src="[https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge\&logo=mysql\&logoColor=white)" alt="MySQL">   \<img src="[https://img.shields.io/badge/Status-In%20Development-orange?style=for-the-badge](https://img.shields.io/badge/Status-In%20Development-orange?style=for-the-badge)" alt="In Development"> \</p>

---

## 📖 About the Project

The **Food Aid Distribution Management System** is a web-based platform developed to improve the organization, management, and tracking of food aid distribution.

The system helps administrators and employees manage beneficiary families, organize food packages, monitor inventory, and track distribution operations while providing citizens with access to their relevant information.

## ✨ Main Features

### 👨‍👩‍👧‍👦 Family Management

- Register and manage beneficiary families.
- Manage family members and family information.
- Validate family data.
- Maintain beneficiary records.

### 👥 User Management

- Admin accounts.
- Employee accounts.
- Citizen accounts.
- Role-based access and permissions.

### 📦 Inventory & Package Management

- Manage warehouse inventory.
- Create and manage food packages.
- Track available quantities.
- Organize package contents.

### 🔄 Distribution Management

- Manage distribution cycles.
- Automatically select eligible families.
- Track distribution status.
- Confirm package receipt.
- Maintain distribution history.

### 📊 Reports & Monitoring

- Generate family and distribution reports.
- Review validation issues.
- Maintain audit history.
- Monitor distribution activities.

## 🛠️ Technologies Used

| Technology   | Purpose                      |
| ------------ | ---------------------------- |
| Laravel 13   | Backend Framework            |
| PHP 8.4+     | Server-side Programming      |
| MySQL        | Database Management          |
| Blade        | Template Engine              |
| Livewire     | Dynamic UI Components        |
| JavaScript   | Frontend Interactivity       |
| HTML5 & CSS3 | Frontend Structure & Styling |
| Vite         | Asset Bundling               |

## ⚙️ Installation & Setup

Follow these steps to run the project locally.

### 1. Clone the Repository

```bash
git clone https://github.com/yazannazzal321/food-aid-distribution-system.git
```

```bash
cd food-aid-distribution-system
```

### 2. Install Dependencies

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

### 3. Configure Environment

Copy the example environment file:

```bash
cp .env.example .env
```

On Windows PowerShell, you can use:

```powershell
Copy-Item .env.example .env
```

### 4. Configure the Database

Create a MySQL database named:

```sql
CREATE DATABASE food_aid_system;
```

Import the database structure from:

```text
database/schema.sql
```

Then configure your database credentials in the `.env` file.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Build Frontend Assets

```bash
npm run build
```

### 7. Create an Administrator Account

Create your own administrator account using Laravel Tinker:

```bash
php artisan tinker
```

Create the account using the application's User model and the required fields.

### 8. Run the Application

```bash
php artisan serve
```

Open your browser and visit:

```text
http://127.0.0.1:8000
```

## 🗄️ Database Notes

The repository includes `database/schema.sql`, which contains the database structure only.

It does **not** contain:

- Real family records.
- Citizen information.
- User accounts.
- Distribution records.
- Beneficiary data.

**Important:** Import the schema into a new, empty database. Do not import it over an existing database containing data.

The current migrations do not yet cover every application table. Use the supplied SQL schema when setting up a fresh database.

## 🧪 Testing

Run the distribution receipt feature tests:

```bash
php artisan test --filter=DistributionReceiveTest
```

**Latest recorded test result:**

- 5 tests passed.
- 26 assertions passed.

These tests cover important distribution scenarios, including receipt confirmation and duplicate receipt prevention.

## 🔐 Security & Privacy

- Never commit your `.env` file.
- Never upload database backups or real beneficiary information.
- Do not publish passwords, API keys, or access tokens.
- Each team member should use their own GitHub account and credentials.
- Use authorized access when handling family and citizen information.

## 👨‍💻 Team

**University Graduation Project**

Food Aid Distribution Management System

Developed as a collaborative graduation project.

---

\<p align="center">
&#x20; \<strong>Built with Laravel to support better organization of food aid distribution in Gaza.\</strong>
\</p>
