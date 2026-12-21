# TrainSense

**English** | [Bahasa Indonesia](README.id.md)

TrainSense — Passenger Flow Analytics & Station Monitoring System | A web prototype for managing passenger records, analyzing station flows, exploring historical estimates, and preparing reports using simulated data.

# TrainSense — Passenger Flow Analytics

TrainSense brings station records and passenger flow insights into one web application. It was developed as an independent portfolio project for web development and data analytics.

## Overview

TrainSense helps users organize station information and record passenger entries and exits by date and time. Interactive charts and filters help users explore activity across stations and periods. All figures are simulated and have no connection to the operational systems of rail services in Jakarta.

## Main Features

### Station Management

- Add, view, edit, and delete station records.
- Search stations and filter by status.
- Maintain station codes, locations, lines, and reference capacity.

### Passenger Data

- Record passenger entries and exits by station, date, and time.
- Edit and delete records through the dashboard.
- Search, filter, and browse records with pagination.
- View totals and net passenger flow.

### Analytics and Monitoring

- Explore daily passenger flow charts and station summaries.
- Compare recorded daily flow with reference capacity in Crowd Monitoring.
- View simple hourly estimates from historical records in Prediction.

### Reports

- Filter reports by station and date range.
- Download an Excel report.
- Print reports or save them as PDF through the browser.

### Account Management

- Register, log in, and log out.
- Request a password reset through email.

## Technology

PHP Native, MySQL/MariaDB, PDO, HTML5, CSS3, JavaScript, Chart.js, PHPMailer, and XAMPP.

## Project Goals

- Build a practical web application for managing passenger flow records.
- Present station activity through charts and summaries.
- Practice PHP, relational databases, and interactive reporting.
- Document the limits of simulated data and historical estimates.

## Project Status

Independent web development and data analytics prototype. Crowd Monitoring shows a reference ratio and does not measure live station occupancy. Prediction uses simple historical averages.

## Local Setup

1. Copy the project into your XAMPP web folder and start Apache and MySQL.
2. Run `composer install` in the project directory.
3. Create the database using phpMyAdmin and prepare the application tables.
4. Copy `config/local.example.php` to `config/local.php` and fill in local database and SMTP settings.
5. Import `database/passenger_data_migration.sql` after creating the stations table.
6. Optionally import `database/sample_passenger_records.sql` manually after adding a station.
7. Open the project in your browser and register an account.

## Developer

Developed by Jelviska Azania Putri as a personal web development and academic portfolio project.
