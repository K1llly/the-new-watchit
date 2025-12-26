# WatchIt - Movie Recommendation System

**CENG 361 Web Programming Project**
A full-featured movie recommendation platform built with PHP, MySQL, and modern web technologies.

---

## Project Overview

WatchIt is a comprehensive movie recommendation system that allows users to discover movies, rate and review them, create watchlists, and receive personalized recommendations based on collaborative filtering algorithms.

### Key Features

- **User Authentication & Authorization** - Secure login/registration with role-based access control
- **Movie Catalog** - Browse 1000+ movies with detailed information, posters, and metadata
- **Rating & Review System** - 5-star rating system with text reviews and visual chart distributions
- **Personalized Recommendations** - Collaborative filtering algorithm using Pearson correlation
- **Watchlist Management** - Create multiple watchlists with collaborative features
- **Social Features** - Follow users, view their ratings, and compare taste profiles
- **Admin Panel** - Comprehensive dashboard with statistics, charts, and management tools
- **Advanced Search** - Full-text search across titles, descriptions, and cast
- **Real-time Statistics** - Interactive charts showing rating distributions and genre popularity

---

## Technology Stack

### Backend
- **PHP 8.2+** - Server-side programming
- **MySQL 8.0+** - Relational database
- **Composer** - Dependency management
- **MVC Architecture** - Clean separation of concerns

### Frontend
- **HTML5/CSS3** - Modern semantic markup and styling
- **JavaScript (ES6+)** - Interactive features
- **Chart.js 4.4** - Data visualization
- **Responsive Design** - Mobile-first approach

### Libraries & Tools
- **Guzzle HTTP** - HTTP client for API requests
- **PHPMailer** - Email functionality
- **TMDB API** - Movie data integration

---

## Installation Guide

### Prerequisites

- PHP 8.2 or higher
- MySQL 8.0 or higher
- Composer
- Apache/Nginx web server
- XAMPP (recommended for Windows)

### Step 1: Clone/Download Project

```bash
# Place project in web server directory
# For XAMPP: C:\xampp\htdocs\watchit\
# For Linux: /var/www/html/watchit/
```

### Step 2: Install Dependencies

```bash
cd watchit
composer install
```

### Step 3: Database Setup

