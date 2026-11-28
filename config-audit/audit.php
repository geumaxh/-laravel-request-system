<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$failed = false;

function check($name, $ok, $unverified = false) {
    global $failed;
    if ($unverified) { echo str_pad($name, 28).' UNVERIFIED'.PHP_EOL; return; }
    if (! $ok) { $failed = true; }
    echo str_pad($name, 28).' '.($ok ? 'PASS' : 'FAIL').PHP_EOL;
}

check('debug_off', config('app.debug') === false);
check('app_key_present', ! empty(config('app.key')));
check('environment_production', config('app.env') === 'production');
check('database_host_private', config('database.connections.mysql.host') === 'db');
check('database_access_scope', false, true);

exit($failed ? 1 : 0);