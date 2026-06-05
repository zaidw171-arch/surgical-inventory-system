

<?php
session_start();
if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
include 'db.php';

// Delete order
if(isset($_GET['delete'])){
    mysqli_query($conn, "DELETE FROM orders WHERE id=".$_GET['delete']);
    header("Location: orders.php");
    exit();
}

// Place new order
if(isset($_POST['add'])){
    $supplier_id = $_POST['supplier_id'];
    $order_date  = $_POST['order_date'];
    $status      = 'Pending';

    // Pehle order insert karo
    mysqli_query($conn, "INSERT INTO orders (supplier_id, order_date, status) 
                         VALUES ('$supplier_id', '$order_date', '$status')");
    $order_id = mysqli_insert_id($conn);

    // Phir har item insert karo
    $products  = $_POST['product_id'];
    $quantities = $_POST['quantity'];
    $prices    = $_POST['item_price'];

    foreach($products as $i => $pid){
        if(!empty($pid) && $quantities[$i] > 0){
            mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) 
                                 VALUES ('$order_id', '$pid', '{$quantities[$i]}', '{$prices[$i]}')");
        }
    }

    header("Location: orders.php");
    exit();
}

// Update status
if(isset($_POST['update'])){
    $id     = $_POST['id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$id");
    header("Location: orders.php");
    exit();
}

$suppliers = mysqli_query($conn, "SELECT * FROM suppliers");
$products  = mysqli_query($conn, "SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id");
$orders    = mysqli_query($conn, "SELECT o.*, s.name as sup_name 
                                  FROM orders o
                                  LEFT JOIN suppliers s ON o.supplier_id = s.id
                                  ORDER BY o.id DESC");

$edit_data = null;
if(isset($_GET['edit'])){
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id=".$_GET['edit']));
}

// Products array for JS
$prod_list = [];
$res = mysqli_query($conn, "SELECT * FROM products");
while($p = mysqli_fetch_assoc($res)) $prod_list[] = $p;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - MediStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f4f6fb; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: 240px; height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e3a5f 100%);
            position: fixed; top: 0; left: 0; padding: 30px 0; z-index: 100;
        }
        .sidebar .brand {
            color: white; font-size: 20px; font-weight: 700;
            padding: 0 25px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar .brand span { color: #38bdf8; }
        .sidebar nav a {
            display: flex; align-items: center; gap: 12px;
            color: rgba(255,255,255,0.65); text-decoration: none;
            padding: 12px 25px; font-size: 14px; transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar nav a:hover, .sidebar nav a.active {
            color: white; background: rgba(255,255,255,0.08);
            border-left: 3px solid #38bdf8;
        }
        .sidebar nav a i { width: 18px; font-size: 15px; }
        .main { margin-left: 240px; padding: 30px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; }
        .topbar h1 { font-size: 24px; font-weight: 700; color: #0f172a; }
        .card { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: none; margin-bottom: 24px; }
        .card h5 { font-size: 16px; font-weight: 600; color: #0f172a; margin-bottom: 20px; }
        .form-control, .form-select { border-radius: 10px; border: 1px solid #e2e8f0; font-size: 14px; padding: 10px 14px; }
        .form-control:focus, .form-select:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56,189,248,0.15); }
        .table thead th { background: #f8fafc; color: #475569; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; border: none; padding: 12px 16px; }
        .table tbody td { padding: 13px 16px; font-size: 14px; color: #334155; border-color: #f1f5f9; vertical-align: middle; }

        /* Item rows */
        .item-row { background: #f8fafc; border-radius: 12px; padding: 14px; margin-bottom: 10px; position: relative; }
        .remove-btn { position: absolute; top: 10px; right: 10px; background: #fee2e2; border: none; color: #ef4444; border-radius: 8px; width: 30px; height: 30px; cursor: pointer; font-size: 14px; }
        .remove-btn:hover { background: #ef4444; color: white; }
        .add-item-btn { border: 2px dashed #38bdf8; background: transparent; color: #38bdf8; border-radius: 12px; padding: 10px; width: 100%; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .add-item-btn:hover { background: #eff6ff; }
        .order-total { background: #0f172a; color: white; border-radius: 12px; padding: 14px 20px; font-size: 16px; font-weight: 700; text-align: right; margin-top: 10px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand"><i class="fas fa-clinic-medical"></i> Medi<span>Store</span></div>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <nav>
        <a href="index.php"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="products.php"><i class="fas fa-box"></i> Products</a>
        <a href="suppliers.php"><i class="fas fa-truck"></i> Suppliers</a>
        <a href="orders.php" class="active"><i class="fas fa-file-invoice"></i> Orders</a>
    </nav>
</div>

<div class="main">
    <div class="topbar">
        <h1>📋 Orders</h1>
    </div>

    <!-- New Order Form -->
    <?php if(!$edit_data): ?>
    <div class="card">
        <h5>Place New Order</h5>
        <form method="POST" id="orderForm">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label" style="font-size:13px;color:#64748b;">Supplier</label>
                    <select name="supplier_id" class="form-select" required>
                        <option value="">-- Select Supplier --</option>
                        <?php
                        $suppliers = mysqli_query($conn, "SELECT * FROM suppliers");
                        while($s = mysqli_fetch_assoc($suppliers)): ?>
                            <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" style="font-size:13px;color:#64748b;">Order Date</label>
                    <input type="date" name="order_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>

            <!-- Items Section -->
            <label class="form-label fw-bold" style="color:#0f172a;">Order Items</label>
            <div id="itemsContainer">
                <!-- JS se items add honge -->
            </div>

            <button type="button" class="add-item-btn mt-2" onclick="addItem()">
                <i class="fas fa-plus me-2"></i> Add Item
            </button>

            <div class="order-total mt-3">
                Total: Rs. <span id="totalAmount">0</span>
            </div>

            <div class="mt-3">
                <button type="submit" name="add" class="btn btn-success px-4">
                    <i class="fas fa-paper-plane me-2"></i> Place Order
                </button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- Edit Status -->
    <?php if($edit_data): ?>
    <div class="card">
        <h5>Update Order Status</h5>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <div class="row g-3">
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option <?= $edit_data['status']=='Pending'   ? 'selected':'' ?>>Pending</option>
                        <option <?= $edit_data['status']=='Received'  ? 'selected':'' ?>>Received</option>
                        <option <?= $edit_data['status']=='Cancelled' ? 'selected':'' ?>>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" name="update" class="btn btn-warning">Update Status</button>
                    <a href="orders.php" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- Orders Table -->
    <div class="card">
        <h5>All Orders</h5>
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Supplier</th>
                    <th>Items</th>
                    <th>Total Amount</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $orders = mysqli_query($conn, "SELECT o.*, s.name as sup_name FROM orders o LEFT JOIN suppliers s ON o.supplier_id = s.id ORDER BY o.id DESC");
            $found = false;
            while($row = mysqli_fetch_assoc($orders)):
                $found = true;
                // Items count & total
                $items_res = mysqli_query($conn, "SELECT COUNT(*) as cnt, SUM(quantity * price) as total FROM order_items WHERE order_id=".$row['id']);
                $items_data = mysqli_fetch_assoc($items_res);
                $color = $row['status']=='Received' ? 'success' : ($row['status']=='Pending' ? 'warning' : 'danger');
            ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['sup_name'] ?></td>
                    <td>
                        <?php
                        $ilist = mysqli_query($conn, "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id=".$row['id']);
                        while($it = mysqli_fetch_assoc($ilist)):
                        ?>
                            <small class="d-block"><?= $it['name'] ?> × <?= $it['quantity'] ?></small>
                        <?php endwhile; ?>
                    </td>
                    <td><strong>Rs. <?= number_format($items_data['total'] ?? 0, 0) ?></strong></td>
                    <td><?= $row['order_date'] ?></td>
                    <td><span class="badge bg-<?= $color ?>"><?= $row['status'] ?></span></td>
                    <td>
                        <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm me-1"><i class="fas fa-edit"></i></a>
                        <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this order?\nThis action cannot be undone.')">
                           <i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endwhile;
            if(!$found): ?>
                <tr><td colspan="7" class="text-center py-4" style="color:#94a3b8;">Koi orders nahi abhi tak 📋</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const products = <?= json_encode($prod_list) ?>;
let itemCount = 0;

function addItem(){
    itemCount++;
    const div = document.createElement('div');
    div.className = 'item-row';
    div.id = 'item_' + itemCount;

    let options = '<option value="">-- Select Product --</option>';
    products.forEach(p => {
        options += `<option value="${p.id}" data-price="${p.price}">${p.name} (Rs. ${parseInt(p.price).toLocaleString()})</option>`;
    });

    div.innerHTML = `
        <button type="button" class="remove-btn" onclick="removeItem(${itemCount})">
            <i class="fas fa-times"></i>
        </button>
        <div class="row g-2">
            <div class="col-md-6">
                <label style="font-size:12px;color:#64748b;">Product</label>
                <select name="product_id[]" class="form-select product-select" onchange="updatePrice(this, ${itemCount})" required>
                    ${options}
                </select>
            </div>
            <div class="col-md-3">
                <label style="font-size:12px;color:#64748b;">Quantity</label>
                <input type="number" name="quantity[]" class="form-control item-qty" min="1" value="1"
                       oninput="calcTotal()" required>
            </div>
            <div class="col-md-3">
                <label style="font-size:12px;color:#64748b;">Unit Price (Rs.)</label>
                <input type="number" name="item_price[]" id="price_${itemCount}" class="form-control item-price"
                       placeholder="0" oninput="calcTotal()" required>
            </div>
        </div>
    `;
    document.getElementById('itemsContainer').appendChild(div);
    calcTotal();
}

function updatePrice(sel, id){
    const selected = sel.options[sel.selectedIndex];
    const price = selected.getAttribute('data-price') || 0;
    document.getElementById('price_' + id).value = parseFloat(price).toFixed(0);
    calcTotal();
}

function removeItem(id){
    document.getElementById('item_' + id).remove();
    calcTotal();
}

function calcTotal(){
    let total = 0;
    const qtys   = document.querySelectorAll('.item-qty');
    const prices = document.querySelectorAll('.item-price');
    qtys.forEach((q, i) => {
        total += (parseFloat(q.value) || 0) * (parseFloat(prices[i].value) || 0);
    });
    document.getElementById('totalAmount').textContent = total.toLocaleString();
}

// Page load pa ek item auto add karo
addItem();
</script>

</body>
</html>