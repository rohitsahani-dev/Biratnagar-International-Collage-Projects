
<?php
if (PHP_SAPI === 'cli-server')
 {
    // php -S on your computer: through the tunnel
    $host = '127.0.0.1;port=3307';
} else {
    // on the server
    $host = 'localhost';
}


$db = 'np02cs4a250027'; // your username


$user = 'np02cs4a250027';
$pass = 'fTwK3vSJ6C5LkJ'; // from your login email
$charset = 'utf8mb4';


$dsn = "mysql:host=$host;dbname=$db;charset=$charset";