<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "Testing login credentials...\n\n";

$email = 'admin@gmail.com';
$password = '123456789';

$user = User::where('email', $email)->first();

if (!$user) {
    echo "❌ User not found with email: $email\n";
    exit;
}

echo "✅ User found!\n";
echo "Email: " . $user->email . "\n";
echo "Name: " . $user->name . "\n";
echo "Role: " . $user->role . "\n\n";

if (Hash::check($password, $user->password)) {
    echo "✅ Password is CORRECT!\n";
    echo "\nYou should be able to login with:\n";
    echo "Email: $email\n";
    echo "Password: $password\n";
} else {
    echo "❌ Password is INCORRECT!\n";
    echo "Updating password to: $password\n\n";
    
    $user->password = Hash::make($password);
    $user->save();
    
    echo "✅ Password updated successfully!\n";
    echo "\nNow you can login with:\n";
    echo "Email: $email\n";
    echo "Password: $password\n";
}

echo "\n";
