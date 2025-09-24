# Portfolio Website

A modern, award-worthy portfolio website built with Laravel 12, Tailwind CSS, and Alpine.js. This portfolio showcases a full-stack developer's skills with a focus on Laravel and MySQL development.

## Features

-   **Modern Design**: Inspired by Awwwards.com with creative animations and micro-interactions
-   **Dark/Light Mode**: Toggle between light and dark themes with smooth transitions
-   **Responsive**: Fully responsive design that works on all devices
-   **Performance**: Optimized with Vite for fast loading and smooth animations
-   **Accessibility**: Built with semantic HTML and ARIA roles
-   **Contact Form**: Working contact form with validation and AJAX submission

## Tech Stack

-   **Backend**: Laravel 12
-   **Frontend**: Tailwind CSS, Alpine.js
-   **Build Tool**: Vite
-   **Authentication**: Laravel Breeze
-   **Database**: SQLite (can be easily switched to MySQL)
-   **Animations**: AOS (Animate On Scroll)

## Color Palette

-   **Primary Orange**: #f97316 with complementary shades
-   **Deep Navy**: #1e1b4b for professional contrast
-   **Warm Beige**: #ecc94b for subtle accents
-   **Dark Mode**: Custom dark palette for excellent readability

## Sections

1. **Hero Section**: Eye-catching introduction with profile image and call-to-action
2. **About Section**: Personal story and programming journey timeline
3. **Specialization**: Core skills (Laravel 12, MySQL) and supporting technologies
4. **Projects**: Featured work with project cards and tech stacks
5. **Contact**: Working contact form and social links

## Installation

1. Clone the repository
2. Install dependencies:
    ```bash
    composer install
    npm install
    ```
3. Set up environment:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
4. Run migrations:
    ```bash
    php artisan migrate
    ```
5. Build assets:
    ```bash
    npm run build
    ```
6. Start the server:
    ```bash
    php artisan serve
    ```

## Customization

### Personal Information

Update the following in `resources/views/portfolio/index.blade.php`:

-   Profile image URLs (Unsplash placeholders)
-   Personal information and bio
-   Project details and links
-   Contact information and social links

### Colors

Modify the color palette in `tailwind.config.js`:

-   Primary colors (orange theme)
-   Navy complementary colors
-   Beige accent colors
-   Dark mode colors

### Content

-   Update project information with your actual work
-   Replace placeholder images with your own
-   Modify the programming journey timeline
-   Add your real contact information

## Performance Features

-   **Lazy Loading**: Images load as needed
-   **Smooth Animations**: Hardware-accelerated CSS animations
-   **Optimized Assets**: Vite bundling and minification
-   **Modern CSS**: Tailwind CSS utility-first approach
-   **Minimal JavaScript**: Alpine.js for lightweight interactivity

## Browser Support

-   Modern browsers (Chrome, Firefox, Safari, Edge)
-   Mobile responsive design
-   Progressive enhancement approach

## License

This project is open source and available under the [MIT License](LICENSE).

## Contact

Feel free to reach out if you have any questions or want to collaborate on a project!

-   Email: your.email@example.com
-   GitHub: github.com/yourusername
-   LinkedIn: linkedin.com/in/yourusername
