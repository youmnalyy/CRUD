<?php

$file = 'products.json';


if (file_exists($file)) {
	$products = json_decode(file_get_contents($file), true);
} else {
	$products = [];
}


if (isset($_POST['add'])) {
	$new = [
		"id" => time(), 
		"name" => $_POST['name'],
		"price" => $_POST['price'],
		"description" => $_POST['description'],
		"image" => $_POST['image']
	];
	$products[] = $new;
	file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));
	header("Location: admin.php");
	exit;
}


if (isset($_POST['update'])) {
	foreach ($products as &$product) {
		if ($product['id'] == $_POST['id']) {
			$product['name'] = $_POST['name'];
			$product['price'] = $_POST['price'];
			$product['description'] = $_POST['description'];
			$product['image'] = $_POST['image'];
			break;
		}
	}
	file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));
	header("Location: admin.php");
	exit;
}


if (isset($_GET['delete'])) {
	$id = $_GET['delete'];
	$products = array_filter($products, fn($p) => $p['id'] != $id);
	file_put_contents($file, json_encode(array_values($products), JSON_PRETTY_PRINT));
	header("Location: admin.php");
	exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Admin Panel - Manage Products</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

	
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
		<div class="container">
			<a class="navbar-brand" href="index.php">My Shop</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav ms-auto">
					<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
					<li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
					<li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
					<li class="nav-item"><a class="nav-link" href="checkout.php">Checkout</a></li>
					<li class="nav-item"><a class="nav-link active" href="admin.php">Admin</a></li>
				</ul>
			</div>
		</div>
	</nav>

	
	<div class="container py-5">

		<h1 class="mb-4 text-center">Admin Panel - Manage Products</h1>

		
		<div class="card mb-5">
			<div class="card-header bg-success text-white">Add New Product</div>
			<div class="card-body">
				<form method="POST" class="row g-3">
					<div class="col-md-6">
						<input type="text" name="name" class="form-control" placeholder="Product Name" required>
					</div>
					<div class="col-md-6">
						<input type="number" name="price" class="form-control" placeholder="Price" required>
					</div>
					<div class="col-md-12">
						<textarea name="description" class="form-control" placeholder="Description"></textarea>
					</div>
					<div class="col-md-12">
						<input type="text" name="image" class="form-control" placeholder="Image URL">
					</div>
					<div class="col-12">
						<button type="submit" name="add" class="btn btn-success w-100">+ Add Product</button>
					</div>
				</form>
			</div>
		</div>

		
		<h3 class="mb-3">All Products</h3>
		<table class="table table-bordered table-hover text-center align-middle">
			<thead class="table-dark">
				<tr>
					<th>Image</th>
					<th>Name</th>
					<th>Price ($)</th>
					<th>Description</th>
					<th style="width: 250px;">Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach($products as $p): ?>
				<tr>
					<td>
						<img src="<?= $p['image'] ?>" width="70" height="70" style="object-fit:cover;border-radius:10px;">
					</td>
					<td><?= htmlspecialchars($p['name']) ?></td>
					<td><?= htmlspecialchars($p['price']) ?></td>
					<td><?= htmlspecialchars($p['description']) ?></td>
					<td>
						
						<button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#edit<?= $p['id'] ?>">✏️ Edit</button>
						
						<a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
						   onclick="return confirm('Are you sure you want to delete this product?')">🗑️ Delete</a>

						
						<div class="collapse mt-3" id="edit<?= $p['id'] ?>">
							<div class="card card-body">
								<form method="POST">
									<input type="hidden" name="id" value="<?= $p['id'] ?>">
									<input type="text" name="name" value="<?= $p['name'] ?>" class="form-control mb-2" required>
									<input type="number" name="price" value="<?= $p['price'] ?>" class="form-control mb-2" required>
									<input type="text" name="description" value="<?= $p['description'] ?>" class="form-control mb-2">
									<input type="text" name="image" value="<?= $p['image'] ?>" class="form-control mb-2">
									<button type="submit" name="update" class="btn btn-success w-100">💾 Save Changes</button>
								</form>
							</div>
						</div>
					</td>
				</tr>
				<?php endforeach; ?>
				<?php if(empty($products)): ?>
				<tr><td colspan="5" class="text-muted">No products added yet.</td></tr>
				<?php endif; ?>
			</tbody>
		</table>

	</div>

	
	<footer class="bg-dark text-white text-center py-3 mt-5">
		<p class="mb-0">&copy; <?= date("Y") ?> My Shop. All rights reserved.</p>
	</footer>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


