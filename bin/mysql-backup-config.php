<?php

declare(strict_types=1);

// Create a private MySQL option file from Laravel's effective configuration.
// This keeps DB credentials out of mysqldump's command-line arguments.
$base = dirname(__DIR__);
$target = $argv[1] ?? '';
if ($target === '') {
    fwrite(STDERR, "Usage: php bin/mysql-backup-config.php /private/path/client.cnf\n");
    exit(2);
}

require $base.'/vendor/autoload.php';
$app = require $base.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$driver = (string) config('database.default');
if (! in_array($driver, ['mysql', 'mariadb'], true)) {
    fwrite(STDERR, "Active database driver is not MySQL/MariaDB.\n");
    exit(1);
}

$connection = (array) config('database.connections.'.$driver);
$escape = static function ($value): string {
    $value = strtr((string) $value, [
        "\\" => "\\\\",
        '"' => '\\"',
        "\n" => '\\n',
        "\r" => '\\r',
    ]);

    return '"'.$value.'"';
};

$lines = [
    '[client]',
    'user='.$escape($connection['username'] ?? ''),
    'password='.$escape($connection['password'] ?? ''),
    'host='.$escape($connection['host'] ?? 'localhost'),
    'port='.(int) ($connection['port'] ?? 3306),
    'default-character-set=utf8mb4',
];
if (! empty($connection['unix_socket'])) {
    $lines[] = 'socket='.$escape($connection['unix_socket']);
}

if (file_put_contents($target, implode("\n", $lines)."\n", LOCK_EX) === false) {
    fwrite(STDERR, "Could not write the temporary MySQL option file.\n");
    exit(1);
}
chmod($target, 0600);
echo "MYSQL_BACKUP_CONFIG_READY\n";
