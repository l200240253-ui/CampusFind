<?php

// Instalasi lokal. Tidak pernah menghapus tabel atau mengatur ulang akun.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
chdir(__DIR__);
function gagal(string $pesan): never
{
    fwrite(STDERR, PHP_EOL.$pesan.PHP_EOL);
    exit(1);
}
if (PHP_VERSION_ID < 80200) {
    gagal('CampusFind memerlukan PHP 8.2 atau lebih baru.');
}
foreach (['pdo_mysql', 'mbstring', 'openssl', 'fileinfo', 'dom', 'xml', 'ctype', 'tokenizer', 'session'] as $ext) {
    if (! extension_loaded($ext)) {
        gagal("Aktifkan ekstensi $ext pada php.ini lalu coba kembali.");
    }
}
if (! is_file('vendor/autoload.php')) {
    gagal('Jalankan composer install terlebih dahulu.');
}
require 'vendor/autoload.php';

if (! file_exists('.env')) {
    $example = file_get_contents('.env.example');
    $key = 'base64:'.base64_encode(random_bytes(32));
    if (file_put_contents('.env', str_replace('APP_KEY=', "APP_KEY=$key", $example)) === false) {
        gagal('Folder proyek tidak dapat ditulis.');
    }
}
$env = Dotenv\Dotenv::createArrayBacked(__DIR__)->load();
if (($env['APP_ENV'] ?? '') !== 'local' || ($env['DB_CONNECTION'] ?? '') !== 'mysql' || ! in_array($env['DB_HOST'] ?? '', ['localhost', '127.0.0.1'], true)) {
    gagal('Peluncur demo hanya mendukung MySQL lokal. Untuk konfigurasi lain, ikuti README.md.');
}
if (empty($env['APP_KEY'])) {
    gagal('APP_KEY belum ada. Jalankan php artisan key:generate.');
}
if (file_exists('bootstrap/cache/config.php')) {
    gagal('Jalankan php artisan config:clear sebelum menjalankan demo.');
}
$name = $env['DB_DATABASE'] ?? '';
$port = (int) ($env['DB_PORT'] ?? 3306);
if (! preg_match('/^[a-zA-Z0-9_]{1,64}$/D', $name)) {
    gagal('Periksa nama database di .env.');
}
try {
    $db = new PDO('mysql:host='.$env['DB_HOST'].";port=$port;charset=utf8mb4", $env['DB_USERNAME'], $env['DB_PASSWORD'] ?? '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]);
    $db->exec("CREATE DATABASE IF NOT EXISTS \x60$name\x60 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $db->exec("USE \x60$name\x60");
    $tables = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    if (count($tables) && array_diff(['migrations', 'lost_reports', 'found_items', 'claims', 'activities', 'users', 'categories'], $tables)) {
        gagal("Database $name sudah terisi dan belum dikenali sebagai CampusFind. Pilih nama database baru di .env. Data lama tetap utuh.");
    }
} catch (PDOException $e) {
    gagal('Periksa layanan MySQL di XAMPP dan DB_PORT, DB_USERNAME, DB_PASSWORD di .env. Kode database '.($e->errorInfo[1] ?? $e->getCode()).'.');
}

function artisanDemo(string $command): void
{
    passthru(escapeshellarg(PHP_BINARY).' artisan '.$command, $status);
    if ($status !== 0) {
        gagal('Proses terhenti. Periksa pesan di atas dan README.md.');
    }
}

artisanDemo('migrate --no-interaction');
if (! $tables) {
    artisanDemo('db:seed --class=DemoSeeder --no-interaction');
    echo "Akun demo lokal dibuat. Informasi masuk tersedia di README.md.\n";
}
echo "CampusFind siap di database $name.\n";
