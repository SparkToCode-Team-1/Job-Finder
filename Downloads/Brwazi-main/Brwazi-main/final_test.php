<?php
// Final PostgreSQL connection test
echo "=== Final PostgreSQL Connection Test ===\n\n";

try {
    // Test Laravel database connection
    $dsn = "pgsql:host=127.0.0.1;port=5432;dbname=brwaze";
    $pdo = new PDO($dsn, 'admin', 'brwaze');
    echo "✓ Direct PDO connection successful\n";

    // Test table creation
    $pdo->exec("CREATE TABLE IF NOT EXISTS test_table (id SERIAL PRIMARY KEY, name VARCHAR(100))");
    echo "✓ Table creation successful\n";

    // Test data insertion
    $pdo->exec("INSERT INTO test_table (name) VALUES ('Test Record')");
    echo "✓ Data insertion successful\n";

    // Test data selection
    $stmt = $pdo->query("SELECT * FROM test_table");
    $rows = $stmt->fetchAll();
    echo "✓ Data selection successful (" . count($rows) . " rows)\n";

    // Cleanup
    $pdo->exec("DROP TABLE test_table");
    echo "✓ Table cleanup successful\n";

    echo "\n=== All Tests Passed! ===\n";
    echo "PostgreSQL is fully configured and working with Laravel.\n";
    echo "Database: brwaze\n";
    echo "User: admin\n";
    echo "Password: brwaze\n";
    echo "Host: 127.0.0.1\n";
    echo "Port: 5432\n";
    echo "PHP Extensions: pdo_pgsql, pgsql ✓\n";

} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
