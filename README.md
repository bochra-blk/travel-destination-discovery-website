# Sabozo Travel Website

## Overview

Sabozo Travel Website is a web-based travel destination discovery platform developed using PHP, MySQL, HTML, CSS, and JavaScript. The platform allows users to explore countries, tourist attractions, and traditional foods from different regions around the world.

## Features

- User Registration and Login
- User Authentication
- Browse Countries
- Explore Tourist Attractions
- Discover Traditional Foods
- Dynamic Database Content
- Responsive Design

## Technologies Used

### Frontend
- HTML5
- CSS3
- JavaScript

### Backend
- PHP

### Database
- MySQL

### Development Environment
- XAMPP

---

## Installation

### Clone Repository

```bash
git clone https://github.com/YOUR_USERNAME/sabozo-travel-website.git
```

### Create Database

```sql
CREATE DATABASE daw;
```

### Import Database

Import:

```text
database/daw.sql
```

into phpMyAdmin.

### Run Project

Place the project inside:

```text
xampp/htdocs/
```

Then open:

```text
http://localhost/sabozo
```

---

## Database Structure

### users

| Column | Type |
|----------|----------|
| id | INT |
| name | VARCHAR |
| email | VARCHAR |
| password | VARCHAR |

### countries

| Column | Type |
|----------|----------|
| id | INT |
| country | VARCHAR |
| discription | TEXT |
| type | VARCHAR |
| image | LONGBLOB |

### places

| Column | Type |
|----------|----------|
| id | INT |
| country | VARCHAR |
| place | VARCHAR |
| discription | TEXT |
| image | LONGBLOB |

### food

| Column | Type |
|----------|----------|
| id | INT |
| country | VARCHAR |
| food | VARCHAR |
| discription | TEXT |
| image | LONGBLOB |

---

## Project Structure

```text
sabozo/
│
├── css/
├── js/
├── images/
├── database/
│   └── daw.sql
├── screenshots/
├── index.php
├── login.php
├── register.php
└── README.md
```

---

## Screenshots

### Home Page

Add screenshot here.

### Countries Page

Add screenshot here.

### Places Page

Add screenshot here.

### Foods Page

Add screenshot here.

### Login Page

Add screenshot here.

---

## Future Improvements

- Search Destinations
- Destination Filters
- User Profiles
- Travel Recommendations
- Interactive Maps
- Booking Features

---

## Author

**Bouchra Belkacem**

Computer Science Student

University of Bechar

---

## License

This project is for educational and portfolio purposes.