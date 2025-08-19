<?php require_once('inc/header.php'); ?>

<!-- Header-->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Shop in style</h1>
            <p class="lead fw-normal text-white-50 mb-0">Browse our latest products</p>
        </div>
    </div>
</header>

<!-- Products Section -->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row gx-4 gx-lg-5 row-cols-1 row-cols-md-2 row-cols-xl-4 justify-content-center">
            <?php
                $products = file_exists('products.json') ? json_decode(file_get_contents('products.json'), true) : [];
                if (!empty($products)):
                    foreach ($products as $product):
                        $image = trim($product['image']) !== '' ? $product['image'] : 'https://via.placeholder.com/450x300?text=No+Image';
            ?>
            <div class="col mb-5">
                <div class="card h-100">
                    <img class="card-img-top" src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
                    <div class="card-body p-4">
                        <div class="text-center">
                            <h5 class="fw-bolder"><?= htmlspecialchars($product['name']) ?></h5>
                            <span>$<?= htmlspecialchars($product['price']) ?></span>
                        </div>
                    </div>
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            <form method="POST" action="add_to_cart.php">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>">
                                <button class="btn btn-outline-dark mt-auto" type="submit">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                    endforeach;
                else:
            ?>
            <div class="col-12 text-center text-muted">No products found.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>
