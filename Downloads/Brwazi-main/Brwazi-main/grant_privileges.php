<?php
// Grant proper privileges to admin user
echo "Granting full privileges to admin user...\n";

try {
    $dsn = "pgsql:host=127.0.0.1;port=5432;dbname=brwaze";
    $pdo = new PDO($dsn, 'postgres', 'admin');
    echo "✓ Connected as postgres to brwaze database\n";

    // Grant all privileges on database
    $pdo->exec("GRANT ALL PRIVILEGES ON DATABASE brwaze TO admin");
    echo "✓ Granted database privileges\n";

    // Grant all privileges on schema public
    $pdo->exec("GRANT ALL ON SCHEMA public TO admin");
    echo "✓ Granted schema privileges\n";

    // Grant usage on schema public
    $pdo->exec("GRANT USAGE ON SCHEMA public TO admin");
    echo "✓ Granted schema usage\n";

    // Grant create privileges on schema public
    $pdo->exec("GRANT CREATE ON SCHEMA public TO admin");
    echo "✓ Granted create privileges\n";

    // Make admin a superuser
    $pdo->exec("ALTER USER admin WITH SUPERUSER");
    echo "✓ Made admin a superuser\n";

    echo "\n=== Privileges Updated! ===\n";

} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
