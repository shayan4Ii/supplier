<?php
require_once 'auth_check.php';
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $total = $_POST['quantity'] * $_POST['unit_price'];
            $stmt = $pdo->prepare("INSERT INTO purchases (supplier_id, product_name, quantity, unit_price, total_amount, purchase_date, status, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['supplier_id'], $_POST['product_name'], $_POST['quantity'], $_POST['unit_price'], $total, $_POST['purchase_date'], $_POST['status'], $_POST['notes']]);
            header('Location: purchases.php?success=added');
            exit;
        } elseif ($_POST['action'] == 'update') {
            $total = $_POST['quantity'] * $_POST['unit_price'];
            $stmt = $pdo->prepare("UPDATE purchases SET supplier_id=?, product_name=?, quantity=?, unit_price=?, total_amount=?, purchase_date=?, status=?, notes=? WHERE id=?");
            $stmt->execute([$_POST['supplier_id'], $_POST['product_name'], $_POST['quantity'], $_POST['unit_price'], $total, $_POST['purchase_date'], $_POST['status'], $_POST['notes'], $_POST['id']]);
            header('Location: purchases.php?success=updated');
            exit;
        }
    }
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM purchases WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header('Location: purchases.php?success=deleted');
    exit;
}

$editPurchase = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM purchases WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $editPurchase = $stmt->fetch();
}

$stmt = $pdo->query("SELECT * FROM suppliers ORDER BY name");
$suppliers = $stmt->fetchAll();

$stmt = $pdo->query("
    SELECT p.*, s.name as supplier_name 
    FROM purchases p 
    JOIN suppliers s ON p.supplier_id = s.id 
    ORDER BY p.created_at DESC
");
$purchases = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchases - Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Supplier & Purchase Management System</h1>
            <nav style="display: flex; justify-content: space-between; align-items: center;">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="suppliers.php">Suppliers</a></li>
                    <li><a href="purchases.php" class="active">Purchases</a></li>
                </ul>
                <div style="color: white; display: flex; gap: 20px; align-items: center;">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?></span>
                    <a href="logout.php" style="color: white; text-decoration: none; padding: 8px 16px; background: rgba(255,255,255,0.2); border-radius: 5px;">Logout</a>
                </div>
            </nav>
        </header>

        <main>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert success">
                    Purchase successfully <?php echo htmlspecialchars($_GET['success']); ?>!
                </div>
            <?php endif; ?>

            <div class="form-section">
                <h2><?php echo $editPurchase ? 'Edit Purchase' : 'Add New Purchase'; ?></h2>
                <form method="POST" action="purchases.php">
                    <input type="hidden" name="action" value="<?php echo $editPurchase ? 'update' : 'add'; ?>">
                    <?php if ($editPurchase): ?>
                        <input type="hidden" name="id" value="<?php echo $editPurchase['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="supplier_id">Supplier:</label>
                        <select id="supplier_id" name="supplier_id" required>
                            <option value="">Select a supplier</option>
                            <?php foreach($suppliers as $supplier): ?>
                                <option value="<?php echo $supplier['id']; ?>" 
                                    <?php echo ($editPurchase && $editPurchase['supplier_id'] == $supplier['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($supplier['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="product_name">Product Name:</label>
                        <input type="text" id="product_name" name="product_name" required 
                               value="<?php echo $editPurchase ? htmlspecialchars($editPurchase['product_name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" min="1" required 
                               value="<?php echo $editPurchase ? $editPurchase['quantity'] : ''; ?>"
                               onchange="calculateTotal()">
                    </div>
                    
                    <div class="form-group">
                        <label for="unit_price">Unit Price ($):</label>
                        <input type="number" id="unit_price" name="unit_price" step="0.01" min="0" required 
                               value="<?php echo $editPurchase ? $editPurchase['unit_price'] : ''; ?>"
                               onchange="calculateTotal()">
                    </div>
                    
                    <div class="form-group">
                        <label>Total Amount:</label>
                        <div id="total_display" class="total-display">$0.00</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="purchase_date">Purchase Date:</label>
                        <input type="date" id="purchase_date" name="purchase_date" required 
                               value="<?php echo $editPurchase ? $editPurchase['purchase_date'] : date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status:</label>
                        <select id="status" name="status" required>
                            <option value="pending" <?php echo ($editPurchase && $editPurchase['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="completed" <?php echo ($editPurchase && $editPurchase['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo ($editPurchase && $editPurchase['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes:</label>
                        <textarea id="notes" name="notes" rows="3"><?php echo $editPurchase ? htmlspecialchars($editPurchase['notes']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-buttons">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editPurchase ? 'Update Purchase' : 'Add Purchase'; ?>
                        </button>
                        <?php if ($editPurchase): ?>
                            <a href="purchases.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="table-section">
                <h2>Purchase List</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Supplier</th>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($purchases as $purchase): ?>
                            <tr>
                                <td><?php echo $purchase['id']; ?></td>
                                <td><?php echo $purchase['purchase_date']; ?></td>
                                <td><?php echo htmlspecialchars($purchase['supplier_name']); ?></td>
                                <td><?php echo htmlspecialchars($purchase['product_name']); ?></td>
                                <td><?php echo $purchase['quantity']; ?></td>
                                <td>$<?php echo number_format($purchase['unit_price'], 2); ?></td>
                                <td>$<?php echo number_format($purchase['total_amount'], 2); ?></td>
                                <td><span class="status status-<?php echo $purchase['status']; ?>"><?php echo $purchase['status']; ?></span></td>
                                <td class="actions">
                                    <a href="?edit=<?php echo $purchase['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="?delete=<?php echo $purchase['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this purchase?')" 
                                       class="btn-delete">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
        
        <footer>
            <p>&copy; 2024 Supplier Management System. All rights reserved.</p>
        </footer>
    </div>

    <script>
        function calculateTotal() {
            const quantity = document.getElementById('quantity').value;
            const unitPrice = document.getElementById('unit_price').value;
            const total = (quantity * unitPrice).toFixed(2);
            document.getElementById('total_display').innerHTML = '$' + total;
        }

        window.onload = function() {
            calculateTotal();
        };
    </script>
</body>
</html>