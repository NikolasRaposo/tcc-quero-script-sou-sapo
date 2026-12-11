<?php

/*
 * Entrada da demo na Vercel (runtime vercel-php).
 *
 * A Vercel só deixa gravar em /tmp, então o banco é um SQLite em /tmp criado
 * com as migrations e o DemoSeeder no primeiro acesso de cada instância. Tudo
 * o que alguém cadastrar some quando a instância é reciclada: é uma vitrine.
 */

$db = getenv('DB_DATABASE') ?: '/tmp/database.sqlite';
foreach (['/tmp/views'] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

require __DIR__ . '/../vendor/autoload.php';

if (!file_exists($db)) {
    touch($db);
    try {
        $console = require __DIR__ . '/../bootstrap/app.php';
        $artisan = $console->make(Illuminate\Contracts\Console\Kernel::class);
        $artisan->call('migrate', ['--force' => true]);
        $artisan->call('db:seed', ['--force' => true, '--class' => 'Database\Seeders\DemoSeeder']);
    } catch (Throwable $e) {
        @unlink($db);
        throw $e;
    }
}

// A Vercel termina o TLS na borda; sem isto o Laravel gera links http://.
if (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? 'https') === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

define('LARAVEL_START', microtime(true));

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = Illuminate\Http\Request::capture());
if (isset($response->exception) && $response->exception) {
    $e = $response->exception;
    error_log('DEMO-ERRO ' . get_class($e) . ': ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    $response->headers->set('X-Demo-Erro', substr(preg_replace('/\s+/', ' ', get_class($e) . ': ' . $e->getMessage() . ' @ ' . basename($e->getFile()) . ':' . $e->getLine()), 0, 400));
}
$response->send();
$kernel->terminate($request, $response);
