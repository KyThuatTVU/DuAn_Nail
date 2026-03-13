# J.Aesthetic Website - Setup Guide

## Quick Start

### Step 1: Database Setup

1. Open your MySQL client (phpMyAdmin, MySQL Workbench, or command line)

2. Create the database and import the schema:
   ```sql
   SOURCE database_schema.sql;
   ```

3. (Optional) Add sample data:
   ```sql
   SOURCE database_seed.sql;
   ```

### Step 2: Environment Configuration

1. Copy `.env.example` to `.env`:
   ```bash
   cp .env.example .env
   ```

2. Edit `.env` with your database credentials:
   ```
   DB_HOST=localhost
   DB_USER=root
   DB_PASSWORD=your_password
   DB_NAME=nail_booking_db
   ```

### Step 3: Web Server Configuration

#### For Apache:
- Ensure `mod_rewrite` is enabled
- `.htaccess` file is already included for URL rewriting
- Set document root to the project directory

#### For Nginx:
Add this to your server block:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### Step 4: File Permissions

```bash
chmod 755 app/
chmod 755 public/
chmod 755 config/
```

### Step 5: Access the Website

- **Frontend**: `http://localhost/`
- **Admin Dashboard**: `http://localhost/admin`
- **Services**: `http://localhost/services`
- **Booking**: `http://localhost/booking`
- **Gallery**: `http://localhost/gallery`
- **About**: `http://localhost/about`
- **Contact**: `http://localhost/contact`

## Features Overview

### Public Features
- ✅ Responsive homepage with hero section
- ✅ Services listing with pricing in AUD
- ✅ Gallery with hover effects
- ✅ Online booking system
- ✅ About page with company story
- ✅ Contact form
- ✅ Dark mode toggle
- ✅ Mobile-friendly design

### Admin Features
- ✅ Dashboard with statistics
- ✅ Booking management
- ✅ Service management
- ✅ Gallery management

## Customization

### Change Store Information
Edit the store details in the database:
```sql
UPDATE stores SET 
    store_name = 'Your Salon Name',
    phone = 'Your Phone',
    email = 'Your Email',
    address = 'Your Address'
WHERE store_id = 1;
```

### Add/Edit Services
Use the admin panel or insert directly:
```sql
INSERT INTO services (store_id, service_name, description, price, duration_minutes) 
VALUES (1, 'Service Name', 'Description', 75.00, 60);
```

### Upload Gallery Images
1. Upload images to the `public/images/gallery/` directory
2. Add entries to the database:
```sql
INSERT INTO gallery_images (store_id, image_url, image_title, description, display_order) 
VALUES (1, '/public/images/gallery/image.jpg', 'Title', 'Description', 1);
```

### Customize Colors
Edit the Tailwind color classes in the components:
- Primary color: `amber-600` (change to your preferred color)
- Dark mode: Already configured in `layout.php`

## Troubleshooting

### 404 Errors
- Ensure `.htaccess` is enabled in Apache
- Check that `mod_rewrite` is loaded
- Verify document root is set correctly

### Database Connection Errors
- Check `.env` file has correct credentials
- Ensure MySQL server is running
- Verify database exists: `SHOW DATABASES;`

### Dark Mode Not Working
- Check browser localStorage is enabled
- Clear browser cache and try again
- Check browser console for JavaScript errors

### Images Not Loading
- Verify image paths are correct
- Check file permissions on image directories
- Ensure images exist in the specified location

## Performance Tips

1. **Optimize Images**: Compress gallery images before uploading
2. **Enable Caching**: Configure browser caching in `.htaccess`
3. **Database Indexes**: Already included in schema for common queries
4. **CDN**: Consider using Tailwind CSS from a CDN (already configured)

## Security Checklist

- [ ] Change default database password
- [ ] Set strong `.env` values
- [ ] Enable HTTPS in production
- [ ] Implement CSRF protection
- [ ] Add rate limiting to booking form
- [ ] Validate all user inputs
- [ ] Use prepared statements (already implemented)
- [ ] Keep PHP and MySQL updated

## Deployment

### For Production:
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Use HTTPS
4. Set proper file permissions (644 for files, 755 for directories)
5. Configure proper error logging
6. Set up automated backups
7. Use environment-specific database credentials

## Support

For issues or questions:
- Email: info@jaesthetic.com.au
- Phone: (02) 9879 1234

## Next Steps

1. Customize store information
2. Add your services and pricing
3. Upload gallery images
4. Test booking system
5. Configure email notifications (optional)
6. Set up payment gateway (optional)
7. Deploy to production

---

**Last Updated**: March 2026
**Version**: 1.0
