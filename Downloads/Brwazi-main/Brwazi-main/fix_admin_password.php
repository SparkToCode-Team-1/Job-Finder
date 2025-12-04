<?php
// Fix admin user password
echo "Fixing admin user password...\n";

try {
    $dsn = "pgsql:host=127.0.0.1;port=5432;dbname=postgres";
    $pdo = new PDO($dsn, 'postgres', 'admin');
    echo "✓ Connected as postgres\n";

    // Update admin user password
    $pdo->exec("ALTER USER admin WITH PASSWORD 'brwaze'");
    echo "✓ Admin user password updated to 'brwaze'\n";

    // Test connection with admin user
    $testDsn = "pgsql:host=127.0.0.1;port=5432;dbname=brwaze";
    $testPdo = new PDO($testDsn, 'admin', 'brwaze');
    echo "✓ Successfully connected with admin user to brwaze database\n";

    echo "\n=== PostgreSQL Setup Complete! ===\n";
    echo "Database: brwaze\n";
    echo "User: admin\n";
    echo "Password: brwaze\n";
    echo "Host: 127.0.0.1\n";
    echo "Port: 5432\n";

} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
