# Supplier & Purchase Management System

A simple web-based supplier and purchase management system built with PHP, MySQL, HTML, and CSS. This system allows businesses to manage their suppliers and track purchase orders with user authentication.

## Features

### User Management
- **User Registration**: Create new user accounts with secure password hashing
- **User Login**: Session-based authentication system
- **Logout**: Secure session termination
- **Protected Routes**: All pages require authentication

### Supplier Management
- **Add Suppliers**: Register new suppliers with contact information
- **Edit Suppliers**: Update existing supplier details
- **Delete Suppliers**: Remove suppliers from the system
- **View Suppliers**: List all suppliers in a table format

### Purchase Management
- **Create Purchase Orders**: Add new purchases with automatic total calculation
- **Edit Purchases**: Modify existing purchase orders
- **Delete Purchases**: Remove purchase records
- **Track Status**: Monitor purchase status (pending, completed, cancelled)
- **Link to Suppliers**: Associate each purchase with a supplier

### Dashboard
- **Statistics Overview**: View total suppliers, purchases, spending, and pending orders
- **Recent Purchases**: Quick view of latest purchase activities
- **Real-time Data**: Live statistics from the database

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Authentication**: PHP Sessions with password hashing (bcrypt)
- **Server**: XAMPP (Apache + MySQL + PHP)

## Installation

### Prerequisites
- XAMPP installed on your system
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Setup Instructions

1. **Clone or Download the Project**
   ```bash
   # Place files in your XAMPP htdocs directory
   C:\xampp\htdocs\supplier\
   # or for Linux/Mac
   /opt/lampp/htdocs/supplier/
   ```

2. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

3. **Create Database**
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Click on "Import" tab
   - Select the `database.sql` file from the project folder
   - Click "Go" to import the database

4. **Configure Database Connection**
   - The database configuration is in `db_config.php`
   - Default settings:
     ```php
     $host = 'localhost';
     $dbname = 'supplier_management';
     $username = 'root';
     $password = '';
     ```
   - Modify if your MySQL setup is different

5. **Access the Application**
   - Navigate to: http://localhost/supplier/
   - You'll be redirected to the login page

## Default Login Credentials

```
Username: admin
Password: admin123
```

## File Structure

```
supplier/
├── database.sql          # Database schema and sample data
├── db_config.php        # Database connection configuration
├── auth_check.php       # Session validation for protected pages
├── index.php           # Dashboard (main page)
├── login.php           # User login page
├── signup.php          # User registration page
├── logout.php          # Logout handler
├── suppliers.php       # Supplier management page
├── purchases.php       # Purchase management page
├── style.css           # Stylesheet for all pages
└── README.md           # Project documentation
```

## Database Schema

### Users Table
- `id` - Primary key
- `username` - Unique username
- `email` - User email address
- `password` - Hashed password
- `full_name` - User's full name
- `created_at` - Registration timestamp

### Suppliers Table
- `id` - Primary key
- `name` - Company name
- `contact_person` - Contact person name
- `email` - Supplier email
- `phone` - Contact number
- `address` - Physical address
- `created_at` - Creation timestamp

### Purchases Table
- `id` - Primary key
- `supplier_id` - Foreign key to suppliers
- `product_name` - Name of product/service
- `quantity` - Purchase quantity
- `unit_price` - Price per unit
- `total_amount` - Calculated total
- `purchase_date` - Date of purchase
- `status` - Order status (pending/completed/cancelled)
- `notes` - Additional notes
- `created_at` - Creation timestamp

## Usage Guide

### Creating a New Account
1. Click "Sign up here" on the login page
2. Fill in required fields (username, email, password)
3. Submit the form
4. You'll be redirected to login

### Managing Suppliers
1. Navigate to "Suppliers" from the menu
2. Fill the form to add a new supplier
3. Click on "Edit" to modify supplier details
4. Click on "Delete" to remove a supplier

### Managing Purchases
1. Navigate to "Purchases" from the menu
2. Select a supplier from the dropdown
3. Enter product details and quantity
4. The total amount is calculated automatically
5. Set the purchase status
6. Click "Add Purchase" to save

### Viewing Dashboard
- The dashboard shows:
  - Total number of suppliers
  - Total number of purchases
  - Total amount spent (completed purchases)
  - Number of pending orders
  - Recent purchase activities

## Security Features

- **Password Hashing**: Uses PHP's `password_hash()` with bcrypt
- **Session Management**: Secure session handling for authentication
- **SQL Injection Prevention**: Prepared statements using PDO
- **XSS Protection**: HTML special characters encoding
- **Access Control**: All pages require authentication

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify MySQL is running in XAMPP
   - Check credentials in `db_config.php`
   - Ensure database `supplier_management` exists

2. **Login Issues**
   - Verify the users table was created
   - Check if sample admin user exists
   - Try creating a new account via signup

3. **Page Not Found**
   - Ensure files are in correct directory
   - Check URL: http://localhost/supplier/

4. **Session Errors**
   - Ensure PHP sessions are enabled
   - Check PHP configuration in XAMPP

## Sample Data

The system comes with sample data:
- 1 admin user account
- 3 sample suppliers
- 4 sample purchase orders

## Future Enhancements

Potential improvements for the system:
- Export data to Excel/PDF
- Advanced search and filtering
- Purchase order approval workflow
- Email notifications
- Inventory tracking
- Reporting and analytics
- Multi-user roles (Admin, Manager, User)
- File attachments for purchases
- Supplier performance metrics
- Budget management

## License

This project is open source and available for educational purposes.

## Support

For issues or questions, please check the installation steps and troubleshooting guide above.

## Author

Supplier & Purchase Management System - Built with PHP and MySQL