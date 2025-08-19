<?php require_once('inc/header.php'); ?>

<?php
$cartFile = 'cart.json';
$orderFile = 'orders.json';

$cart = file_exists($cartFile) ? json_decode(file_get_contents($cartFile), true) : [];
$total = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order = [
        "name" => $_POST['name'],
        "email" => $_POST['email'],
        "address" => $_POST['address'],
        "phone" => $_POST['phone'],
        "notes" => $_POST['notes'],
        "cart" => $cart,
        "total" => array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart)),
        "date" => date("Y-m-d H:i:s")
    ];

    $orders = file_exists($orderFile) ? json_decode(file_get_contents($orderFile), true) : [];
    $orders[] = $order;
    file_put_contents($orderFile, json_encode($orders, JSON_PRETTY_PRINT));

    
    file_put_contents($cartFile, json_encode([], JSON_PRETTY_PRINT));

    echo "<div class='alert alert-success text-center'>Order placed successfully!</div>";
}
?>

<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Checkout</h1>
        </div>
    </div>
</header>

<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-4">
                <div class="border p-2">
                    <h3>Your Cart</h3>
                    <ul class="list-unstyled">
                        <?php
                        if (!empty($cart)) {
                            foreach ($cart as $item) {
                                $lineTotal = $item['price'] * $item['quantity'];
                                $total += $lineTotal;
                                echo "<li class='border p-2 my-1'>{$item['name']} - {$item['quantity']} x {$item['price']}$</li>";
                            }
                        } else {
                            echo "<li>No products in cart</li>";
                        }
                        ?>
                    </ul>
                    <h3>Total: <?php echo $total; ?> $</h3>
                </div>
            </div>
            <div class="col-8">
                <form method="POST" class="form border my-2 p-3">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Notes</label>
                        <input type="text" name="notes" class="form-control">
                    </div>
                    <div class="mb-3">
                        <input type="submit" value="Send" class="btn btn-success">
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>
