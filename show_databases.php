<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=mysql', 'root', '');
    $stmt = $pdo->query('SHOW DATABASES');
    foreach($stmt as $row) {
        echo $row[0] . "\n";
    }
} catch(Exception $e) {
    echo $e->getMessage();
}
?>