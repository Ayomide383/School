<?php
require 'config.php';
$pdo->exec('ALTER TABLE teachers ADD COLUMN class_id INT DEFAULT NULL');
$pdo->exec('ALTER TABLE teachers ADD CONSTRAINT fk_teachers_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL');
echo 'teacher table altered\n';
?>