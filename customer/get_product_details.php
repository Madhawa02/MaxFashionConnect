<?php
include 'db.php'; // your DB connection

$productId = $_GET['id'];
$response = [];

$query = $conn->prepare("SELECT * FROM products WHERE id = ?");
$query->bind_param("i", $productId);
$query->execute();
$result = $query->get_result();

if ($row = $result->fetch_assoc()) {
  $response['code'] = $row['product_id'];  
  $response['name'] = $row['name'];
  $response['price'] = $row['price'];
  $response['description'] = $row['description'];
 
  
  // Sizes
  $response['sizes'] = explode(",", $row['sizes']);

  // Images
  $response['images'] = [];
  for ($i = 1; $i <= 4; $i++) {
    $img = $row["image$i"];
    if (!empty($img)) {
      $response['images'][] = "uploads/" . $img;
    }
  }
}

echo json_encode($response);
?>
