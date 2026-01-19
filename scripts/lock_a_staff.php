<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

$staff = User::where('role','Stylist')->first();
if (!$staff) {
    echo "No stylist found\n";
    exit;
}

echo "Locking staff id={$staff->id}, name={$staff->name}\n";
$staff->is_active = false;
$staff->save();

$stats = app()->call('App\\Http\\Controllers\\StaffController@statistics');
print_r($stats->getContent());
