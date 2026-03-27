<?php
require_once __DIR__ . '/config/db.php';

try {
    $db = getDB();
    
    // Create tables
    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'customer',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS cars (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            agency_id INTEGER NOT NULL,
            model TEXT NOT NULL,
            vehicle_number TEXT NOT NULL UNIQUE,
            seating_capacity INTEGER NOT NULL CHECK (seating_capacity BETWEEN 1 AND 20),
            rent_per_day REAL NOT NULL CHECK (rent_per_day > 0),
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (agency_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE
        );

        CREATE TABLE IF NOT EXISTS bookings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            car_id INTEGER NOT NULL,
            start_date DATE NOT NULL,
            days INTEGER NOT NULL CHECK (days > 0),
            total_amount REAL NOT NULL CHECK (total_amount > 0),
            status TEXT NOT NULL DEFAULT 'confirmed',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE,
            FOREIGN KEY (car_id) REFERENCES cars (id) ON DELETE CASCADE ON UPDATE CASCADE
        );

        CREATE INDEX IF NOT EXISTS idx_bookings_car_dates ON bookings (car_id, start_date, days);
    ");

    // Check if empty, then seed
    $stmt = $db->query("SELECT COUNT(*) FROM users");
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('password', PASSWORD_BCRYPT);
        
        $db->exec("INSERT INTO users (name, email, password, role) VALUES 
            ('Demo Agency', 'agency@demo.com', '$hash', 'agency'),
            ('Demo Customer', 'customer@demo.com', '$hash', 'customer')");
            
        $db->exec("INSERT INTO cars (agency_id, model, vehicle_number, seating_capacity, rent_per_day) VALUES 
            (1, 'Toyota Camry 2023', 'MH-12-AB-1234', 5, 2500.00),
            (1, 'Honda City 2022', 'MH-14-CD-5678', 5, 1800.00),
            (1, 'Maruti Swift 2023', 'MH-01-EF-9012', 5, 1200.00),
            (1, 'Mahindra Thar 2023', 'MH-02-GH-3456', 5, 3500.00),
            (1, 'Hyundai Creta 2022', 'MH-04-IJ-7890', 5, 2200.00)");
    }
    
    echo "SQLite UI seeded successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
