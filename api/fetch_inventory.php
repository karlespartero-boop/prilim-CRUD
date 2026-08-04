<?php
require_once __DIR__ . '/../config/config.php';

$search = trim($_GET['search'] ?? '');

$query = "
    SELECT p.*, 
           b.brand_name, 
           c.category_name, 
           m.campaign_name, 
           m.discount_percentage 
    FROM products p
    LEFT JOIN brands b ON p.brand_id = b.brand_id
    LEFT JOIN categories c ON p.category_id = c.category_id
    LEFT JOIN marketing_campaigns m ON p.product_id = m.product_id
";

if (!empty($search)) {
    $query .= " WHERE p.product_name LIKE ? OR b.brand_name LIKE ? OR c.category_name LIKE ? OR m.campaign_name LIKE ?";
    $query .= " ORDER BY p.product_id DESC";
    $stmt = $pdo->prepare($query);
    $term = "%{$search}%";
    $stmt->execute([$term, $term, $term, $term]);
} else {
    $query .= " ORDER BY p.product_id DESC";
    $stmt = $pdo->query($query);
}

$products = $stmt->fetchAll();

header('Content-Type: application/json');
echo json_encode($products);
exit();
?>
