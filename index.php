<?php
require_once 'auth_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier & Purchase Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Supplier & Purchase Management System</h1>
            <nav style="display: flex; justify-content: space-between; align-items: center;">
                <ul>
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="suppliers.php">Suppliers</a></li>
                    <li><a href="purchases.php">Purchases</a></li>
                </ul>
                <div style="color: white; display: flex; gap: 20px; align-items: center;">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?></span>
                    <a href="logout.php" style="color: white; text-decoration: none; padding: 8px 16px; background: rgba(255,255,255,0.2); border-radius: 5px;">Logout</a>
                </div>
            </nav>
        </header>

        <main>
            <div class="dashboard">
                <h2>Dashboard</h2>
                <div class="stats-container">
                    <?php
                    require_once 'db_config.php';
                    
                    try {
                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM suppliers");
                        $supplierCount = $stmt->fetch()['total'];
                        
                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM purchases");
                        $purchaseCount = $stmt->fetch()['total'];
                        
                        $stmt = $pdo->query("SELECT SUM(total_amount) as total FROM purchases WHERE status='completed'");
                        $totalSpent = $stmt->fetch()['total'] ?? 0;
                        
                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM purchases WHERE status='pending'");
                        $pendingOrders = $stmt->fetch()['total'];
                    } catch(PDOException $e) {
                        $supplierCount = 0;
                        $purchaseCount = 0;
                        $totalSpent = 0;
                        $pendingOrders = 0;
                    }
                    ?>
                    
                    <div class="stat-card">
                        <h3>Total Suppliers</h3>
                        <p class="stat-number"><?php echo $supplierCount; ?></p>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Total Purchases</h3>
                        <p class="stat-number"><?php echo $purchaseCount; ?></p>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Total Spent</h3>
                        <p class="stat-number">$<?php echo number_format($totalSpent, 2); ?></p>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Pending Orders</h3>
                        <p class="stat-number"><?php echo $pendingOrders; ?></p>
                    </div>
                </div>
                
                <div class="recent-section">
                    <h3>Recent Purchases</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Supplier</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $stmt = $pdo->query("
                                    SELECT p.*, s.name as supplier_name 
                                    FROM purchases p 
                                    JOIN suppliers s ON p.supplier_id = s.id 
                                    ORDER BY p.created_at DESC 
                                    LIMIT 5
                                ");
                                
                                while($row = $stmt->fetch()) {
                                    $statusClass = 'status-' . $row['status'];
                                    echo "<tr>
                                        <td>{$row['purchase_date']}</td>
                                        <td>{$row['supplier_name']}</td>
                                        <td>{$row['product_name']}</td>
                                        <td>$" . number_format($row['total_amount'], 2) . "</td>
                                        <td><span class='status {$statusClass}'>{$row['status']}</span></td>
                                    </tr>";
                                }
                            } catch(PDOException $e) {
                                echo "<tr><td colspan='5'>Unable to fetch recent purchases</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        
        <footer>
            <p>&copy; 2024 Supplier Management System. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>