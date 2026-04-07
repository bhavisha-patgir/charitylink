<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$user = App\Models\User::where('email', 'bpatgir@gmail.com')->first();
if ($user) {
    echo "USER_FOUND|ROLE:" . $user->role;
} else {
    echo "USER_NOT_FOUND";
}
