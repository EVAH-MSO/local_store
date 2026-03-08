<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

// Connect to database
$conn = new PDO("mysql:host=localhost;dbname=local_store","root","");

// Handle mark delivered action
if(isset($_GET['mark_delivered'])){
    $order_id = (int)$_GET['mark_delivered'];
    $stmt = $conn->prepare("UPDATE orders SET status='Delivered' WHERE id=?");
    $stmt->execute([$order_id]);
    header("Location: orders.php"); // refresh page
    exit;
}

// Fetch all orders
$stmt = $conn->prepare("SELECT * FROM orders ORDER BY id DESC");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Orders</title>
<style>
body { margin:0; font-family: Arial; background:#f4f6f8; padding:20px;}
h2{text-align:center;color:#2c3e50;margin-bottom:20px;}
.orders-table {width:100%;border-collapse:collapse;margin:0 auto;}
.orders-table th, .orders-table td {border:1px solid #ccc;padding:12px;text-align:center;}
.orders-table th {background:#3498db;color:white;}
.orders-table tr:nth-child(even){background:#f9f9f9;}
.orders-table tr:hover{background:#f1f1f1;}
.status {padding:5px 10px;border-radius:5px;color:white;font-weight:bold;}
.pending {background:#e67e22;}
.delivered {background:#2ecc71;}
.action-btn {padding:5px 10px;background:#3498db;color:white;text-decoration:none;border-radius:5px;}
.action-btn:hover {background:#2980b9;}
.back-btn {display:inline-block;margin-top:15px;padding:10px 20px;background:#3498db;color:white;text-decoration:none;border-radius:5px;}
.back-btn:hover {background:#2980b9;}
</style>
</head>
<body>

<h2>Placed Orders</h2>

<?php if(count($orders) == 0): ?>
    <p style="text-align:center;">No orders placed yet.</p>
<?php else: ?>
<table class="orders-table">
<tr>
<th>ID</th>
<th>Customer Name</th>
<th>Email</th>
<th>Address</th>
<th>Status</th>
<th>Placed At</th>
<th>Action</th>
</tr>
<?php foreach($orders as $order): ?>
<tr>
<td><?php echo $order['id']; ?></td>
<td><?php echo htmlspecialchars($order['customer_name']); ?></td>
<td><?php echo htmlspecialchars($order['email']); ?></td>
<td><?php echo htmlspecialchars($order['address']); ?></td>
<td>
<span class="status <?php echo strtolower($order['status'] ?? 'pending'); ?>">
<?php echo ucfirst($order['status'] ?? 'Pending'); ?>
</span>
</td>
<td><?php echo $order['created_at'] ?? '-'; ?></td>
<td>
<?php if(($order['status'] ?? 'Pending') != 'Delivered'): ?>
<a class="action-btn" href="orders.php?mark_delivered=<?php echo $order['id']; ?>">Mark Delivered</a>
<?php else: ?>
<span style="color:green;">✔ Delivered</span>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

<a href="dashboard.php" class="back-btn">Back to Dashboard</a>

</body>
</html>