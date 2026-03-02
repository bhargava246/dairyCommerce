# PHP eCommerce Store

A simple, clean eCommerce solution built with PHP and MongoDB, designed for Replit deployment.

## Features

### 🔐 Authentication System
- User registration and login
- Password hashing with bcrypt
- JWT token authentication
- HTTP-only cookie storage
- Role-based access (user/admin)

### 🛒 eCommerce Features
- Product listing and details
- Shopping cart (session-based)
- Simple checkout process
- Order management
- Stock tracking

### 👑 Admin Panel
- Admin dashboard with statistics
- Product management (add/edit/delete)
- Order management
- Basic analytics

### 💳 Payment Integration
- Mock PhonePe payment service
- Ready for real API integration
- Transaction tracking

### 📊 Google Sheets Integration
- Mock service for order logging
- Ready for real Google Sheets API

## Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MongoDB Atlas
- **Authentication**: JWT with firebase/php-jwt
- **Frontend**: Bootstrap 5 + Vanilla JS
- **Dependencies**: Composer (minimal)

## Setup Instructions for Replit

### 1. Environment Setup

1. Create a new PHP Repl in Replit
2. Copy all project files to your Repl
3. Install dependencies:
   ```bash
   composer install
   ```

### 2. Database Setup

1. Create a MongoDB Atlas account (free tier)
2. Create a new cluster and database named `ecommerce`
3. Get your connection string
4. Create a `.env` file based on `.env.example`
5. Update the `MONGODB_URI` with your connection string

### 3. Configuration

Update your `.env` file:
```env
MONGODB_URI=mongodb+srv://username:password@cluster.mongodb.net/ecommerce?retryWrites=true&w=majority
JWT_SECRET=your-super-secret-jwt-key-change-this-in-production
PHONEPE_MERCHANT_ID=your-phonepe-merchant-id
PHONEPE_SALT_KEY=your-phonepe-salt-key
GOOGLE_SERVICE_ACCOUNT_JSON={"type":"service_account","project_id":"your-project"}
```

### 4. Running the Application

1. In Replit, click the "Run" button
2. The built-in PHP server will start
3. Access your application via the provided URL

### 5. Create Admin User

To create an admin user, you can either:

1. Register normally and manually update the user role in MongoDB
2. Or modify the registration controller temporarily to create admin users

## Project Structure

```
/
├── public/
│   ├── index.php          # Main router
│   └── .htaccess          # URL rewriting
├── app/
│   ├── controllers/       # Application controllers
│   ├── models/           # Database models
│   ├── middleware/       # Authentication middleware
│   └── services/         # Business logic services
├── config/
│   ├── database.php      # Database connection
│   └── jwt.php           # JWT helper functions
├── views/
│   ├── layouts/          # Header/footer templates
│   ├── auth/            # Login/register pages
│   ├── products/        # Product pages
│   ├── cart/            # Shopping cart pages
│   └── admin/           # Admin panel pages
├── composer.json         # Dependencies
├── .env.example         # Environment variables template
└── README.md           # This file
```

## Key Features Explained

### Authentication Flow
1. User registers/logs in
2. JWT token generated and stored in HTTP-only cookie
3. Middleware validates token on protected routes
4. Role-based access control for admin features

### Shopping Cart
- Session-based cart storage
- Persistent across page loads
- Quantity management
- Stock validation

### Payment Processing
- Mock PhonePe integration
- 90% success rate for demo purposes
- Transaction ID generation
- Order status updates

### Admin Features
- Dashboard with key metrics
- Product CRUD operations
- Order management
- Simple analytics

## Security Features

- Password hashing with bcrypt
- JWT token authentication
- HTTP-only cookies
- Input validation and sanitization
- CSRF protection ready
- SQL injection prevention (NoSQL)

## Extending the Application

### Adding Real Payment Integration

1. Update `app/services/PaymentService.php`
2. Implement actual PhonePe API calls
3. Handle webhooks for payment confirmation

### Adding Google Sheets Integration

1. Update `app/services/GoogleSheetsService.php`
2. Add Google Sheets API credentials
3. Implement actual spreadsheet operations

### Adding More Features

- Email notifications
- Product categories
- User profiles
- Order history
- Product reviews
- Inventory alerts

## Troubleshooting

### Common Issues

1. **Database Connection Failed**
   - Check MongoDB Atlas connection string
   - Ensure IP whitelist includes 0.0.0.0/0 for Replit
   - Verify database name matches

2. **JWT Errors**
   - Ensure JWT_SECRET is set in .env
   - Check cookie settings for HTTPS

3. **Composer Issues**
   - Run `composer install` in Replit shell
   - Check PHP version compatibility

### Development Tips

- Use Replit's built-in database viewer for MongoDB
- Enable error reporting during development
- Use browser developer tools for debugging
- Check Replit logs for server errors

## License

This project is open source and available under the MIT License.

## Contributing

Feel free to submit issues and enhancement requests!