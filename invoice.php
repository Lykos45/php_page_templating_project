<?php
// invoice.php
$pageTitle = "Album Order Form";

ob_start();
?>

<div class="card p-4 shadow">
  <h2 class="text-center mb-4">Place Your Album Order</h2>
  <form action="handle-invoice.php" method="POST" class="needs-validation" novalidate>
    <div class="mb-3">
      <label for="name" class="form-label">Your Name</label>
      <input type="text" class="form-control" id="name" name="name" required>
    </div>

    <div class="mb-3">
      <label for="album" class="form-label">Select Album</label>
      <select name="album" id="album" class="form-select" required>
        <option value="">-- Choose an Album --</option>
        <?php
        $albums = [
          "The Weeknd" => "After Hours",
          "Taylor Swift" => "1989",
          "Drake" => "Scorpion",
          "Kendrick Lamar" => "DAMN.",
          "Billie Eilish" => "Happier Than Ever",
          "Adele" => "30",
          "Post Malone" => "Hollywood's Bleeding",
          "Ed Sheeran" => "Divide",
          "Dua Lipa" => "Future Nostalgia",
          "Harry Styles" => "Fine Line",
          "Beyoncé" => "Renaissance"
        ];
        foreach ($albums as $artist => $title) {
          echo "<option value='$title'>$artist – $title</option>";
        }
        ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="quantity" class="form-label">Quantity</label>
      <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Format</label><br>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="format" id="cd" value="CD" required>
        <label class="form-check-label" for="cd">CD</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="format" id="download" value="Download" required>
        <label class="form-check-label" for="download">Download</label>
      </div>
    </div>

    <button type="submit" class="btn btn-primary w-100">Submit Order</button>
  </form>
</div>

<?php
$pageContent = ob_get_clean();
include 'template.php';
?>
