# J.Aesthetic - Premium Nail Salon Website

A modern, responsive website for J.Aesthetic nail salon in Gladesville, Sydney. Built with HTML, Tailwind CSS, JavaScript, and PHP using the MVC architecture pattern.

## Features

- **Responsive Design**: Mobile-first approach with Tailwind CSS
- **Dark Mode**: Built-in dark mode toggle with localStorage persistence
- **Component-Based**: Reusable components for consistent UI
- **MVC Architecture**: Clean separation of concerns
- **Booking System**: Online appointment booking with available time slots
- **Gallery**: Showcase nail designs and services
- **Admin Dashboard**: Manage bookings, services, and gallery
- **AUD Currency**: All prices displayed in Australian Dollars
- **Sans-Serif Typography**: Clean, modern font stack

## Project Structure

```
nail-salon/
├── app/
│   ├── components/          # Reusable UI components
│   │   ├── Header.php
│   │   ├── Footer.php
│   │   ├── ServiceCard.php
│   │   ├── GalleryImage.php
│   │   ├── Button.php
│   │   └── Alert.php
│   ├── controllers/         # Request handlers
│   │   ├── HomeController.php
│   │   ├── ServiceController.php
│   │   ├── BookingController.php
│   │   ├── GalleryController.php
│   │   ├── PageController.php
│   │   ├── ContactController.php
│   │   └── AdminController.php
│   ├── models/              # Data models
│   │   ├── Service.php
│   │   ├── Booking.php
│   │   ├── Customer.php
│   │   ├── Gallery.php
│   │   └── Store.php
│   ├── views/               # View templates
│   │   ├── layout.php
│   │   ├── home.php
│   │   ├── services.php
│   │   ├── gallery.php
│   │   ├── booking.php
│   │   ├── about.php
│   │   ├── contact.php
│   │   └── admin/
│   │       ├── dashboard.php
│   │       ├── bookings.php
│   │       ├── services.php
│   │       └── gallery.php
│   └── core/                # Core framework files
│       ├── Autoloader.php
│       ├── Router.php
│       ├── Database.php
│       └── Controller.php
├── config/
│   └── database.php         # Database configuration
├── public/
│   ├── css/
│   ├── js/
│   └── images/
├── index.php                # Entry point
├── .htaccess                # URL rewriting
├── .env.example             # Environment variables template
└── database_schema.sql      # Database schema
```

## Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite enabled
- Composer (optional, for dependency management)

### Setup Steps

1. **Clone or download the project**
   ```bash
   git clone <repository-url>
   cd nail-salon
   ```

2. **Create environment file**
   ```bash
   cp .env.example .env
   ```

3. **Configure database in .env**
   ```
   DB_HOST=localhost
   DB_USER=root
   DB_PASSWORD=your_password
   DB_NAME=nail_booking_db
   ```

4. **Create database and import schema**
   ```bash
   mysql -u root -p < database_schema.sql
   ```

5. **Set up web server**
   - Point your web root to the project directory
   - Ensure `.htaccess` is enabled (Apache)
   - For Nginx, configure URL rewriting to `index.php`

6. **Set file permissions**
   ```bash
   chmod 755 app/
   chmod 755 public/
   ```

## Usage

### Public Pages

- **Home** (`/`) - Landing page with featured services and gallery
- **Services** (`/services`) - Complete list of all services
- **Gallery** (`/gallery`) - Portfolio of nail designs
- **About** (`/about`) - Information about J.Aesthetic
- **Booking** (`/booking`) - Online appointment booking
- **Contact** (`/contact`) - Contact form and information

### Admin Pages

- **Dashboard** (`/admin`) - Overview and quick actions
- **Bookings** (`/admin/bookings`) - Manage all bookings
- **Services** (`/admin/services`) - Add/edit/delete services
- **Gallery** (`/admin/gallery`) - Manage gallery images

## Components

### Header Component
Navigation bar with logo, menu links, dark mode toggle, and booking button.

### Footer Component
Footer with company info, quick links, contact details, and social media.

### ServiceCard Component
Displays service information including name, description, price, and duration.

### GalleryImage Component
Image card with hover effects and image details overlay.

### Button Component
Reusable button with multiple styles (primary, secondary, outline) and sizes.

### Alert Component
Dismissible alert messages for success, error, warning, and info states.

## Dark Mode

Dark mode is automatically toggled via the button in the header. The preference is saved to localStorage and persists across sessions.

## Database Schema

The database includes tables for:
- Stores
- Admins
- Services
- Customers
- Bookings
- Gallery Images
- Statistics
- Price History
- Contacts

See `database_schema.sql` for complete schema details.

## Styling

- **Framework**: Tailwind CSS (via CDN)
- **Colors**: Amber/Gold theme with dark mode support
- **Typography**: System sans-serif fonts
- **Responsive**: Mobile-first design with breakpoints at sm, md, lg

## Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Security Considerations

- SQL injection prevention via prepared statements
- XSS protection via htmlspecialchars()
- CSRF protection (to be implemented)
- Input validation on all forms
- Secure password hashing (to be implemented)

## Future Enhancements

- Payment gateway integration
- Email notifications
- SMS reminders
- Staff management
- Service packages
- Loyalty program
- Review system
- Multi-language support

## Support

For issues or questions, contact info@jaesthetic.com.au

## License

All rights reserved © 2026 J.Aesthetic
