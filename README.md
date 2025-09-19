# Grindhouse Gym Management System

A **Dockerized PHP + MySQL stack** for the Grindhouse Gym Management System.  
This project includes the web app, database, and phpMyAdmin for easy management.  

---

## 📂 Project Structure

```

Grindhouse-Gym-Management-System/
│── grindhouse/              # Application source code (PHP)
│── mysql-init/              # Auto-loaded SQL scripts
│   └── sample.sql           # Database schema + seed data
│── .env                     # Environment variables
│── docker-compose.yml       # Docker services (PHP, Apache, MySQL, phpMyAdmin)
│── .gitignore               # Git ignored files
|── LICENSE                  # License file
└── README.md                # Project documentation

````

---

## ⚙️ Setup Instructions

### 1️⃣ Clone the Repository
```bash
git clone https://github.com/masum-dev/Grindhouse-Gym-Management-System.git
cd Grindhouse-Gym-Management-System
````

### 2️⃣ Configure Environment

Update the `.env` file with your own credentials:

```env
# MySQL
MYSQL_ROOT_PASSWORD=your_root_password
MYSQL_DATABASE=your_database_name
MYSQL_USER=your_username
MYSQL_PASSWORD=your_user_password

# App
DB_HOST=db
DB_USER=your_username
DB_PASS=your_user_password
DB_NAME=your_database_name

# Ports
WEB_PORT=80
PMA_PORT=8080
MYSQL_PORT=3307
```

### 3️⃣ Start the Services

```bash
docker compose up -d
```

* **App (PHP + Apache):** [http://localhost/grindhouse](http://localhost/grindhouse)
* **phpMyAdmin:** [http://localhost:8080](http://localhost:8080)
* **MySQL:** available on port `3307`

---

## 🔑 Default Login

To access the application, go to:

👉 [http://localhost/grindhouse](http://localhost/grindhouse)

**Credentials:**

* **Username:** `admin`
* **Password:** `admin123@`

---

## 🗄️ Database Setup

* SQL files inside `mysql-init/` are **automatically loaded** when the database starts.
* The default `sample.sql` creates:

  * `users` table with sample login data
  * `plans`, `members`, `trainers`, and `equipment` tables
* You don’t need to import manually ✅

---

## 🛠️ Useful Docker Commands

```bash
docker compose up -d      # Start all services in background
docker compose down       # Stop and remove containers
docker compose logs -f    # View container logs
docker exec -it mysql-db bash   # Access MySQL container shell
```

---

## 🌱 Git Workflow

```bash
git status                # Check changes
git add .                 # Stage files
git commit -m "message"   # Commit changes
git push origin main      # Push to GitHub
```

---

## 📌 Notes

* Update `.env` whenever you need to change credentials or ports.
* Restart containers after modifying `.env` or `docker-compose.yml`.
* Place new SQL scripts in `mysql-init/` for auto-loading.

---

## 📜 License

This project is licensed under the [MIT License](LICENSE). You can use and modify the code as per the license terms.