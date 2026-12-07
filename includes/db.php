<?php
/**
 * Database Connection & Schema Initialization (SQLite via PDO)
 */
if ( session_status() === PHP_SESSION_NONE ) {
    session_start();
}

define( 'PT_ROOT', dirname( __DIR__ ) );
define( 'PT_SEED_DB', PT_ROOT . '/data/pipeontec.sqlite' );
define( 'PT_DB_PATH', is_writable( PT_ROOT . '/data' ) ? PT_SEED_DB : sys_get_temp_dir() . '/pipeontec.sqlite' );

function pt_db(): PDO {
    static $pdo = null;
    if ( $pdo !== null ) {
        return $pdo;
    }

    if ( PT_DB_PATH !== PT_SEED_DB && ! file_exists( PT_DB_PATH ) && file_exists( PT_SEED_DB ) ) {
        @copy( PT_SEED_DB, PT_DB_PATH );
    }

    if ( ! is_dir( dirname( PT_DB_PATH ) ) ) {
        mkdir( dirname( PT_DB_PATH ), 0755, true );
    }

    $pdo = new PDO( 'sqlite:' . PT_DB_PATH );
    $pdo->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
    $pdo->setAttribute( PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC );
    $pdo->exec( 'PRAGMA foreign_keys = ON;' );

    pt_init_schema( $pdo );
    return $pdo;
}

function pt_init_schema( PDO $pdo ): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password_hash TEXT NOT NULL,
            display_name TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'admin',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS settings (
            setting_key TEXT PRIMARY KEY,
            setting_value TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS services (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT UNIQUE NOT NULL,
            title TEXT NOT NULL,
            summary TEXT DEFAULT '',
            content TEXT NOT NULL,
            icon TEXT DEFAULT 'wrench',
            image_url TEXT DEFAULT '',
            highlights TEXT DEFAULT '',
            faqs TEXT DEFAULT '',
            sort_order INTEGER DEFAULT 0,
            status TEXT DEFAULT 'published',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS product_categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT UNIQUE NOT NULL,
            name TEXT NOT NULL,
            description TEXT DEFAULT '',
            parent_slug TEXT DEFAULT '',
            sort_order INTEGER DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT UNIQUE NOT NULL,
            title TEXT NOT NULL,
            category_slug TEXT DEFAULT '',
            summary TEXT DEFAULT '',
            content TEXT NOT NULL,
            image_url TEXT DEFAULT '',
            models TEXT DEFAULT '',
            specs TEXT DEFAULT '',
            catalogue_url TEXT DEFAULT '',
            manual_url TEXT DEFAULT '',
            status TEXT DEFAULT 'published',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS blog_posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT UNIQUE NOT NULL,
            title TEXT NOT NULL,
            category TEXT DEFAULT 'Engineering',
            excerpt TEXT DEFAULT '',
            content TEXT NOT NULL,
            image_url TEXT DEFAULT '',
            author TEXT DEFAULT 'PIPEONTEC Engineering',
            status TEXT DEFAULT 'published',
            published_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS faqs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            question TEXT NOT NULL,
            answer TEXT NOT NULL,
            sort_order INTEGER DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS clients (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            logo_url TEXT DEFAULT '',
            sort_order INTEGER DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS enquiries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            company TEXT DEFAULT '',
            email TEXT NOT NULL,
            phone TEXT DEFAULT '',
            message TEXT NOT NULL,
            source TEXT DEFAULT 'Website',
            status TEXT DEFAULT 'new',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");
}
