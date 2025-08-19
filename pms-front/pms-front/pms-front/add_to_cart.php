<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: index.php');
	exit;
}

$productId = isset($_POST['id']) ? $_POST['id'] : null;
if ($productId === null) {
	header('Location: index.php');
	exit;
}

$productsFile = 'products.json';
$cartFile = 'cart.json';

$products = file_exists($productsFile) ? json_decode(file_get_contents($productsFile), true) : [];
$cart = file_exists($cartFile) ? json_decode(file_get_contents($cartFile), true) : [];

$product = null;
foreach ($products as $p) {
	if ((string)$p['id'] === (string)$productId) {
		$product = $p;
		break;
	}
}

if ($product === null) {
	header('Location: index.php');
	exit;
}

$found = false;
foreach ($cart as &$item) {
	if ((string)$item['id'] === (string)$product['id']) {
		$item['quantity'] = isset($item['quantity']) ? ((int)$item['quantity'] + 1) : 1;
		$found = true;
		break;
	}
}
unset($item);

if (!$found) {
	$cart[] = [
		'id' => $product['id'],
		'name' => $product['name'],
		'price' => (float)$product['price'],
		'quantity' => 1
	];
}

file_put_contents($cartFile, json_encode($cart, JSON_PRETTY_PRINT));

header('Location: cart.php');
exit;


