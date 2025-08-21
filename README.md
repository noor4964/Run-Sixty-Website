# HeadGear Website Clone

This is a clone of the HeadGear website (https://headgearbd.com/) created with HTML, CSS, JavaScript, and PHP.

## Overview

This project recreates the design and functionality of the HeadGear website, including:

- Responsive design that works on desktop and mobile devices
- Product listing and detail pages
- Collection pages
- About us and contact pages
- Store location information

## Setup Instructions

### Prerequisites

- XAMPP (or similar PHP server environment)
- MySQL database

### Installation

1. Clone or download this repository into your XAMPP htdocs folder (or equivalent web server directory).
2. Create a MySQL database named `headgear_db`.
3. Import the database schema and sample data from the `database/setup.sql` file.
4. Update the database connection settings in `includes/config.php` if necessary.
5. Access the website at `http://localhost/run_six/` (or your corresponding local server URL).

## Features

- **Home Page**: Features a banner slider, collection links, and product grid.
- **Product Page**: Displays product details, price, gallery images, and related products.
- **Collection Page**: Shows all products in a specific collection.
- **About Page**: Information about the company.
- **Contact Page**: Contact form and store location information.

## Structure

- `index.php`: Home page with featured products
- `product.php`: Individual product details page
- `collection.php`: Collection-specific product listings
- `about.php`: About us page
- `contact.php`: Contact form and information
- `header.php` & `footer.php`: Common page elements
- `css/style.css`: Main stylesheet
- `js/main.js`: JavaScript functionality
- `includes/config.php`: Configuration and database functions
- `database/setup.sql`: Database schema and sample data

## Missing Elements

Due to this being a clone for demonstration purposes, the following elements are not fully implemented:

- User authentication and accounts
- Shopping cart and checkout process
- Admin panel for managing products
- Actual payment processing

## Credits

This is a clone created for educational purposes. The original website and all its content belong to HeadGear Bangladesh.

## License

This project is for educational purposes only. Not for commercial use.
