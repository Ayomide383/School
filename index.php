<?php
require_once 'config.php';

if (is_logged_in()) {
    if (is_admin()) {
        redirect('admin/dashboard.php');
    } else {
        redirect('student/dashboard.php');
    }
} else {
    redirect('login.php');
}
?>