<?php require_once('inc/header.php'); ?>

<?php
$ordersFile = 'orders.json';
$orders = file_exists($ordersFile) ? json_decode(file_get_contents($ordersFile), true) : [];
?>

<header class="bg-dark py-5">
	<div class="container px-4 px-lg-5 my-5">
		<div class="text-center text-white">
			<h1 class="display-4 fw-bolder">Orders</h1>
			<p class="lead fw-normal text-white-50 mb-0">All placed orders</p>
		</div>
	</div>
</header>

<section class="py-5">
	<div class="container px-4 px-lg-5 mt-5">
		<?php if (empty($orders)): ?>
			<div class="alert alert-info text-center">No orders yet.</div>
		<?php else: ?>
			<div class="table-responsive">
				<table class="table table-striped align-middle">
					<thead class="table-dark">
						<tr>
							<th>#</th>
							<th>Date</th>
							<th>Customer</th>
							<th>Email</th>
							<th>Phone</th>
							<th>Address</th>
							<th>Items</th>
							<th>Total ($)</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($orders as $idx => $order): ?>
							<tr>
								<td><?= $idx + 1 ?></td>
								<td><?= htmlspecialchars($order['date'] ?? '') ?></td>
								<td><?= htmlspecialchars($order['name'] ?? '') ?></td>
								<td><?= htmlspecialchars($order['email'] ?? '') ?></td>
								<td><?= htmlspecialchars($order['phone'] ?? '') ?></td>
								<td><?= htmlspecialchars($order['address'] ?? '') ?></td>
								<td><?= is_array($order['cart'] ?? null) ? array_sum(array_map(function($it){return (int)($it['quantity'] ?? 0);}, $order['cart'])) : 0 ?></td>
								<td><?= htmlspecialchars($order['total'] ?? 0) ?></td>
							</tr>
							<tr>
								<td colspan="8">
									<div class="p-3 border rounded bg-light">
										<h6 class="mb-3">Items</h6>
										<?php if (!empty($order['cart'])): ?>
											<ul class="list-unstyled mb-0">
												<?php foreach ($order['cart'] as $it): ?>
													<li class="my-1">
														<?= htmlspecialchars($it['name']) ?> - <?= (int)$it['quantity'] ?> x $<?= htmlspecialchars($it['price']) ?> = <strong>$<?= (float)$it['price'] * (int)$it['quantity'] ?></strong>
													</li>
												<?php endforeach; ?>
											</ul>
										<?php else: ?>
											<span class="text-muted">No items</span>
										<?php endif; ?>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php require_once('inc/footer.php'); ?>


