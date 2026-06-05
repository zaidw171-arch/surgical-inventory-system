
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
    mysqli_query($conn, "DELETE FROM suppliers WHERE id=".$_GET['delete']);
    header("Location: suppliers.php");
}

// Add
if(isset($_POST['add'])){
    $name    = $_POST['name'];
    $phone   = $_POST['phone'];
    $email   = $_POST['email'];
    $address = $_POST['address'];
    mysqli_query($conn, "INSERT INTO suppliers (name, phone, email, address) 
                         VALUES ('$name', '$phone', '$email', '$address')");
    header("Location: suppliers.php");
}

// Update
if(isset($_POST['update'])){
    $id      = $_POST['id'];
    $name    = $_POST['name'];
    $phone   = $_POST['phone'];
    $email   = $_POST['email'];
    $address = $_POST['address'];
    mysqli_query($conn, "UPDATE suppliers SET name='$name', phone='$phone', email='$email', address='$address' WHERE id=$id");
    header("Location: suppliers.php");
}

$suppliers = mysqli_query($conn, "SELECT * FROM suppliers");

$edit_data = null;
if(isset($_GET['edit'])){
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM suppliers WHERE id=".$_GET['edit']));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Suppliers - Surgical Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .navbar { background: #1a1a2e; }
        .card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
<nav class="navbar navbar-dark px-4 py-3">
    <span class="navbar-brand fw-bold fs-4">🏥 Surgical Instruments Inventory</span>
    <div>
        <a href="index.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
        <a href="products.php" class="btn btn-outline-light btn-sm me-2">Products</a>
        <a href="suppliers.php" class="btn btn-outline-light btn-sm me-2">Suppliers</a>
        <a href="orders.php" class="btn btn-outline-light btn-sm">Orders</a>
    </div>
</nav>

<div class="container mt-4">

    <!-- Add / Edit Form -->
    <div class="card p-4 mb-4">
        <h5><?= $edit_data ? '✏️ Edit Supplier' : '➕ Add New Supplier' ?></h5>
        <form method="POST">
            <?php if($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="name" class="form-control" placeholder="Supplier Name"
                           value="<?= $edit_data ? $edit_data['name'] : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="phone" class="form-control" placeholder="Phone Number"
                           value="<?= $edit_data ? $edit_data['phone'] : '' ?>">
                </div>
                <div class="col-md-3">
                    <input type="email" name="email" class="form-control" placeholder="Email"
                           value="<?= $edit_data ? $edit_data['email'] : '' ?>">
                </div>
                <div class="col-md-3">
                    <input type="text" name="address" class="form-control" placeholder="Address"
                           value="<?= $edit_data ? $edit_data['address'] : '' ?>">
                </div>
                <div class="col-md-12">
                    <?php if($edit_data): ?>
                        <button type="submit" name="update" class="btn btn-warning">Update Supplier</button>
                    <?php else: ?>
                        <button type="submit" name="add" class="btn btn-success">Add Supplier</button>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <!-- Suppliers Table -->
    <div class="card p-4">
        <h5 class="mb-3">All Suppliers</h5>
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($suppliers)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['phone'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['address'] ?></td>
                    <td>
                        <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>