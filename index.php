<?php
require 'ClassAutoLoad.php';

// Show heading
$layouts->heading($conf);

// Show signup form
$forms->signup();

// Fetch users from DB
try {
    $pdo = new PDO("mysql:host={$conf['db_host']};dbname={$conf['db_name']}", $conf['db_user'], $conf['db_pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT username, email FROM users ORDER BY username ASC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($users) {
        echo "<h3>Registered Users:</h3><ol>";
        foreach ($users as $user) {
            echo "<li>{$user['username']} ({$user['email']})</li>";
        }
        echo "</ol>";
    } else {
        echo "No users registered yet.";
    }
} catch (PDOException $e) {
    echo "DB error: " . $e->getMessage();
}

// Show footer
$layouts->footer($conf);
