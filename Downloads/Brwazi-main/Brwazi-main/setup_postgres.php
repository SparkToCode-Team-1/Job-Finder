<?php
// PostgreSQL setup script
echo "Testing PostgreSQL connection...\n";

// Try different common default passwords
$passwords = ['', 'password', 'postgres', 'admin', 'root', '123456'];
$host = '127.0.0.1';
$port = '5432';

foreach ($passwords as $password) {
    try {
        $dsn = "pgsql:host={$host};port={$port};dbname=postgres";
        $pdo = new PDO($dsn, 'postgres', $password);
        echo "✓ Connected with postgres user (password: '$password')\n";
        // Create database
        try {
            $pdo->exec("CREATE DATABASE brwaze");
            echo "✓ Database 'brwaze' created\n";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'already exists') !== false) {
                echo "✓ Database 'brwaze' already exists\n";
            } else {
                echo "! Database creation warning: " . $e->getMessage() . "\n";
            }
        }

        // Create user
        try {
            $pdo->exec("CREATE USER admin WITH PASSWORD 'brwaze'");
            echo "✓ User 'admin' created\n";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'already exists') !== false) {
                echo "✓ User 'admin' already exists\n";
            } else {
                echo "! User creation warning: " . $e->getMessage() . "\n";
            }
        }

        // Grant privileges
        $pdo->exec("GRANT ALL PRIVILEGES ON DATABASE brwaze TO admin");
        echo "✓ Privileges granted to admin\n";

        // Test connection with new user
        $testDsn = "pgsql:host={$host};port={$port};dbname=brwaze";
        $testPdo = new PDO($testDsn, 'admin', 'brwaze');
        echo "✓ Successfully connected with admin user to brwaze database\n";

        echo "\n=== Setup Complete! ===\n";
        echo "Database: brwaze\n";
        echo "User: admin\n";
        echo "Password: brwaze\n";
        echo "Host: 127.0.0.1\n";
        echo "Port: 5432\n";

        exit(0);

    } catch (PDOException $e) {
        echo "✗ Failed with password '$password': " . $e->getMessage() . "\n";
        continue;
    }
}
