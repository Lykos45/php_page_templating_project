<?php
// functions.php

function priceCalc($price, $quantity) {
  $discounts = [0, 0, 0.05, 0.10, 0.20, 0.25];
  $index = ($quantity > 5) ? 5 : $quantity;
  $discount = $discounts[$index];
  $total = $price * $quantity * (1 - $discount);
  return $total;
}
?>
