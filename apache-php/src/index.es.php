<?php
include 'db.php';
echo "<h1>🇪🇸 Bienvenido a la página en español</h1>";

$result = $conn->query("SELECT username FROM users");
echo "<ul>";
while ($u = $result->fetch_assoc()) {
    echo "<li>{$u['username']}</li>";
}
echo "</ul>";
