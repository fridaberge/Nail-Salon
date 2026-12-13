# Berge Nails – IT1 School Project

A website and appointment booking system for a nail salon, originally developed as a school project for Information Technology 1 (IT1) in Norwegian upper secondary school.

## About the Project

The project combines a salon website with a database-backed appointment booking system.

Customers can book a treatment, and an administrator can assign an employee to the appointment later. An appointment can therefore initially exist without an assigned employee.

## Treatment Booking
![Treatment booking page](skjermbilde.png)

## Features

- Information about the salon, employees, and treatments.
- Appointment booking.
- Administrative assignment of employees to appointments.
- Database storage for customers, employees, treatments, and appointments.

## Technologies

- HTML
- CSS
- PHP
- MySQL / MariaDB
- phpMyAdmin

## Database Design

The database contains four main tables:

- `kunde` — customers
- `ansatt` — employees
- `behandling` — treatments
- `timebestilling` — appointments

Each appointment references one customer and one treatment. The employee reference is optional until an administrator assigns an employee.

Primary keys and foreign key constraints are used to maintain data integrity.

## Running the Project Locally

1. Install a local development environment that supports PHP and MySQL/MariaDB, such as XAMPP.
2. Place the project folder in the web server's document directory, such as `htdocs` in XAMPP.
3. Start the web server and database server.
4. Create a database named `neglesalong`.
5. Import `database/database.sql` using phpMyAdmin.
6. Create your local database configuration using the provided example file and enter your connection details.
7. Open `http://localhost/bergenails/` in your browser.

The setup instructions assume that the project folder is named `bergenails`.

## What I Learned

- Building web pages with HTML and CSS.
- Processing form submissions with PHP.
- Connecting a website to a relational database.
- Designing relationships using primary keys and foreign keys.
- Debugging interactions between the website and the database.

## Potential Improvements

- Prevent overlapping appointments when assigning employees.
- Improve input validation and error messages.
- Improve the mobile layout.
- Review security before any production use.

## Project Background

This project was originally created during my IT1 course in upper secondary school.

It is published here to document my work and learning.

The project was later cleaned up and further developed before publication on GitHub.

## Hosting

This project requires a PHP server and a MySQL/MariaDB database. It cannot run on GitHub Pages, which only supports static websites.
