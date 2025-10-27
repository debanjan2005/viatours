<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "Checking for admin user...\n\n";

$admin = User::where('email', 'admin@gmail.com')->first();

if ($admin) {
    echo "✅ Admin user found!\n";
    echo "Email: " . $admin->email . "\n";
    echo "Name: " . $admin->name . "\n";
    echo "Role: " . $admin->role . "\n";
    echo "Active: " . ($admin->is_active ? 'Yes' : 'No') . "\n";
    echo "\nYou can login with:\n";
    echo "Email: admin@gmail.com\n";
    echo "Password: 123456789\n";
} else {
    echo "❌ Admin user NOT found!\n";
    echo "Creating admin user now...\n\n";
    
    $newAdmin = User::create([
        'name' => 'Admin User',
        'email' => 'admin@gmail.com',
        'password' => bcrypt('123456789'),
        'role' => 'admin',
        'is_active' => true,
        'phone' => '+1234567890',
    ]);
    
    echo "✅ Admin user created successfully!\n";
    echo "Email: admin@gmail.com\n";
    echo "Password: 123456789\n";
}

echo "\n";
