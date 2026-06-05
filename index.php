<?php
session_start();
if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Surgical Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .navbar { background: #1a1a2e; }
        .card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .stat-card { color: white; border-radius: 15px; padding: 20px; }
        .bg-products { background: linear-gradient(135deg, #667eea, #764ba2); }
        .bg-suppliers { background: linear-gradient(135deg, #f093fb, #f5576c); }
        .bg-orders { background: linear-gradient(135deg, #4facfe, #00f2fe); }
        .bg-lowstock { background: linear-gradient(135deg, #ff9a00, #ff6b00); }
    </style>
</head>
<body>

<!-- Navbar -->
<a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
<nav class="navbar navbar-dark px-4 py-3">
    <span class="navbar-brand fw-bold fs-4">🏥 Surgical Instruments Inventory</span>
    <div>
        <a href="products.php" class="btn btn-outline-light btn-sm me-2">Products</a>
        <a href="suppliers.php" class="btn btn-outline-light btn-sm me-2">Suppliers</a>
        <a href="orders.php" class="btn btn-outline-light btn-sm">Orders</a>
    </div>
</nav>

<div class="container mt-4">
    <h5 class="mb-4 text-muted">Dashboard Overview</h5>

    <?php
    $total_products  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];
    $total_suppliers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM suppliers"))['total'];
    $total_orders    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'];
    $low_stock       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE quantity < 10"))['total'];
    ?>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card bg-products">
                <h6>Total Products</h6>
                <h2><?= $total_products ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-suppliers">
                <h6>Total Suppliers</h6>
                <h2><?= $total_suppliers ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-orders">
                <h6>Total Orders</h6>
                <h2><?= $total_orders ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-lowstock">
                <h6>⚠️ Low Stock</h6>
                <h2><?= $low_stock ?></h2>
            </div>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <?php
    $low = mysqli_query($conn, "SELECT * FROM products WHERE quantity < 10");
    if (mysqli_num_rows($low) > 0): ?>
    <div class="alert alert-warning">
        <strong>⚠️ Low Stock Alert!</strong> there are shortage of some products in our Inventory!.
        <ul class="mb-0 mt-2">
        <?php while($row = mysqli_fetch_assoc($low)): ?>
            <li><?= $row['name'] ?> — Qty: <strong><?= $row['quantity'] ?></strong></li>
        <?php endwhile; ?>
        </ul>
    </div>
    <?php endif; ?>

    <!-- Recent Products Table -->
    <div class="card p-4">
        <h6 class="mb-3">Recent Products</h6>
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Price (Rs.)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $products = mysqli_query($conn, "
                SELECT p.*, c.name as cat_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id
                ORDER BY p.id DESC LIMIT 10
            ");
            while($row = mysqli_fetch_assoc($products)):
            ?>
                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['cat_name'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= number_format($row['price'], 2) ?></td>
                    <td>
                        <?php if($row['quantity'] < 10): ?>
                            <span class="badge bg-danger">Low Stock</span>
                        <?php else: ?>
                            <span class="badge bg-success">In Stock</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>