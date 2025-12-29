# Frame of Scents - Fragrance E-commerce Application

Frame of Scents is a web application, made by Phan Hoang An Vu (aka Martelle - student ID: 104775412) for browsing and purchasing fragrances. This project consists of a PHP backend API and a Vue.js - Bootstrap - Vite frontend.

## Project Overview

The application allows users to:
- Browse a catalog of fragrances
- View detailed product information
- Add products to cart
- Place orders
- View order history

## Prerequisites

Before you begin, ensure you have the following installed:
- Local PHP 8 or higher
- Local MySQL 8 or higher
- Local Node.js 22 or higher
- Local npm 10 or higher

## Setup Instructions

Follow these steps to set up and run the project:

### 1. Database Configuration

Navigate to the database configuration file and update it with your MySQL credentials:

```bash
# Open the database configuration file
cd backend/config
```

Edit `database.php` and update the following lines with your MySQL username and password:

```php
$db_user = 'your_username'; // Set the MySQL username here
$db_pass = 'your_password'; // Set the MySQL password here
```

### 2. Create Database

Create a new MySQL database named `fragrance_db`:

```bash
mysql -u your_username -p -e "CREATE DATABASE fragrance_db"
```

### 3. Import Database Schema

Navigate to the database directory and import the schema:

```bash
cd ../database
mysql -u your_username -p fragrance_db < schema.sql
```

This will create the necessary tables in the database:
- users
- products
- carts
- cart_items
- orders
- order_items
- completed_orders
- completed_order_items
- ratings

### 4. Seed the Database

Navigate to the backend directory and run the seed script to populate the database with 36 fragrance products:

```bash
cd ..
php seed.php
```

### 5. Start the Backend Server

From the backend directory, start the PHP development server:

```bash
php -S localhost:8000 -t api
```

This will start the backend API server at http://localhost:8000.

### 6. Set Up and Start the Frontend

Open a new terminal window, navigate to the frontend directory, and install the dependencies:

```bash
cd ../frontend
npm install
```

Start the frontend development server:

```bash
npm run dev
```

This will start the frontend development server, typically at http://localhost:5173.

## Project Structure

### Backend

- `api/` - Contains the API endpoints
  - `controllers/` - Contains the API controllers
  - `models/` - Contains the data models
  - `middleware/` - Contains middleware file for authentication
  - `index.php` - The main entry point for the API
- `config/` - Contains configuration files
  - `database.php` - Database connection configuration
- `database/` - Contains database-related files
  - `schema.sql` - Database schema
- `seed.php` - Script to seed the database with initial data

### Frontend

- `src/` - Contains the source code
  - `components/` - Vue components
  - `views/` - Vue views
  - `router/` - Vue Router configuration
  - `store/` - Vuex store
  - `assets/` - Static assets
- `public/` - Contains public assets, including fragrance images
- `package.json` - Project dependencies and scripts

## Development

### Frontend Development

The frontend is built with Vite + Vue.js and uses Vue Router for routing and Vuex for state management.

#### Recommended IDE Setup

[VSCode](https://code.visualstudio.com/) + [Volar](https://marketplace.visualstudio.com/items?itemName=Vue.volar) (and disable Vetur).

#### Customize Configuration

See [Vite Configuration Reference](https://vite.dev/config/).

#### Compile and Minify for Production

```sh
npm run build
```
