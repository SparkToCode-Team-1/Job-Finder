<?php
// Quick test to check admin users
use App\Models\Admin;

echo "=== Admin Users in Database ===\n\n";

try {
    $admins = Admin::all();

    if ($admins->count() > 0) {
        echo "Found " . $admins->count() . " admin(s):\n\n";

        foreach ($admins as $admin) {
            echo "ID: {$admin->id}\n";
            echo "Name: {$admin->name}\n";
            echo "Email: {$admin->email}\n";
            echo "Created: {$admin->created_at}\n";
            echo "------------------------\n";
        }
    } else {
        echo "No admins found. Creating default admin...\n";

        $admin = Admin::create([
            'name' => 'Administrator',
            'email' => 'admin@brwaze.com',
            'password' => bcrypt('admin123')
        ]);

        echo "✅ Admin created successfully!\n";
        echo "Email: admin@brwaze.com\n";
        echo "Password: admin123\n";
    }

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
