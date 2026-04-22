# Malcolm Lismore Photography Website

A professional, modern, and responsive photography portfolio website built with PHP, HTML, and CSS. This project showcases a stunning portfolio for Malcolm Lismore Photography, specializing in landscapes, wildlife, weddings, and event photography.

## 🌟 Features

### Design & UX
- **Responsive Design**: Fully mobile-responsive layout that works perfectly on all devices
- **Modern Aesthetics**: Professional gradient backgrounds, smooth animations, and elegant UI
- **SEO Optimized**: Meta tags, semantic HTML, and structured content
- **Accessibility**: WCAG compliant with proper color contrast and navigation

### Pages
- **Home** - Hero section with featured gallery and service overview
- **About** - Photographer bio and Why Choose Us section
- **Gallery** - Grid-based photo gallery with hover effects
- **Pricing** - Professional pricing packages with add-ons
- **Contact** - Contact form, business info, and FAQs

### Technical Features
- **PHP Templates**: Reusable header and footer components
- **Dynamic Navigation**: Active page highlighting in navigation
- **Form Validation**: Client-side validation with error handling
- **Smooth Animations**: CSS animations and transitions throughout
- **Professional Typography**: Google Fonts integration (Merriweather + Montserrat)
- **Icon Support**: Font Awesome icons for visual enhancement
- **CSS Variables**: Easy customization with CSS custom properties

## 🎨 Color Scheme

- **Primary Color**: `#1a1a1a` (Dark Black)
- **Secondary Color**: `#d4a574` (Gold/Brown)
- **Accent Color**: `#2c3e50` (Navy Blue)
- **Background**: `#f8f8f8` (Light Gray)

## 📁 Project Structure

```
malcom_website/
├── index.php              # Home page
├── about.php              # About page
├── gallery.php            # Photo gallery
├── pricing.php            # Pricing packages
├── contact.php            # Contact form & info
├── styles.css             # Main stylesheet
├── script.js              # JavaScript functionality
├── includes/
│   ├── header.php         # Header template
│   └── footer.php         # Footer template
├── images/                # Gallery images
├── css/                   # Additional CSS (if needed)
├── js/                    # Additional JS (if needed)
└── README.md             # This file
```

## 🚀 Getting Started

### Prerequisites
- PHP 7.0 or higher
- Web server (Apache, Nginx, etc.)
- Modern web browser

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/malcom-photography-website.git
   cd malcom-photography-website
   ```

2. **Set up local server**
   - Using XAMPP: Place the project in `htdocs` folder
   - Using built-in PHP server: `php -S localhost:8000`

3. **Add your images**
   - Replace placeholder images in the root directory
   - Recommended image sizes: 1200x800px for gallery

4. **Customize content**
   - Edit contact information in `includes/footer.php`
   - Update pricing in `pricing.php`
   - Add your own biography in `about.php`

## 📱 Responsive Breakpoints

- **Desktop**: 1200px and above
- **Tablet**: 768px to 1199px
- **Mobile**: Below 768px
- **Small Mobile**: Below 480px

## 🎯 Customization

### Change Colors
Edit the CSS variables in `styles.css`:
```css
:root {
    --primary-color: #1a1a1a;
    --secondary-color: #d4a574;
    /* ... other variables ... */
}
```

### Update Fonts
The project uses Google Fonts. To change:
1. Update the font imports in `includes/header.php`
2. Modify font declarations in `styles.css`

### Modify Typography
All heading and text sizes are defined in `styles.css` and easily customizable.

## 🔧 Features in Detail

### Navigation
- Sticky header that remains visible while scrolling
- Active page indicator with underline animation
- Mobile hamburger menu (ready for mobile implementation)
- Branded logo with camera icon

### Hero Section
- Full-screen background image with overlay
- Animated fade-in effect
- Call-to-action buttons for gallery and contact

### Gallery
- Responsive grid layout (3 columns on desktop, 1 on mobile)
- Hover zoom effect on images
- Image error handling with placeholder
- SEO-friendly alt text

### Contact Form
- Client-side validation
- Professional styling
- FAQ section with expandable details
- Integrated contact information display

### Pricing Tables
- Multiple service categories
- Featured "popular" package highlighting
- Feature lists with checkmarks
- Add-on options section

### Footer
- Multi-column layout
- Quick links and services
- Social media integration
- Copyright and year auto-update with PHP

## 📧 Setting Up Contact Form

The contact form is currently set up for display. To make it functional:

1. Add a backend email handler (PHP mail or sendmail)
2. Update the form action in `contact.php`
3. Add CSRF protection for security
4. Implement server-side validation

Example PHP mail setup:
```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = 'info@malcolmphoto.com';
    $subject = 'New Photography Inquiry';
    $message = $_POST['message'];
    mail($to, $subject, $message);
}
?>
```

## 🌐 Browser Support

- Chrome (Latest)
- Firefox (Latest)
- Safari (Latest)
- Edge (Latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## 🎓 Learning Points

This project demonstrates:
- Professional web design practices
- PHP template inheritance
- Responsive CSS Grid and Flexbox
- CSS animations and transitions
- JavaScript form handling
- SEO best practices
- Accessibility compliance
- Mobile-first design approach

## 📝 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 👤 Author

Malcolm Lismore Photography Website | Built by Web Developer

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📞 Support

For support, email info@malcolmphoto.com or open an issue on GitHub.

## 🎉 Credits

- **Icons**: Font Awesome
- **Fonts**: Google Fonts
- **Design Inspiration**: Modern photography portfolio trends
- **Technologies**: PHP, HTML5, CSS3, JavaScript

---

**Note**: This is an academic web development project showcasing professional design patterns, responsive layout, and clean code practices. Feel free to use as a portfolio piece or learning resource.
