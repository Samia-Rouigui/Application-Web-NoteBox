#  NoteBox - Task Management Web Application

##  About the Project
NoteBox is a web application built with Laravel that helps users manage their daily tasks in a simple and organized way.

Users can create, edit, delete, and track their tasks easily through a clean dashboard.

---

##  Tech Stack
- Laravel 12
- PHP 8
- MySQL
- HTML / CSS
- Bootstrap
- JavaScript

---

##  Features
- User authentication (Login / Register)
- Create new tasks
- Edit existing tasks
- Delete tasks
- User-based task management
- Simple and responsive UI

---

##  Screenshots
- Login Page  
- Dashboard  
- Add Task Page  

---

##  Installation Guide

### 1. Clone the repository
```bash
git clone https://github.com/Samia-Rouigui/Application-Web-NoteBox.git
cd Application-Web-NoteBox

composer install
npm install

cp .env.example .env

php artisan key:generate


DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=


php artisan migrate

php artisan serve