<?php
$db = __DIR__ . '/database/database.sqlite';
if (!file_exists($db)) {
    echo "database file missing\n";
    exit(1);
}
$pdo = new PDO('sqlite:' . $db);
foreach (['users', 'mahasiswas', 'todos', 'sub_tasks'] as $table) {
    try {
        $stmt = $pdo->query('SELECT count(*) as c FROM ' . $table);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo $table . ': ' . ($row['c'] ?? '0') . "\n";
    } catch (Exception $e) {
        echo $table . ': error ' . $e->getMessage() . "\n";
    }
}
echo "\nUsers sample:\n";
try {
    $stmt = $pdo->query('SELECT id, email, created_at FROM users LIMIT 5');
    foreach ($stmt as $row) {
        echo json_encode($row) . "\n";
    }
} catch (Exception $e) {
    echo 'users sample error: ' . $e->getMessage() . "\n";
}
