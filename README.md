<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Bootstrap Dashboard Project

![Dashboard Placeholder Image](/public/assets/laravel01.png)

This project implements a dashboard interface using the Bootstrap 5 framework within a Laravel application. It displays technology relevance data for ASIR/DAW students through a chart and a table.

## Project Structure

* **Layout:** The base HTML structure (header, sidebar, footer) is defined in `resources/views/layout/app.blade.php`.
* **Dashboard View:** The specific content for the dashboard page (chart, table) is located in `resources/views/dashboard/index.blade.php`. This view `@extends` the main layout.

## Data Handling

* **Data Source:** The data for both the chart and the table is currently hardcoded directly within the `resources/views/dashboard/index.blade.php` file using a `@php` block. PHP arrays (`$chartData`, `$tableData`) hold this information.
* **Table Rendering:** The HTML table is generated server-side using Laravel Blade's `@forelse` directive, iterating through the `$tableData` array.
* **Chart Data:** The `$chartData` PHP array is converted into a JavaScript variable within the view using `json_encode`.

## Chart Implementation

* **Library:** The project uses Chart.js, loaded via a CDN link in the `layout/app.blade.php` file.
* **Rendering:** A JavaScript snippet within the `index.blade.php` file (using `@push('scripts')`) initializes a Chart.js bar chart. It targets the `<canvas id="techChart">` element and uses the `chartData` JavaScript variable (populated from PHP) to draw the graph. The chart's height is limited to 400px via CSS within the view.

## Key Features

* Responsive dashboard layout using Bootstrap 5.
* Dynamic chart visualization using Chart.js.
* Data presented in a clear, sortable table.
* Uses Laravel Blade templating for view organization.
* Currently uses hardcoded data within the view for simplicity.
