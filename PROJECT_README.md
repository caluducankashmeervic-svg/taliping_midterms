# Twitter Clone - Social Media Application

A fully-featured Twitter-like social media application built with Laravel 11, showcasing modern web development practices with user authentication, real-time interactions, and responsive design.

## 📋 Project Description

This Twitter Clone is a comprehensive social media platform that allows users to share short messages (tweets), interact with other users' content through likes, and maintain their own profiles. The application demonstrates full CRUD operations, authentication, authorization, and relationship management in a Laravel environment.

## ✨ Features Implemented

### Core Features

#### 1. User Authentication
- ✅ **User Registration**: Complete registration system with name, email, and password
- ✅ **User Login/Logout**: Secure authentication with session management
- ✅ **Protected Routes**: Middleware protection ensuring only authenticated users can tweet and like
- ✅ **Password Security**: BCrypt hashing for password storage
- ✅ **Remember Me**: Optional persistent login functionality

#### 2. Tweet Management
- ✅ **Create Tweets**: 
  - Rich text area with 280-character limit
  - Real-time character counter with color indicators
  - Form validation and error handling
  - Automatic timestamp on creation
  
- ✅ **Display Tweets**:
  - Homepage feed showing all tweets from all users
  - Tweets ordered by newest first
  - Author name, avatar, and timestamp display
  - "Edited" indicator for modified tweets
  
- ✅ **Edit Tweets**:
  - Users can edit only their own tweets
  - Character counter in edit form
  - Automatic `edited_at` timestamp update
  - Clear visual indicator on edited tweets
  
- ✅ **Delete Tweets**:
  - Users can delete only their own tweets
  - JavaScript confirmation prompt before deletion
  - Cascade deletion of associated likes

#### 3. Like System
- ✅ **Like/Unlike Functionality**: Toggle likes on any tweet
- ✅ **Like Counter**: Display accurate like count on each tweet
- ✅ **Visual Indicator**: Heart icon changes based on like status (solid/outline, red/gray)
- ✅ **Unique Constraint**: Database-level prevention of duplicate likes
- ✅ **Real-time Updates**: Like counts update upon page refresh

#### 4. User Profile
- ✅ **Profile Page**: Dedicated page for each user
- ✅ **User Information**: Display name, email, and join date
- ✅ **Tweet Count**: Shows total number of tweets by user
- ✅ **Likes Received**: Displays total likes across all user's tweets
- ✅ **User's Tweets**: Lists all tweets by the profile owner
- ✅ **Profile Avatar**: Letter-based avatar with user's initial

### Technical Implementation

#### 5. Database Design
- ✅ **Users Table**: Name, email, password, timestamps
- ✅ **Tweets Table**: Content (280 char), user_id, edited_at, timestamps
- ✅ **Likes Table**: user_id, tweet_id with composite unique constraint
- ✅ **Foreign Keys**: Proper relationships with cascade on delete
- ✅ **Migrations**: Clean, organized migration files

#### 6. Code Quality
- ✅ **Controllers**: 
  - `TweetController` - Handles CRUD operations
  - `LikeController` - Manages like/unlike
  - `ProfileController` - User profile display
  - `Auth\LoginController` - Authentication
  - `Auth\RegisterController` - User registration
  
- ✅ **Eloquent Models**:
  - `User` model with tweets, likes, and likedTweets relationships
  - `Tweet` model with user, likes, and likedBy relationships
  - `Like` model with user and tweet relationships
  - Custom helper methods (isLikedBy, getTotalLikesReceivedAttribute)
  
- ✅ **Authorization**: TweetPolicy for edit/delete permissions
- ✅ **Validation**: Request validation for all forms
- ✅ **Code Organization**: PSR-4 autoloading, separation of concerns

#### 7. UI/UX Design
- ✅ **Responsive Design**: Mobile-first approach using Tailwind CSS
- ✅ **Modern UI**: Clean, Twitter-inspired interface
- ✅ **Navigation Bar**: Persistent navigation with auth status
- ✅ **Flash Messages**: Success and error notifications
- ✅ **Icons**: Font Awesome integration for visual elements
- ✅ **Color Scheme**: Professional blue-gray theme
- ✅ **Interactive Elements**: Hover effects, smooth transitions
- ✅ **Accessibility**: Semantic HTML, proper form labels

