# EduSolve AI - Syllabus Aware Doubt Resolver

A production-ready SaaS web application for AI-powered academic doubt resolution.

## Features

- 🎓 **Syllabus-Aware AI**: Get answers tailored to your specific curriculum
- 📝 **Smart Q&A**: Ask questions and receive detailed explanations
- 💎 **Pro Plan**: Step-by-step explanations, viva questions, and exam-ready answers
- 💳 **Payment System**: Simulated payment system ready for Stripe integration
- 🔐 **Secure**: CSRF protection, SQL injection prevention, password hashing
- 📱 **Responsive**: Mobile-first design with glassmorphism UI
- 🎨 **Modern UI**: Dark theme with smooth animations

## Tech Stack

- **Frontend**: HTML5, CSS3 (Glassmorphism + Dark Theme), Vanilla JavaScript
- **Backend**: Core PHP (MVC-style structure)
- **Database**: MySQL
- **AI**: OpenAI API (GPT-4o-mini)

## Folder Structure

```
/edusolve
├── api/
│   ├── ask.php           # AI question handling
│   └── payment.php       # Payment processing
├── assets/
│   ├── css/
│   │   ├── style.css     # Main styles
│   │   └── animations.css # Animations
│   └── js/
│       ├── main.js       # Core functionality
│       ├── auth.js       # Authentication
│       └── dashboard.js  # Dashboard
├── database/
│   └── schema.sql        # Database schema
├── includes/
│   ├── config.php        # Configuration
│   ├── db.php            # Database connection
│   ├── auth.php          # Authentication
│   ├── csrf.php          # CSRF protection
│   └── openai.php        # OpenAI integration
├── public/
│   ├── index.php         # Landing page
│   ├── login.php         # Login page
│   ├── signup.php        # Signup page
│   ├── dashboard.php     # User dashboard
│   ├── logout.php        # Logout handler
│   ├── upgrade.php       # Plan upgrade
│   └── payment_success.php # Payment success
├── .env                  # Environment variables
├── .htaccess            # Security config
└── README.md            # This file
```

## Setup Instructions

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer (optional)
- OpenAI API Key

### Step 1: Database Setup

1. Open MySQL (via phpMyAdmin, MySQL Workbench, or command line)
2. Create a new database:
   
```
sql
   CREATE DATABASE edusolve_ai;
   
```
3. Import the schema:
   
```
bash
   mysql -u root -p edusolve_ai < database/schema.sql
   
```

### Step 2: Configuration

1. Copy `.env.example` to `.env` (or edit the existing .env file)
2. Update the following values in `.env`:

```
env
# Database
DB_HOST=localhost
DB_NAME=edusolve_ai
DB_USER=root
DB_PASS=your_password

# OpenAI
OPENAI_API_KEY=your_openai_api_key_here

# Security (generate random strings)
SESSION_SECRET=your_session_secret
CSRF_TOKEN_SECRET=your_csrf_secret
```

### Step 3: Get OpenAI API Key

1. Go to [OpenAI Platform](https://platform.openai.com/)
2. Create an account or sign in
3. Navigate to API Keys
4. Create a new secret key
5. Copy it to your `.env` file

### Step 4: Local Development Server

#### Option A: PHP Built-in Server

```
bash
cd /edusolve
php -S localhost:8000 router.php
```

Then visit: `http://localhost:8000`

#### Option B: XAMPP/WAMP

1. Move the `edusolve` folder to your web server's document root:
   - XAMPP: `C:\xampp\htdocs\edusolve`
   - WAMP: `C:\wamp\www\edusolve`

2. Update database credentials in `.env`

3. Visit: `http://localhost/edusolve`

## Deployment Guide for Hostinger

### Step 1: Prepare Your Files

1. Zip all the files except `.env` (we'll create it on server)
2. Make sure to include all folders

### Step 2: Upload to Hostinger

1. Login to [Hostinger](https://www.hostinger.com/)
2. Go to **Files** → **File Manager**
3. Navigate to **public_html**
4. Click **Upload** and select your zip file
5. Extract the files

### Step 3: Create Database

1. Go to **Databases** → **MySQL Databases**
2. Create a new database
3. Create a new user and assign it to the database
4. Note down: Database name, username, password

### Step 4: Configure Environment

1. In File Manager, create a new file `.env` in the root folder
2. Add your configuration:

```
env
DB_HOST=localhost
DB_NAME=your_database_name
DB_USER=your_database_user
DB_PASS=your_database_password
APP_NAME=EduSolve AI
APP_URL=https://yourdomain.com
APP_ENV=production
OPENAI_API_KEY=your_openai_api_key
SESSION_SECRET=generate_random_string
CSRF_TOKEN_SECRET=generate_random_string
```

### Step 5: Import Database

1. Go to **Databases** → **phpMyAdmin**
2. Select your database
3. Click **Import**
4. Upload `database/schema.sql`

### Step 6: Update URLs in Files

Since we're using a different URL structure, update the `APP_URL` in `.env`:

```
env
APP_URL=https://yourdomain.com
```

### Step 7: Test

Visit `https://yourdomain.com`

## Stripe Integration (Future)

The payment system is currently simulated. To integrate Stripe:

1. Install Stripe PHP library:
   
```
bash
   composer require stripe/stripe-php
   
```

2. Update `api/payment.php` to use Stripe API

3. Add Stripe webhook endpoint

## Security Notes

- Never commit `.env` to version control
- Keep PHP and MySQL updated
- Use strong passwords
- Enable HTTPS in production
- Review `.htaccess` settings

## Troubleshooting

### Blank Page
- Check PHP error logs
- Verify database credentials
- Ensure all required extensions are enabled

### Database Connection Error
- Verify MySQL is running
- Check credentials in `.env`
- Ensure database exists

### API Errors
- Verify OpenAI API key is correct
- Check API quota/balance
- Review error logs

## License

MIT License - Feel free to use this project for learning or commercial purposes.

## Support

For issues and questions, please open an issue on GitHub.

---

Built with ❤️ using PHP, MySQL, and OpenAI
