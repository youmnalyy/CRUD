<?php require_once('inc/header.php'); ?>

<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Your Cart</h1>
        </div>
    </div>
</header>

<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-8 mx-auto">
                <div class="border p-3">
                    <h3>Products in Cart</h3>
                    <ul class="list-unstyled">
                        <?php
                        $cartFile = 'cart.json';
                        $cart = file_exists($cartFile) ? json_decode(file_get_contents($cartFile), true) : [];

                        $total = 0;
                        if (!empty($cart)) {
                            foreach ($cart as $item) {
                                $lineTotal = $item['price'] * $item['quantity'];
                                $total += $lineTotal;
                                echo "<li class='border p-2 my-1'>{$item['name']} - {$item['quantity']} x {$item['price']}$ = <b>{$lineTotal}$</b></li>";
                            }
                        } else {
                            echo "<li>No products in cart</li>";
                        }
                        ?>
                    </ul>
                    <h3>Total: <?php echo $total; ?> $</h3>
                    <div class="mt-3 d-flex gap-2">
                        <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
                        <a href="checkout.php" class="btn btn-success<?= $total > 0 ? '' : ' disabled' ?>">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>