## 🚀 Installation Instructions

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite (or MySQL/PostgreSQL)

### Step-by-Step Installation

1. **Clone or Navigate to the Project**
   ```bash
   cd mark_twitterlike
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript Dependencies**
   ```bash
   npm install
   ```

4. **Environment Configuration**
   - The `.env` file should already be configured
   - Verify `DB_CONNECTION=sqlite` is set
   - App key should be generated

5. **Create SQLite Database**
   ```bash
   New-Item database\database.sqlite -ItemType File
   ```

6. **Run Database Migrations**
   ```bash
   php artisan migrate
   ```

7. **Build Assets** (Optional - for production)
   ```bash
   npm run build
   ```

8. **Start Development Server**
   ```bash
   php artisan serve
   ```

9. **Access the Application**
   - Open your browser and navigate to: `http://localhost:8000`

## 🗄️ Database Setup Steps

### Database Structure

#### Users Table
```sql
- id (primary key)
- name (string)
- email (unique string)
- password (hashed string)
- email_verified_at (nullable timestamp)
- remember_token (string)
- created_at (timestamp)
- updated_at (timestamp)
```

#### Tweets Table
```sql
- id (primary key)
- user_id (foreign key -> users.id, cascade on delete)
- content (string, max 280 characters)
- edited_at (nullable timestamp)
- created_at (timestamp)
- updated_at (timestamp)
```

#### Likes Table
```sql
- id (primary key)
- user_id (foreign key -> users.id, cascade on delete)
- tweet_id (foreign key -> tweets.id, cascade on delete)
- created_at (timestamp)
- updated_at (timestamp)
- UNIQUE constraint on (user_id, tweet_id)
```

### Running Migrations

The application includes three main migrations:

1. **Create Users Table** (0001_01_01_000000_create_users_table.php)
   - Creates users, password_reset_tokens, and sessions tables

2. **Create Tweets Table** (2024_11_25_000001_create_tweets_table.php)
   - Creates tweets table with foreign key to users

3. **Create Likes Table** (2024_11_25_000002_create_likes_table.php)
   - Creates likes table with composite unique constraint

Execute migrations:
```bash
php artisan migrate
```

To reset and re-run migrations:
```bash
php artisan migrate:fresh
```

## 📸 Application Features Overview

### User Registration & Authentication
- Clean registration form with validation
- Secure password confirmation
- Automatic login after registration
- Persistent sessions with "Remember Me"

### Homepage/Tweet Feed
- Displays all tweets in reverse chronological order
- Tweet creation form for authenticated users
- Real-time character counter (0/280)
- Like buttons with visual feedback
- Edit/Delete buttons (owner only)
- Welcome message for guest users

### Tweet Editing
- Dedicated edit page with pre-filled content
- Character counter
- Cancel and Update buttons
- Authorization check (owner only)

### User Profile
- User avatar with initial
- Join date display
- Tweet count statistics
- Total likes received counter
- List of all user's tweets
- Clickable from any tweet

### Like System
- Heart icon (outline when not liked, solid when liked)
- Color changes (gray → red)
- Like count display
- Toggle functionality

## 🛠️ Technology Stack

- **Backend Framework**: Laravel 11
- **Database**: SQLite (default) / MySQL / PostgreSQL
- **Frontend**: Blade Templates
- **Styling**: Tailwind CSS (CDN)
- **Icons**: Font Awesome 6
- **JavaScript**: Vanilla JS for character counter
- **Authentication**: Laravel's built-in authentication
- **Authorization**: Laravel Policies

## 📁 Project Structure

```
mark_twitterlike/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/
│   │       │   ├── LoginController.php
│   │       │   └── RegisterController.php
│   │       ├── TweetController.php
│   │       ├── LikeController.php
│   │       └── ProfileController.php
│   ├── Models/
│   │   ├── User.php (with relationships)
│   │   ├── Tweet.php (with relationships)
│   │   └── Like.php
│   └── Policies/
│       └── TweetPolicy.php
├── database/
│   └── migrations/
│       ├── 0001_01_01_000000_create_users_table.php
│       ├── 2024_11_25_000001_create_tweets_table.php
│       └── 2024_11_25_000002_create_likes_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── tweets/
│       │   ├── index.blade.php
│       │   └── edit.blade.php
│       └── profile/
│           └── show.blade.php
└── routes/
    └── web.php
```

