<?php
$hostnom = 'localhost';
$usernom = 'root';
$password = '';
$bdd = 'jamal_tp4_php';

try {
    $monPdo = new PDO("mysql:host=$hostnom;charset=utf8", $usernom, $password);
    $monPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $monPdo->exec("USE $bdd");
} catch (PDOException $e) {
    echo $e->getMessage();
    $monPdo = null;
}
?>
