<?php
include 'db.php';

// Fetch all scheduled/active offers and their products
$query = "
  SELECT 
    o.offer_id, o.offer_name, o.start_date, o.end_date,
    op.old_price, op.new_price,
    p.product_id, p.name AS product_name, p.description AS product_desc,
    p.image1, p.image2, p.image3, p.image4
  FROM offers o
  JOIN offer_products op ON o.offer_id = op.offer_id
  JOIN products p ON op.product_id = p.product_id
  ORDER BY o.offer_id DESC
";

$result = mysqli_query($conn, $query);

// Group products under each offer
$offers = [];
while ($row = mysqli_fetch_assoc($result)) {
    $offerId = $row['offer_id'];
    if (!isset($offers[$offerId])) {
        $offers[$offerId] = [
            'offer_name' => $row['offer_name'],
            'start_date' => $row['start_date'],
            'end_date' => $row['end_date'],
            'products' => []
        ];
    }
    $offers[$offerId]['products'][] = $row;
}
?>

<section class="main-section products container my-4" id="discounted">
  <h2>All Discounted Products</h2>

  <?php if (!empty($offers)): ?>
    <?php foreach ($offers as $offer): ?>
      <div class="offer-block" style="margin-bottom: 30px;">
        <h3 style="color: #e91e63;"><?= htmlspecialchars($offer['offer_name']) ?></h3>
        <p><strong>Scheduled from:</strong> <?= htmlspecialchars($offer['start_date']) ?> 
           <strong>to</strong> <?= htmlspecialchars($offer['end_date']) ?></p>
        <div class="product-grid">
          <?php foreach ($offer['products'] as $product): ?>
            <div class="product-card">
              <div class="image-stack product-trigger"
                data-id="<?= htmlspecialchars($product['product_id']) ?>"  <!-- pass product ID -->
                data-price="<?= number_format($product['new_price'], 2) ?>"  <!-- discounted price -->
                data-name="<?= htmlspecialchars($product['product_name']) ?>"
                data-code="#<?= htmlspecialchars($product['product_id']) ?>"
                data-desc="<?= htmlspecialchars($product['product_desc']) ?>">
                
                <?php for ($i = 1; $i <= 4; $i++): 
                  $imgField = 'image' . $i;
                  if (!empty($product[$imgField])): ?>
                    <img src="uploads/<?= htmlspecialchars($product[$imgField]) ?>" class="<?= ($i === 1 ? 'active product-img' : '') ?>" />
                  <?php endif; ?>
                <?php endfor; ?>
              </div>
              <h4><?= htmlspecialchars($product['product_name']) ?></h4>
              <p>
                <del>Rs. <?= number_format($product['old_price'], 2) ?></del> 
                Rs. <?= number_format($product['new_price'], 2) ?>
              </p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p style="padding: 10px;">No discounted products available at the moment.</p>
  <?php endif; ?>
</section>