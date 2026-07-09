<?php
require __DIR__ . '/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$db = new Capsule();
$db->addConnection([
    'driver' => 'sqlite',
    'database' => __DIR__ . '/database/database.sqlite',
    'prefix' => '',
]);
$db->setAsGlobal();
$db->bootEloquent();

$emails = ['irfanfadli021@gmail.com', 'nolan@gmail.com'];
foreach ($emails as $email) {
    $updated = Capsule::table('users')
        ->where('email', $email)
        ->update(['password' => password_hash('password123', PASSWORD_BCRYPT)]);
    echo $email . ': ' . ($updated ? 'updated' : 'not found') . "\n";
}
