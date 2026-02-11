# Cloud Analytics Pro Dashboard ☁️

![Project Preview](https://project2026.lovestoblog.com/final_project/index.php) ## Project Overview
A full-stack business and financial analytics dashboard developed with **PHP**, **MySQL**, and **JavaScript**. This project demonstrates end-to-end data flow: from creating a custom database architecture and RESTful APIs to asynchronous external data integration and modern frontend visualization.

**Live Demo:** [project2026.lovestoblog.com/final_project](http://project2026.lovestoblog.com/final_project/index.php)

## Key Features & Technical Highlights

* **Custom REST APIs (Backend):** Developed 4 custom PHP endpoints (`api_sales.php`, `api_langs.php`, `api_devices.php`, `api_budget.php`) that securely query a MySQL database and return structured JSON data.
* **Asynchronous External Data (AJAX):** Implemented JavaScript `fetch()` API to dynamically retrieve real-time USD and CHF exchange rates from the **National Bank of Poland (NBP API)** without page reloads.
* **Interactive Time Filters:** Users can filter currency exchange rate history by 30, 90, 180, and 255 days directly on the dashboard.
* **Dynamic Visualization:** Integrated **Plotly.js** for responsive, interactive Bar, Pie, and Line charts.
* **Environment-Agnostic Routing:** Implemented dynamic `$baseUrl` parsing in PHP, ensuring the application seamlessly runs on both local environments (e.g., XAMPP) and live cloud servers without hardcoded URLs.
* **Responsive UI:** Styled using modern **Bootstrap 5** components (Cards, Button Groups) for a clean, mobile-first interface.

## Technology Stack
* **Backend:** PHP 7.4+, MySQL
* **Frontend:** HTML5, CSS3, Vanilla JavaScript (ES6+), Bootstrap 5, Plotly.js
* **Data Integration:** cURL, RESTful APIs, Fetch API
* **Hosting:** InfinityFree Cloud

## Repository Structure
* `index.php` — Main dashboard UI and AJAX logic.
* `api_*.php` — Backend PHP scripts acting as REST endpoints.
* `db_config.php` — Database connection settings (credentials secured).
* `database.sql` — SQL dump for quick database setup.
