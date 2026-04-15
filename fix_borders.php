<?php
$files = [
    __DIR__ . '/resources/views/employees/create.blade.php',
    __DIR__ . '/resources/views/employees/edit.blade.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        $content = str_replace('class="w-full border-slate-200', 'class="w-full border border-slate-200', $content);
        file_put_contents($file, $content);
        echo "Updated: $file\n";
    }
}
