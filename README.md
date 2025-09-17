# Online Voting System

A secure and user-friendly online voting system built with PHP and MySQL.

## Features

- **User Authentication**
  - Voter registration with email verification
  - Secure login/logout system
  - Password reset functionality
  - Role-based access control (Admin, Voter)

- **Admin Panel**
  - Create, edit, and delete elections
  - Add/remove candidates
  - Set election start/end dates
  - View real-time results
  - Manage voter accounts
  - Generate election reports

- **Voter Dashboard**
  - View active elections
  - Cast vote (one vote per election)
  - View voting history
  - Check election results

- **Security Features**
  - Password hashing
  - SQL injection prevention
  - XSS protection
  - CSRF protection
  - Session management

## Requirements

- PHP 8.0 or higher
- MySQL 8.0 or higher
- Apache/Nginx web server
- Composer (for dependency management)

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/onlinevotingSystem.git
   cd onlinevotingSystem
   ```

2. **Create a MySQL database**
   ```sql
   CREATE DATABASE online_voting_system;
   ```

3. **Import the database schema**
   ```bash
   mysql -u username -p online_voting_system < database/schema.sql
   ```

4. **Configure the database connection**
   Edit `config/database.php` with your database credentials:
   ```php
   define('DB_SERVER', 'localhost');
   define('DB_USERNAME', 'your_username');
   define('DB_PASSWORD', 'your_password');
   define('DB_NAME', 'online_voting_system');
   ```

5. **Set up the web server**
   - Point your web server's document root to the `public` directory
   - Make sure the `uploads` directory is writable by the web server
   - Enable URL rewriting in your web server configuration

6. **Set file permissions**
   ```bash
   chmod -R 755 .
   chmod -R 777 uploads/
   ```

7. **Access the application**
   - Open your browser and navigate to `http://localhost/onlinevotingSystem`
   - Login with the default admin credentials:
     - Email: admin@example.com
     - Password: admin123

## Project Structure

```
onlinevotingSystem/
├── admin/                  # Admin panel files
│   ├── includes/           # Admin includes (header, footer, etc.)
│   └── dashboard.php       # Admin dashboard
├── auth/                   # Authentication files
│   ├── login.php           # Login page
│   ├── register.php        # Registration page
│   └── logout.php          # Logout handler
├── config/                 # Configuration files
│   └── database.php        # Database configuration
├── database/               # Database files
│   └── schema.sql          # Database schema
├── includes/               # Global includes
│   └── functions.php       # Global functions
├── uploads/                # Uploaded files
│   └── profiles/           # User profile pictures
├── vendor/                 # Third-party libraries
├── voter/                  # Voter panel files
│   ├── includes/           # Voter includes
│   ├── dashboard.php       # Voter dashboard
│   ├── profile.php         # Voter profile
│   └── change-password.php # Change password
├── .htaccess              # Apache configuration
└── index.php              # Entry point
```

## Security

- Always keep the application up to date
- Use strong passwords
- Enable HTTPS in production
- Regularly backup your database
- Keep your server software updated
- Monitor logs for suspicious activity

## Contributing

1. Fork the repository
2. Create a new branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Acknowledgments

- [Bootstrap](https://getbootstrap.com/)
- [Font Awesome](https://fontawesome.com/)
- [jQuery](https://jquery.com/)
- [SB Admin 2](https://startbootstrap.com/theme/sb-admin-2)

## Support

For support, email support@example.com or join our Discord channel.
