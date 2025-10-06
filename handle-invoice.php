<?php
// handle-invoice.php
include 'functions.php';
$pageTitle = "Invoice Summary";

ob_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST["name"]);
  $album = $_POST["album"];
  $quantity = intval($_POST["quantity"]);
  $format = $_POST["format"] ?? "";

  $errors = [];
  if (empty($name)) $errors[] = "Please enter your name.";
  if (empty($album)) $errors[] = "Please select an album.";
  if ($quantity < 1) $errors[] = "Quantity must be at least 1.";
  if (empty($format)) $errors[] = "Please select a format.";

  if (!empty($errors)) {
    echo '<div class="alert alert-danger"><ul>';
    foreach ($errors as $error) echo "<li>$error</li>";
    echo '</ul></div>';
  } else {
    $shipping = 2.99;
    $cdPrice = 12.99;
    $downloadPrice = 9.99;

    if ($format === "CD") {
      $basePrice = $cdPrice;
      $total = priceCalc($basePrice, $quantity) + $shipping;
      echo "<div class='card p-4 shadow'>
              <h3 class='mb-3'>Invoice Summary</h3>
              <p><strong>Name:</strong> $name</p>
              <p><strong>Album:</strong> $album</p>
              <p><strong>Format:</strong> $format</p>
              <p><strong>Quantity:</strong> $quantity</p>
              <p><strong>Shipping:</strong> $$shipping</p>
              <p class='fw-bold text-success'>Total: $" . number_format($total, 2) . "</p>
            </div>";
    } else {
      $basePrice = $downloadPrice;
      $total = priceCalc($basePrice, $quantity);
      echo "<div class='card p-4 shadow'>
              <h3 class='mb-3'>Invoice Summary</h3>
              <p><strong>Name:</strong> $name</p>
              <p><strong>Album:</strong> $album</p>
              <p><strong>Format:</strong> $format</p>
              <p><strong>Quantity:</strong> $quantity</p>
              <p class='fw-bold text-success'>Total: $" . number_format($total, 2) . "</p>
            </div>";
    }
  }
}
?>

<div class="mt-4">
  <a href="invoice.php" class="btn btn-secondary">Go Back</a>
</div>

<?php
$pageContent = ob_get_clean();
include 'template.php';
?>
