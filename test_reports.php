<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$controller = new \App\Http\Controllers\Web\ReportController();
try {
    $view = $controller->index();
    echo "Reports index executed successfully.\n";

    echo "Stats extracted:\n";
    echo "Turnover: " . $view->getData()['turnoverRate'] . "\n";
    echo "Average Salary: " . $view->getData()['averageSalary'] . "\n";
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}

$settingController = new \App\Http\Controllers\Web\SettingController();
try {
    $view = $settingController->index();
    echo "Settings index executed successfully.\n";
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
