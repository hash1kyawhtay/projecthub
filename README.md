🚀 ProjectHub

A brief, one-sentence description of what ProjectHub does (e.g., A centralized web platform for teams to track, manage, and collaborate on software projects).

## 🛠️ Tech Stack
* **Backend:** PHP
* **Database:** MySQL (via MAMP)
* **Local Server:** MAMP environment

## ✨ Features
* **User Authentication:** Secure signup, login, and logout.
* **Project Management:** Create, edit, and delete projects.
* **Task Tracking:** Assign tasks to team members with status updates.
* **Dashboard:** Visual overview of active projects and deadlines.

## ⚙️ Installation & Setup (MAMP)

Follow these steps to get ProjectHub running locally on your machine.

### Prerequisites
* Ensure you have [MAMP](https://mamp.info) installed and running.

### 1. Clone or Move the Project
Move your `projecthub` folder into your MAMP server root directory:
* **macOS:** `/Applications/MAMP/htdocs/`
* **Windows:** `C:\MAMP\htdocs\`

### 2. Set Up the Database
1. Open **MAMP** and start the servers.
2. Click **Open WebStart page** and go to **phpMyAdmin**.
3. Create a new database named `projecthub_db`.
4. Click the **Import** tab, choose your `.sql` file (if you have one), and click **Go**.

### 3. Configure Database Connection
If you have a configuration file (e.g., `config.php` or `database.php`), update your credentials to match MAMP’s default settings:
```php
\$host = "localhost";
\$user = "root";
\$password = "root"; // Use "root" for MAMP
\$dbname = "projecthub_db";
\$port = 8889; // MAMP default MySQL port
```

### 4. Run the Application
Open your web browser and navigate to:
`http://localhost:8888/projecthub` *(or whatever port your MAMP Apache server uses)*

## 👥 Contributors
* **Kyaw Htay** - [@hash1kyawhtay](https://github.com)' 

