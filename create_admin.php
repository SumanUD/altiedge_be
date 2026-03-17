<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\Admin;
Admin::create([
    'name' => 'Admin User',
    'email' => 'skdas5405@gmail.com',
    'password' => bcrypt('skdas2025'),
]);
echo "✅ Admin user created: skdas5405@gmail.com / skdas2025\n";
