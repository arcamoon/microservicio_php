<?php

$host = 'aws-1-sa-east-1.pooler.supabase.com';
$port = '6543';
$dbname = 'postgres';
$user = 'postgres.trsgynzamigccktknzyi';
$password = 'fq6_RUbJ!y@@*QX';

$dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";

try {
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => true,
    ];

    $pdo = new PDO($dsn, $user, $password, $options);

} catch (PDOException $e) {
    echo 'Error de conexión: '.$e->getMessage();
}
