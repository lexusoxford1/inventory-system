<?php

// File: analytics_data.php

header('Content-Type: application/json');

try {
    // Database connection and query remain the same
    $stmt = $pdo->query("SELECT category, COUNT(*) as total_items FROM inventory GROUP BY category");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Debugging output
    file_put_contents('debug.log', print_r($data, true));
    echo json_encode($data);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

?>