## 🎯 Features Checklist

### Core Features (40 points)
- ✅ User registration with name, email, password
- ✅ User login and logout functionality
- ✅ Protected routes with middleware
- ✅ Password hashing (BCrypt)
- ✅ Create tweet form (max 280 chars)
- ✅ Character count display
- ✅ Tweet storage with user_id and timestamp
- ✅ Display all tweets from all users
- ✅ Show tweet content, author, timestamp
- ✅ Order tweets by newest first
- ✅ Edit own tweets only
- ✅ Update tweet content
- ✅ Show "edited" indicator
- ✅ Delete own tweets only
- ✅ Confirmation before deletion
- ✅ Like any tweet
- ✅ Unlike tweets
- ✅ Display like count
- ✅ Visual indicator for liked tweets
- ✅ Prevent duplicate likes
- ✅ User profile page
- ✅ Display user info and join date
- ✅ Show user's tweets
- ✅ Display tweet count and likes received

### Technical Implementation
- ✅ Proper migrations with foreign keys
- ✅ Correct data types and constraints
- ✅ Timestamps on all tables
- ✅ Controllers for all features
- ✅ Eloquent relationships defined
- ✅ Clean, organized code
- ✅ Blade components and layouts
- ✅ Form validation
- ✅ Responsive design
- ✅ Clean UI with Tailwind CSS
- ✅ Consistent styling

### Documentation
- ✅ README.md with project description
- ✅ Features list
- ✅ Installation instructions
- ✅ Database setup steps
- ✅ Technology stack documentation

## 🤖 AI Tools & Credits

### AI Assistance Used
This project was developed with assistance from **GitHub Copilot**, an AI pair programmer powered by Claude Sonnet 4.5.

### How AI Tools Were Used

1. **Code Generation**:
   - Generated controller boilerplate and CRUD methods
   - Created Eloquent model relationships
   - Built migration files with proper schema

2. **Problem Solving**:
   - Resolved database cache issues during setup
   - Implemented authorization policies
   - Fixed relationship queries and eager loading

3. **UI/UX Development**:
   - Generated responsive Blade templates
   - Created Tailwind CSS styling classes
   - Built interactive JavaScript features

4. **Documentation**:
   - Structured this comprehensive README
   - Generated installation instructions
   - Created feature checklists

### Human Contributions
- Project architecture and feature planning
- Database design decisions
- UI/UX design choices and customization
- Testing and debugging
- Code review and refinement

## 📝 Usage Guide

### Creating an Account
1. Click "Sign Up" in the navigation
2. Fill in your name, email, and password
3. Confirm your password
4. Click "Register"

### Posting a Tweet
1. Login to your account
2. On the homepage, type your message (max 280 characters)
3. Watch the character counter
4. Click "Tweet" to post

### Liking Tweets
1. Browse the homepage or user profiles
2. Click the heart icon on any tweet
3. Click again to unlike

### Editing/Deleting Tweets
1. Find your own tweet
2. Click the edit icon (blue) to modify
3. Click the trash icon (red) to delete
4. Confirm deletion when prompted

### Viewing Profiles
1. Click on any username
2. View their stats and tweets
3. Like their tweets from their profile

## 🔐 Security Features

- Password hashing using BCrypt
- CSRF protection on all forms
- SQL injection prevention via Eloquent ORM
- Authorization policies for tweet ownership
- Session security with regeneration
- XSS protection through Blade templating

## 🚀 Future Enhancements

Potential features for future development:
- User following/followers system
- Retweet functionality
- Comments/replies to tweets
- User profile pictures upload
- Direct messaging
- Notifications system
- Trending topics
- Search functionality
- Infinite scroll
- Real-time updates with WebSockets

## 📄 License

This project is open-source and available for educational purposes.

## 👨‍💻 Developer

Built as a demonstration project for Laravel web development with modern best practices.

---

**Last Updated**: November 2025
**Laravel Version**: 11.x
**PHP Version**: 8.2+
