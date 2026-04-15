<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

// 1. Create settings table
if (!Schema::hasTable('settings')) {
    Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->string('key')->unique();
        $table->text('value')->nullable();
        $table->timestamps();
    });
    echo "Settings table created.\n";
    
    // Seed initial settings
    DB::table('settings')->insert([
        ['key' => 'company_name_ar', 'value' => 'شركة المكتب التنفيذي للحلول التقنية', 'created_at' => now(), 'updated_at' => now()],
        ['key' => 'company_name_en', 'value' => 'Executive Office Tech Solutions', 'created_at' => now(), 'updated_at' => now()],
        ['key' => 'vat_number', 'value' => '31029384750003', 'created_at' => now(), 'updated_at' => now()],
        ['key' => 'website', 'value' => 'www.ex-office.sa', 'created_at' => now(), 'updated_at' => now()],
    ]);
} else {
    echo "Settings table already exists.\n";
}

// 2. Add role column to users table
if (Schema::hasTable('users') && !Schema::hasColumn('users', 'role')) {
    Schema::table('users', function (Blueprint $table) {
        $table->string('role')->default('admin')->after('email');
    });
    echo "Role column added to users table.\n";
} else {
    echo "Role column already exists in users table, or users table missing.\n";
}
