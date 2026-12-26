CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL,
        role TEXT NOT NULL,
        is_active INTEGER NOT NULL DEFAULT 1,
        avatar_path TEXT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );
CREATE TABLE categories (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL UNIQUE,
        code TEXT NOT NULL UNIQUE
    );
CREATE TABLE locations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL UNIQUE,
        type TEXT NOT NULL DEFAULT 'Ruangan'
    );
CREATE TABLE pics (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        department_or_client TEXT NOT NULL,
        phone TEXT NULL
    );
CREATE TABLE assets (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        asset_number TEXT NOT NULL UNIQUE,
        category_id INTEGER NOT NULL,
        serial_number TEXT NOT NULL UNIQUE,
        brand TEXT NOT NULL,
        model TEXT NOT NULL,
        specification TEXT NULL,
        location_id INTEGER NULL,
        pic_id INTEGER NULL,
        purchase_price REAL DEFAULT 0.00,
        warranty_until DATE NULL,
        photo_path TEXT NULL,
        status TEXT NOT NULL DEFAULT 'Aktif Digunakan',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    , purchase_date DATE NULL);
CREATE TABLE maintenances (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        asset_id INTEGER NOT NULL,
        user_id INTEGER NOT NULL,
        chronology TEXT NOT NULL,
        action TEXT NULL,
        vendor TEXT NULL,
        cost REAL DEFAULT 0.00,
        status TEXT NOT NULL DEFAULT 'Sedang Diservis',
        started_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        finished_at DATETIME NULL
    );
CREATE TABLE mutations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        asset_id INTEGER NOT NULL,
        from_location_id INTEGER NULL,
        to_location_id INTEGER NOT NULL,
        from_pic_id INTEGER NULL,
        to_pic_id INTEGER NOT NULL,
        reason TEXT NOT NULL,
        bast_number TEXT NOT NULL UNIQUE,
        effective_date DATE NOT NULL,
        created_by_user_id INTEGER NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );
CREATE TABLE system_settings (
        key TEXT PRIMARY KEY,
        value TEXT NOT NULL
    );
CREATE TABLE inventory_checks (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    session_name TEXT NOT NULL,
                    asset_id INTEGER NOT NULL,
                    checked_by_user_id INTEGER NULL,
                    checked_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    UNIQUE (session_name, asset_id)
                );
CREATE TABLE sessions(id VARCHAR PRIMARY KEY,user_id INTEGER,ip_address VARCHAR,user_agent TEXT,payload TEXT NOT NULL,last_activity INTEGER NOT NULL);
CREATE TABLE cache(key VARCHAR PRIMARY KEY,value TEXT NOT NULL,expiration INTEGER NOT NULL);
CREATE TABLE cache_locks(key VARCHAR PRIMARY KEY,owner VARCHAR NOT NULL,expiration INTEGER NOT NULL);
