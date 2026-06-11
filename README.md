# <p align="center"><img src="logo.webp" alt="EduSwap Logo" width="120" height="120"><br>EduSwap: Intelligent Skill Exchange & Knowledge Sharing Framework</p>

EduSwap is a decentralized skill-exchange and community-driven Learning Management System (LMS) designed to transition digital education from passive content consumption to active, real-time social learning. Built using a multi-tier PHP-MySQL architecture, the platform features a futuristic **Glassmorphism UI**, an asynchronous peer-to-peer chat system, and an intelligent AI assistant named **EduBot** powered by the Google Gemini API for 24/7 student doubt resolution.

This project was developed as a Final Year Project for the **Bachelor of Computer Applications (BCA)** degree at **Shibli National College, Azamgarh**.

---

## 🚀 Key Features

* **Follower-Based Learning Model:** Increases user retention by transitioning traditional transactional e-learning into an interactive student-teacher community.
* **EduBot AI Assistant:** Integrates the Google Gemini API to dynamically parse study materials and provide instant, 24/7 technical doubt explanations.
* **Real-Time P2P Chat System:** Uses asynchronous AJAX data fetching to enable fluid, refresh-free communication between learners and educators.
* **Secure RBAC Architecture:** Robust Role-Based Access Control dividing system clearance seamlessly into Admin, Teacher, and Student workflows.
* **Advanced Growth Analytics:** An automated administrative command panel utilizing Chart.js to visualize live platform metrics and course sign-ups.
* **High-End Security Layers:** Uses native PHP Data Objects (PDO) with prepared statements to mitigate SQL injections, alongside BCRYPT cryptographic hashing for password authentication.

---

## 🛠️ Tech Stack & Architecture

### Three-Tier Architecture:
1. **Presentation Layer:** HTML5, CSS3 (Custom Glassmorphism styling), Bootstrap 5.3, JavaScript.
2. **Application Layer:** PHP 8.1 (Object-Oriented via PDO), AJAX (Asynchronous engine), Google Gemini API Engine.
3. **Data Layer:** MySQL Relational Database utilizing a highly normalized 12-table relational schema with explicit foreign key integrity constraints.

---

## 📋 Database Schema Layout

The relational database architecture handles data distribution across 12 distinct system modules:
* `users` - Secure multi-role user credentials (hashed via BCRYPT).
* `followers` - Relational mapping connecting students to favorite educators.
* `courses` & `lectures` - Storage pointers for curriculum material, video indices, and notes.
* `questions` & `question_answers` - Public open-forum tracking tables for community peer review.
* `messages` - Message streams mapping direct `sender_id` to `receiver_id` parameters.

---

## ⚙️ Installation & Setup

1. **Clone the Repository:**
   ```bash
   git clone https://github.com
   cd eduswap
   ```

2. **Configure Database Setup:**
   * Open your local XAMPP/WAMP environment.
   * Create a new database named `eduswap` inside `phpMyAdmin`.
   * Import the database backup file (`eduswap.sql`) from the root directory into your database server.

3. **Environment Setup:**
   * Open `config.php` and input your specific database connection details.
   * Provide your authentic Google Gemini API Secret Token inside your environment setup or designated configuration variable.

4. **Launch Application:**
   * Move the project folder inside your environment folder (e.g., `htdocs/`).
   * Boot up your local server and navigate to `http://localhost/eduswap/index.php`.

---

## 👨‍💻 Project Team Contributions

* **Amit Pandey (Team Lead & Backend Developer):** Architected the core system engine using object-oriented PHP-PDO. Handled full relational database configuration, security logic implementation, and Gemini AI chatbot integration. Authored and published the official research paper in the International Journal for Research in Applied Science & Engineering Technology (IJRASET).
* **Alok Kumar Singh (Frontend Developer & Documentation Guide):** Designed responsive structural components across UI layouts. Managed technical coordination for final platform specifications and structured comprehensive guide documentation reports.
* **Nikhil Singh (Frontend Module Designer & Ground Work):** Engineered specific modular UI features and enhanced usability. Led project layout presentation designs, asset workflows, and critical ground field implementations.
* **Alok Gupta (Ground Work & Project Documentation):** Orchestrated detailed field operational parameters, authored comprehensive project synopsis files, and refined technical project documentation reports.

---

## 📜 Research & Publication

This platform has been peer-reviewed and published in the **International Journal for Research in Applied Science & Engineering Technology (IJRASET)**.
* **Volume & Issue:** Volume 14, Issue III, March 2026.
* **DOI Identifier:** [[https://doi.org](https://doi.org/10.22214/ijraset.2026.78804)](https://doi.org/10.22214/ijraset.2026.78804).
