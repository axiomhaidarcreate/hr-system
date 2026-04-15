<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
try {
    DB::statement('ALTER TABLE leave_requests ALTER COLUMN leave_type TYPE varchar USING leave_type::text;');
    DB::statement('DROP TYPE IF EXISTS leave_type CASCADE;');
    echo 'Success!';
} catch (\Exception $e) {
    echo $e->getMessage();
}
