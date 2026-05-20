<?php
$requirePath = __DIR__ . '/../vendor/autoload.php';
if (! file_exists($requirePath)) {
	fwrite(STDERR, "Cannot find vendor/autoload.php. Run composer install.\n");
	exit(1);
}
require $requirePath;
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$count = Illuminate\Support\Facades\DB::table('order_items')->count();
echo $count . PHP_EOL;
