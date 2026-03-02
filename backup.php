<?php
// simple DB backup script
// usage: php backup.php

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'infosec_lab';
$dumpFile = __DIR__ . '/backups/' . $db . '_' . date('Ymd_His') . '.sql';

if(!is_dir(__DIR__ . '/backups')) {
    mkdir(__DIR__ . '/backups', 0700, true);
}

$command = sprintf('mysqldump -h%s -u%s %s %s > %s', escapeshellarg($host), escapeshellarg($user), $pass ? "-p".escapeshellarg($pass) : '', escapeshellarg($db), escapeshellarg($dumpFile));

exec($command, $output, $return_var);
if($return_var === 0) {
    echo "Backup created at $dumpFile\n";
} else {
    echo "Backup failed, see output:\n";
    print_r($output);
}
