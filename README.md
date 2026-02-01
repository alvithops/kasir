# 🛒 Kasir - Point of Sale (POS) System

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-red.svg" alt="Laravel Version">
  <img src="https://img.shields.io/badge/PHP-8.2+-blue.svg" alt="PHP Version">
  <img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License">
</p>

## 📋 About This Project

**Kasir** is a modern Point of Sale (POS) system built with Laravel 12. This application is designed to streamline retail operations, manage inventory, process transactions, and generate comprehensive sales reports. With an intuitive interface and robust backend, Kasir helps businesses manage their daily operations efficiently.

### ✨ Key Features

- 🛍️ **Sales Transaction Management** - Fast and efficient checkout process
- 📦 **Inventory Management** - Track stock levels and product information
- 👥 **Customer Management** - Maintain customer database and purchase history
- 📊 **Sales Reporting** - Comprehensive analytics and reporting tools
- 🔐 **User Authentication** - Secure multi-user access with role-based permissions
- 💰 **Payment Processing** - Support for multiple payment methods
- 🧾 **Receipt Generation** - Automatic receipt printing and digital copies
- 📱 **Responsive Design** - Works seamlessly on desktop and mobile devices

## 🚀 Technology Stack

This project is built using modern web technologies:

- **Backend Framework**: Laravel 12.x
- **PHP Version**: 8.2+
- **Database**: SQLite (default) / MySQL / PostgreSQL
- **Frontend**: Blade Templates with Vite
- **CSS Framework**: Tailwind CSS (optional)
- **JavaScript**: Vanilla JS / Alpine.js
- **Package Manager**: Composer & NPM

## 📦 Installation

### Prerequisites

Before you begin, ensure you have the following installed:

- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite / MySQL / PostgreSQL

### Step-by-Step Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd kasir
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure your database**
   
   Edit the `.env` file and set your database credentials:
   ```env
   DB_CONNECTION=sqlite
   # DB_DATABASE=/absolute/path/to/database.sqlite
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed the database (optional)**
   ```bash
   php artisan db:seed
   ```

8. **Build frontend assets**
   ```bash
   npm run build
   ```

9. **Start the development server**
   ```bash
   php artisan serve
   ```

   The application will be available at `http://localhost:8000`

### Quick Setup (Alternative)

Use the built-in setup script:

```bash
composer run setup
```

This will automatically:
- Install all dependencies
- Copy environment file
- Generate application key
- Run migrations
- Build frontend assets

## 🎯 Usage

### Development Mode

Run all development services concurrently:

```bash
composer run dev
```

This will start:
- Laravel development server
- Queue worker
- Log viewer (Pail)
- Vite development server

### Running Tests

Execute the test suite:

```bash
composer run test
# or
php artisan test
```

## 📁 Project Structure

```
kasir/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Application controllers
│   │   └── Middleware/      # Custom middleware
│   ├── Models/              # Eloquent models
│   └── Providers/           # Service providers
├── database/
│   ├── migrations/          # Database migrations
│   ├── seeders/             # Database seeders
│   └── factories/           # Model factories
├── resources/
│   ├── views/               # Blade templates
│   ├── css/                 # Stylesheets
│   └── js/                  # JavaScript files
├── routes/
│   ├── web.php              # Web routes
│   └── console.php          # Console routes
├── public/                  # Public assets
├── storage/                 # Application storage
└── tests/                   # Test files
```

## 🗄️ Database Schema

### Core Tables

- **users** - System users and authentication
- **products** - Product catalog and inventory
- **categories** - Product categories
- **customers** - Customer information
- **transactions** - Sales transactions
- **transaction_items** - Transaction line items
- **payments** - Payment records

## 🔐 Authentication & Authorization

The system supports role-based access control with the following roles:

- **Admin** - Full system access
- **Cashier** - Process sales and view reports
- **Manager** - Manage inventory and view analytics

## 🛠️ Configuration

### Environment Variables

Key environment variables to configure:

```env
APP_NAME=Kasir
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=sqlite
DB_DATABASE=/path/to/database.sqlite

MAIL_MAILER=smtp
# Add your mail configuration
```

## 📊 Features Roadmap

- [x] Basic POS functionality
- [x] User authentication
- [ ] Product management
- [ ] Inventory tracking
- [ ] Customer management
- [ ] Sales reporting
- [ ] Multi-payment support
- [ ] Receipt printing
- [ ] Barcode scanning
- [ ] Export reports (PDF/Excel)
- [ ] Dashboard analytics
- [ ] Multi-store support

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Coding Standards

- Follow PSR-12 coding standards
- Write meaningful commit messages
- Add tests for new features
- Update documentation as needed

## 🧪 Testing

Run the test suite:

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/ProductTest.php

# Run with coverage
php artisan test --coverage
```

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Development Team

- **Developer**: Your Name
- **Email**: alvithops@gmail.com
- **GitHub**: [@alvithops](https://github.com/alvithops)

## 📞 Support

If you encounter any issues or have questions:

- Create an issue on GitHub
- Contact: alvithops@gmail.com

## 🙏 Acknowledgments

- [Laravel Framework](https://laravel.com) - The PHP framework for web artisans
- [Tailwind CSS](https://tailwindcss.com) - A utility-first CSS framework
- All contributors who have helped this project

---

<p align="center">Made with ❤️ using Laravel</p>
