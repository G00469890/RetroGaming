
<?php

require_once __DIR__ . '/db_connect.php';

header('Content-Type: text/html; charset=utf-8');

$sql = "SELECT id, name, description, category,
               price, image_path
        FROM products
        ORDER BY id";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {

    $id = (int) $row['id'];

    $name = htmlspecialchars(
        $row['name'], ENT_QUOTES, 'UTF-8'
    );

    $category = htmlspecialchars(
        $row['category'], ENT_QUOTES, 'UTF-8'
    );

    $description = htmlspecialchars(
        $row['description'], ENT_QUOTES, 'UTF-8'
    );

    $image = htmlspecialchars(
        $row['image_path'] ?? '', ENT_QUOTES, 'UTF-8'
    );

    $price = number_format((float) $row['price'], 2);

?>

    <article class="merchcard"
             data-category="<?= $category ?>">

        <?php if ($image !== ''): ?>

            <img class="merch-image"
                 src="<?= $image ?>"
                 alt="<?= $name ?>">

        <?php else: ?>

            <div class="merch-placeholder">
                Product image coming soon
            </div>

        <?php endif; ?>

        <div class="merchbody">

            <h3><?= $name ?></h3>

            <p><?= $description ?></p>

            <p class="merchprice">
                €<?= $price ?>
            </p>

            <button type="button"
                    data-name="<?= $name ?>"
                    data-price="<?= (float) $row['price'] ?>"
                    data-image="<?= $image ?>"
                    onclick="addToCart(this.dataset.name,
                                    Number(this.dataset.price),
                                    this.dataset.image)">
                Add to Cart
            </button>

        </div>

    </article>

<?php

}

if ($result->num_rows === 0) {
    echo '<p>No products available.</p>';
}

$conn->close();
