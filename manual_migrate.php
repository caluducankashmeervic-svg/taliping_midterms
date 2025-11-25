<?php

use Illuminate\Database\Capsule\Manager as Capsule;

require __DIR__ . '/vendor/autoload.php';

$capsule = new Capsule;

$capsule->addConnection([
    'driver'    => 'sqlite',
    'database'  => __DIR__ . '/database/database.sqlite',
    'prefix'    => '',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

// Run migrations manually
$pdo = $capsule->getConnection()->getPdo();

// Create migrations table
$pdo->exec("CREATE TABLE IF NOT EXISTS migrations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    migration VARCHAR(255) NOT NULL,
    batch INTEGER NOT NULL
)");

// Check if tables already exist
$tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);

if (!in_array('users', $tables)) {
    // Create users table
    $pdo->exec("CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        email_verified_at DATETIME,
        password VARCHAR(255) NOT NULL,
        remember_token VARCHAR(100),
        created_at DATETIME,
        updated_at DATETIME
    )");
    
    // Create password_reset_tokens table
    $pdo->exec("CREATE TABLE password_reset_tokens (
        email VARCHAR(255) PRIMARY KEY,
        token VARCHAR(255) NOT NULL,
        created_at DATETIME
    )");
    
    // Create sessions table
    $pdo->exec("CREATE TABLE sessions (
        id VARCHAR(255) PRIMARY KEY,
        user_id INTEGER,
        ip_address VARCHAR(45),
        user_agent TEXT,
        payload TEXT NOT NULL,
        last_activity INTEGER NOT NULL
    )");
    
    $pdo->exec("CREATE INDEX sessions_user_id_index ON sessions(user_id)");
    $pdo->exec("CREATE INDEX sessions_last_activity_index ON sessions(last_activity)");
    
    $pdo->exec("INSERT INTO migrations (migration, batch) VALUES ('0001_01_01_000000_create_users_table', 1)");
}

if (!in_array('cache', $tables)) {
    $pdo->exec("CREATE TABLE cache (
        key VARCHAR(255) PRIMARY KEY,
        value TEXT NOT NULL,
        expiration INTEGER NOT NULL
    )");
    
    $pdo->exec("CREATE TABLE cache_locks (
        key VARCHAR(255) PRIMARY KEY,
        owner VARCHAR(255) NOT NULL,
        expiration INTEGER NOT NULL
    )");
    
    $pdo->exec("INSERT INTO migrations (migration, batch) VALUES ('0001_01_01_000001_create_cache_table', 1)");
}

if (!in_array('jobs', $tables)) {
    $pdo->exec("CREATE TABLE jobs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        queue VARCHAR(255) NOT NULL,
        payload TEXT NOT NULL,
        attempts INTEGER NOT NULL,
        reserved_at INTEGER,
        available_at INTEGER NOT NULL,
        created_at INTEGER NOT NULL
    )");
    
    $pdo->exec("CREATE INDEX jobs_queue_index ON jobs(queue)");
    
    $pdo->exec("CREATE TABLE job_batches (
        id VARCHAR(255) PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        total_jobs INTEGER NOT NULL,
        pending_jobs INTEGER NOT NULL,
        failed_jobs INTEGER NOT NULL,
        failed_job_ids TEXT NOT NULL,
        options TEXT,
        cancelled_at INTEGER,
        created_at INTEGER NOT NULL,
        finished_at INTEGER
    )");
    
    $pdo->exec("CREATE TABLE failed_jobs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        uuid VARCHAR(255) NOT NULL UNIQUE,
        connection TEXT NOT NULL,
        queue TEXT NOT NULL,
        payload TEXT NOT NULL,
        exception TEXT NOT NULL,
        failed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    )");
    
    $pdo->exec("INSERT INTO migrations (migration, batch) VALUES ('0001_01_01_000002_create_jobs_table', 1)");
}

if (!in_array('tweets', $tables)) {
    $pdo->exec("CREATE TABLE tweets (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        content VARCHAR(280) NOT NULL,
        edited_at DATETIME,
        created_at DATETIME,
        updated_at DATETIME,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    
    $pdo->exec("INSERT INTO migrations (migration, batch) VALUES ('2024_11_25_000001_create_tweets_table', 2)");
}

if (!in_array('likes', $tables)) {
    $pdo->exec("CREATE TABLE likes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        tweet_id INTEGER NOT NULL,
        created_at DATETIME,
        updated_at DATETIME,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (tweet_id) REFERENCES tweets(id) ON DELETE CASCADE,
        UNIQUE(user_id, tweet_id)
    )");
    
    $pdo->exec("INSERT INTO migrations (migration, batch) VALUES ('2024_11_25_000002_create_likes_table', 2)");
}

echo "Migrations completed successfully!\n";
