<?php
require_once __DIR__ . '/StudentManager.php';
$sm = new StudentManager();

$id = $_GET['id'] ?? '';
if ($id !== '') {
    $sm->delete($id);
}

header('Location: index.php');
exit;