1. Create database:
```sql
CREATE DATABASE moviedb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Import schema:
```bash
mysql -u root -p moviedb < database/migrations/001_create_tables.sql
```

Or use phpMyAdmin:
- Open http://localhost/phpmyadmin
- Select `moviedb` database
- Go to Import tab
- Choose `database/migrations/001_create_tables.sql`
- Click "Go"

### Step 4: Configure Database Connection

Edit `config/database.php`:

```php
return [
    'host' => 'localhost',
    'database' => 'moviedb',
    'username' => 'root',
    'password' => '',  // Your MySQL password
    'charset' => 'utf8mb4'
];
```

### Step 5: Import Movie Data

```bash
php import-tmdb-1000.php
```

This will:
- Fetch 1000 real movies from TMDB API
- Import genres and movie metadata
- Generate sample ratings and reviews

### Step 6: Start Application

**Using XAMPP:**
1. Start Apache and MySQL in XAMPP Control Panel
2. Visit: http://localhost/watchit/public

**Using PHP Built-in Server:**
```bash
php -S localhost:8000 -t public
```
Visit: http://localhost:8000

---

## Database Schema

### Core Tables

**users** - User accounts and profiles
- Authentication (username, email, password_hash)
- Profile data (display_name, bio, avatar)
- Roles (user, admin)

**movies** - Movie catalog
- Basic info (title, description, release_year)
- Media (poster_path, backdrop_path, trailer_url)
- Statistics (average_rating, total_ratings, popularity_score)

**ratings** - User ratings and reviews
- Star ratings (1-5)
- Text reviews
- Timestamps

**watchlists** - User watchlists
- Public/private visibility
- Collaborative features
- Share tokens

**genres** - Movie categories
- Name, slug, description
- Icon for UI display

### Supporting Tables

**movie_genres** - Movie-genre relationships (junction table)
**watchlist_items** - Movies in watchlists
**watchlist_collaborators** - Collaborative watchlist access
**follows** - Social following relationships
**user_favorites** - User's top 5 favorite movies
**watched_movies** - Watch history tracking
**sessions** - User session management
**user_activity_log** - Activity tracking for analytics
**daily_statistics** - Aggregated daily metrics
**user_similarity_cache** - Recommendation algorithm cache
**movie_recommendations_cache** - Pre-calculated recommendations

### Database Triggers

Automatic updates for denormalized data:
- `update_movie_stats_after_rating_insert`
- `update_movie_stats_after_rating_update`
- `update_movie_stats_after_rating_delete`
- `update_watchlist_count_after_insert`
- `update_watchlist_count_after_delete`

---

## Project Structure

```
watchit/
├── config/                 # Configuration files
│   ├── constants.php      # App constants
│   └── database.php       # Database config
│
├── database/              # Database files
│   ├── migrations/        # SQL migration files
│   └── seeds/            # Seed data scripts
│
├── public/               # Public web root
│   ├── index.php        # Front controller
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript files
│   └── assets/          # Images, fonts
│
├── src/                  # Application source code
│   ├── Controllers/     # Request handlers
│   │   ├── Admin/      # Admin panel controllers
│   │   ├── AuthController.php
│   │   ├── MovieController.php
│   │   └── ...
│   │
│   ├── Core/            # Core framework classes
│   │   ├── Router.php
│   │   ├── Request.php
│   │   ├── Response.php
│   │   ├── Database.php
│   │   └── Controller.php
│   │
│   ├── Middleware/      # HTTP middleware
│   │   ├── AuthMiddleware.php
│   │   ├── AdminMiddleware.php
│   │   └── CsrfMiddleware.php
│   │
│   ├── Repositories/    # Data access layer
│   │   ├── UserRepository.php
│   │   ├── MovieRepository.php
│   │   └── ...
│   │
│   ├── Services/        # Business logic
│   │   ├── AuthService.php
│   │   ├── RecommendationService.php
│   │   └── ...
│   │
│   └── Helpers/         # Helper functions
│       └── helpers.php
│
├── views/               # View templates
│   ├── layouts/        # Layout templates
│   ├── partials/       # Reusable components
│   ├── movies/         # Movie views
│   ├── admin/          # Admin panel views
│   └── ...
│
├── vendor/             # Composer dependencies
├── composer.json       # PHP dependencies
├── import-tmdb-1000.php # Movie import script
└── README.md          # This file
```

---

## Features Documentation

### 1. User Authentication

- **Registration**: Username, email, password validation
- **Login**: Session-based authentication
- **Password Security**: Bcrypt hashing
- **CSRF Protection**: Token-based protection on all forms
- **Remember Me**: Persistent login functionality

### 2. Movie Browsing

- **Home Page**: Featured and trending movies
- **Movies Page**: Paginated catalog with filters
- **Genre Filtering**: Browse by genre categories
- **Search**: Full-text search across movie data
- **Movie Details**: Complete information with similar movies

### 3. Rating & Review System

- **5-Star Ratings**: Quick rating from any page
- **Text Reviews**: Detailed reviews with character limit
- **Rating Distribution**: Visual charts showing rating breakdowns
- **User Reviews**: View all reviews for a movie
- **Edit/Delete**: Users can update their own ratings

### 4. Recommendation Engine

**Algorithm**: Collaborative Filtering with Pearson Correlation

**Process**:
1. Find users with similar rating patterns
2. Calculate similarity scores using Pearson correlation
3. Predict ratings for unwatched movies
4. Rank by predicted rating and confidence score

**Requirements**:
- Minimum 5 ratings to receive recommendations
- Caching for performance optimization

### 5. Watchlist Management

- **Multiple Lists**: Create unlimited watchlists
- **Public/Private**: Control visibility
- **Collaborative**: Invite other users
- **Drag & Drop**: Reorder movies (position tracking)
- **Notes**: Add personal notes to each movie
- **Activity Log**: Track all watchlist changes

### 6. Social Features

- **Follow Users**: Build a social network
- **Profile Pages**: View other users' ratings and lists
- **Taste Comparison**: Compare your ratings with others
- **Activity Feed**: See what friends are watching

### 7. Admin Panel

**Dashboard**:
- Total users, movies, ratings statistics
- Recent activity feed
- Top-rated movies
- Most active users

**User Management**:
- View all users
- Promote/demote admins
- Deactivate accounts
- View user statistics

**Movie Management**:
- Add new movies manually
- Edit existing movies
- Update genres
- View movie statistics

**Statistics Page**:
- Interactive charts (Chart.js)
- Rating distribution visualization
- Genre popularity trends
- Engagement metrics

---

## API Endpoints

### Authentication
- `POST /login` - User login
- `POST /register` - User registration
- `POST /logout` - User logout

### Movies
- `GET /movies` - List all movies
- `GET /movies/{slug}` - Movie details
- `GET /movies/search?q=query` - Search movies
- `GET /movies/genre/{slug}` - Movies by genre

### Ratings
- `POST /api/ratings` - Submit rating
- `PUT /api/ratings/{movieId}` - Update rating
- `DELETE /api/ratings/{movieId}` - Delete rating
- `GET /api/movies/{movieId}/reviews` - Get reviews

### Watchlists
- `GET /watchlists` - User's watchlists
- `POST /watchlists` - Create watchlist
- `PUT /watchlists/{id}` - Update watchlist
- `DELETE /watchlists/{id}` - Delete watchlist
- `POST /api/watchlists/{id}/movies` - Add movie
- `DELETE /api/watchlists/{id}/movies/{movieId}` - Remove movie

### Admin
- `GET /admin` - Admin dashboard
- `GET /admin/statistics` - Detailed statistics
- `GET /admin/statistics/data?type={type}` - Chart data (AJAX)
- `GET /admin/users` - User management
- `GET /admin/movies` - Movie management

---

## Security Features

1. **SQL Injection Prevention**: Prepared statements with PDO
2. **XSS Protection**: Output escaping with htmlspecialchars
3. **CSRF Protection**: Token validation on all forms
4. **Password Security**: Bcrypt hashing with cost factor 12
5. **Session Security**: HTTPOnly and Secure flags
6. **Input Validation**: Server-side validation on all inputs
7. **Authorization**: Role-based access control
8. **Error Handling**: Custom error pages, no sensitive info exposure

---

## Performance Optimizations

1. **Database Indexing**: Optimized indexes on frequently queried columns
2. **Query Optimization**: Efficient JOIN operations and aggregate functions
3. **Caching**: Recommendation and similarity score caching
4. **Lazy Loading**: Pagination for large datasets
5. **Asset Optimization**: Minified CSS/JS (production ready)
6. **Database Triggers**: Automatic statistics updates
7. **CDN**: Chart.js loaded from CDN

---

## Testing

### Test Accounts

**Admin Account**:
- Username: `admin`
- Email: `admin@example.com`
- Password: `admin123`

**Regular Users**:
- 100+ test users with realistic usernames
- Pre-generated ratings and reviews
- Sample watchlists

### Test Data

- 1000 real movies from TMDB
- 39,000+ ratings
- 2,800+ text reviews
- Diverse genre distribution

---

## Development Notes

### MVC Architecture

**Models** (Repositories): Data access layer
- Direct database interaction
- Query building and execution
- Data mapping

**Views** (Templates): Presentation layer
- PHP template files
- HTML/CSS/JavaScript
- Reusable components

**Controllers**: Business logic layer
- Request handling
- Service orchestration
- Response generation

### Design Patterns Used

1. **Singleton**: Database connection
2. **Repository Pattern**: Data access abstraction
3. **Service Layer**: Business logic separation
4. **Front Controller**: Single entry point routing
5. **Dependency Injection**: Loose coupling

### Code Quality

- **PSR-12**: PHP coding standards
- **Type Declarations**: Strict typing enabled
- **Documentation**: PHPDoc comments
- **Error Handling**: Try-catch blocks and custom exceptions
- **Validation**: Input sanitization and validation

---

## Browser Compatibility

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS Safari, Chrome Mobile)

---

## Known Limitations

1. Movie posters require internet connection (TMDB CDN)
2. Recommendation quality depends on rating quantity
3. Session-based authentication (no OAuth)
4. Single database server (no replication)

---

## Future Enhancements

- Email notifications for watchlist activities
- Advanced filtering (year range, duration, rating)
- User-generated movie lists (beyond watchlists)
- Comment system on reviews
- Movie trailers embedded player
- Export watchlists to CSV/PDF
- Dark mode theme toggle
- Progressive Web App (PWA) features

---

## Credits

**Data Sources**:
- Movie data: The Movie Database (TMDB) API
- Movie posters: TMDB image CDN

**Libraries**:
- Chart.js for data visualization
- Composer for dependency management
- Guzzle for HTTP requests

---

## License

This project is created for educational purposes as part of CENG 361 Web Programming course.

---

## Contact

For questions or issues related to this project, please refer to the course instructor.

**Project Version**: 1.0.0
**Last Updated**: December 2024
**Course**: CENG 361 - Web Programming
**Academic Year**: 2024-2025
