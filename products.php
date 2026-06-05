<?php
session_start();
if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
include 'db.php';

// Delete
if(isset($_GET['delete'])){
    mysqli_query($conn, "DELETE FROM products WHERE id=".$_GET['delete']);
    header("Location: products.php");
    exit();
}

// Add
if(isset($_POST['add'])){
    $name        = $_POST['name'];
    $category_id = $_POST['category_id'];
    $supplier_id = $_POST['supplier_id'];
    $quantity    = $_POST['quantity'];
    $price       = $_POST['price'];
    $description = $_POST['description'];
    mysqli_query($conn, "INSERT INTO products (name, category_id, supplier_id, quantity, price, description) 
                         VALUES ('$name', '$category_id', '$supplier_id', '$quantity', '$price', '$description')");
    header("Location: products.php");
    exit();
}

// Update
if(isset($_POST['update'])){
    $id          = $_POST['id'];
    $name        = $_POST['name'];
    $category_id = $_POST['category_id'];
    $supplier_id = $_POST['supplier_id'];
    $quantity    = $_POST['quantity'];
    $price       = $_POST['price'];
    $description = $_POST['description'];
    mysqli_query($conn, "UPDATE products SET name='$name', category_id='$category_id', supplier_id='$supplier_id', 
                         quantity='$quantity', price='$price', description='$description' WHERE id=$id");
    header("Location: products.php");
    exit();
}

$categories = mysqli_query($conn, "SELECT * FROM categories");
$suppliers  = mysqli_query($conn, "SELECT * FROM suppliers");
$products   = mysqli_query($conn, "
    SELECT p.*, c.name as cat_name, s.name as sup_name 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    ORDER BY p.id DESC
");

$edit_data = null;
if(isset($_GET['edit'])){
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=".$_GET['edit']));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - MediStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f4f6fb; font-family: 'Segoe UI', sans-serif; }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e3a5f 100%);
            position: fixed;
            top: 0; left: 0;
            padding: 30px 0;
            z-index: 100;
        }
        .sidebar .brand {
            color: white;
            font-size: 20px;
            font-weight: 700;
            padding: 0 25px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar .brand span { color: #38bdf8; }
        .sidebar nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            padding: 12px 25px;
            font-size: 14px;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar nav a:hover,
        .sidebar nav a.active {
            color: white;
            background: rgba(255,255,255,0.08);
            border-left: 3px solid #38bdf8;
        }
        .sidebar nav a i { width: 18px; font-size: 15px; }

        .main { margin-left: 240px; padding: 30px; }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }
        .topbar h1 { font-size: 24px; font-weight: 700; color: #0f172a; }

        .card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            border: none;
        }
        .card h5 {
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 20px;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            font-size: 14px;
            padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56,189,248,0.15);
        }
        .btn-success { background: #22c55e; border: none; border-radius: 10px; padding: 10px 22px; }
        .btn-warning { background: #f59e0b; border: none; border-radius: 10px; padding: 10px 22px; color: white; }
        .btn-danger  { background: #ef4444; border: none; border-radius: 10px; }
        .btn-sm { padding: 5px 14px; font-size: 13px; }

        .table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            padding: 12px 16px;
        }
        .table tbody td {
            padding: 13px 16px;
            font-size: 14px;
            color: #334155;
            border-color: #f1f5f9;
            vertical-align: middle;
        }
        .stock-low  { color: #ef4444; font-weight: 600; }
        .stock-ok   { color: #22c55e; font-weight: 600; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="brand"><i class="fas fa-clinic-medical"></i> Medi<span>Store</span></div>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <nav>
        <a href="index.php"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="products.php" class="active"><i class="fas fa-box"></i> Products</a>
        <a href="suppliers.php"><i class="fas fa-truck"></i> Suppliers</a>
        <a href="orders.php"><i class="fas fa-file-invoice"></i> Orders</a>
    </nav>
</div>

<!-- Main -->
<div class="main">
    <div class="topbar">
        <h1><?= $edit_data ? '✏️ Edit Product' : '📦 Products' ?></h1>
    </div>

    <!-- Add / Edit Form -->
    <div class="card mb-4">
        <h5><?= $edit_data ? 'Edit Product Details' : 'Add New Product' ?></h5>
        <form method="POST">
            <?php if($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-500" style="font-size:13px;color:#64748b;">Product Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Digital Thermometer"
                           value="<?= $edit_data ? $edit_data['name'] : '' ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:13px;color:#64748b;">Category</label>
                    <select name="category_id" class="form-select">
                        <?php
                        $cats = mysqli_query($conn, "SELECT * FROM categories");
                        while($c = mysqli_fetch_assoc($cats)):
                            $sel = ($edit_data && $edit_data['category_id'] == $c['id']) ? 'selected' : '';
                        ?>
                            <option value="<?= $c['id'] ?>" <?= $sel ?>><?= $c['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:13px;color:#64748b;">Supplier</label>
                    <select name="supplier_id" class="form-select">
                        <?php
                        $sups = mysqli_query($conn, "SELECT * FROM suppliers");
                        while($s = mysqli_fetch_assoc($sups)):
                            $sel = ($edit_data && $edit_data['supplier_id'] == $s['id']) ? 'selected' : '';
                        ?>
                            <option value="<?= $s['id'] ?>" <?= $sel ?>><?= $s['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:13px;color:#64748b;">Quantity</label>
                    <input type="number" name="quantity" class="form-control" placeholder="0"
                           value="<?= $edit_data ? $edit_data['quantity'] : '' ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:13px;color:#64748b;">Price (Rs.)</label>
                    <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00"
                           value="<?= $edit_data ? $edit_data['price'] : '' ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label" style="font-size:13px;color:#64748b;">Description</label>
                    <input type="text" name="description" class="form-control" placeholder="Short description"
                           value="<?= $edit_data ? $edit_data['description'] : '' ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end gap-2">
                    <?php if($edit_data): ?>
                        <button type="submit" name="update" class="btn btn-warning w-100">
                            <i class="fas fa-save me-1"></i> Update Product
                        </button>
                        <a href="products.php" class="btn btn-secondary w-100">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add" class="btn btn-success w-100">
                            <i class="fas fa-plus me-1"></i> Add Product
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="card">
        <h5>All Products</h5>
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th>Stock</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $found = false;
            while($row = mysqli_fetch_assoc($products)):
                $found = true;
            ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><strong><?= $row['name'] ?></strong><br>
                        <small style="color:#94a3b8;"><?= $row['description'] ?></small></td>
                    <td><?= $row['cat_name'] ?></td>
                    <td><?= $row['sup_name'] ?></td>
                    <td class="<?= $row['quantity'] < 10 ? 'stock-low' : 'stock-ok' ?>">
                        <?= $row['quantity'] ?> <?= $row['quantity'] < 10 ? '⚠️' : '✅' ?>
                    </td>
                    <td>Rs. <?= number_format($row['price'], 0) ?></td>
                    <td>
                        <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this item?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile;
            if(!$found): ?>
                <tr>
                    <td colspan="7" class="text-center py-4" style="color:#94a3b8;">
                        Koi products nahi — upar se add karo! 📦
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

</body>
</html>