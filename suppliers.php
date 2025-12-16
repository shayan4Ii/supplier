<?php
require_once 'auth_check.php';
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $stmt = $pdo->prepare("INSERT INTO suppliers (name, contact_person, email, phone, address) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['name'], $_POST['contact_person'], $_POST['email'], $_POST['phone'], $_POST['address']]);
            header('Location: suppliers.php?success=added');
            exit;
        } elseif ($_POST['action'] == 'update') {
            $stmt = $pdo->prepare("UPDATE suppliers SET name=?, contact_person=?, email=?, phone=?, address=? WHERE id=?");
            $stmt->execute([$_POST['name'], $_POST['contact_person'], $_POST['email'], $_POST['phone'], $_POST['address'], $_POST['id']]);
            header('Location: suppliers.php?success=updated');
            exit;
        }
    }
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM suppliers WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header('Location: suppliers.php?success=deleted');
    exit;
}

$editSupplier = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM suppliers WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $editSupplier = $stmt->fetch();
}

$stmt = $pdo->query("SELECT * FROM suppliers ORDER BY created_at DESC");
$suppliers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppliers - Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Supplier & Purchase Management System</h1>
            <nav style="display: flex; justify-content: space-between; align-items: center;">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="suppliers.php" class="active">Suppliers</a></li>
                    <li><a href="purchases.php">Purchases</a></li>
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
                    Supplier successfully <?php echo htmlspecialchars($_GET['success']); ?>!
                </div>
            <?php endif; ?>

            <div class="form-section">
                <h2><?php echo $editSupplier ? 'Edit Supplier' : 'Add New Supplier'; ?></h2>
                <form method="POST" action="suppliers.php">
                    <input type="hidden" name="action" value="<?php echo $editSupplier ? 'update' : 'add'; ?>">
                    <?php if ($editSupplier): ?>
                        <input type="hidden" name="id" value="<?php echo $editSupplier['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="name">Company Name:</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo $editSupplier ? htmlspecialchars($editSupplier['name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_person">Contact Person:</label>
                        <input type="text" id="contact_person" name="contact_person" 
                               value="<?php echo $editSupplier ? htmlspecialchars($editSupplier['contact_person']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo $editSupplier ? htmlspecialchars($editSupplier['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone:</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo $editSupplier ? htmlspecialchars($editSupplier['phone']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address:</label>
                        <textarea id="address" name="address" rows="3"><?php echo $editSupplier ? htmlspecialchars($editSupplier['address']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-buttons">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editSupplier ? 'Update Supplier' : 'Add Supplier'; ?>
                        </button>
                        <?php if ($editSupplier): ?>
                            <a href="suppliers.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="table-section">
                <h2>Supplier List</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Company Name</th>
                            <th>Contact Person</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($suppliers as $supplier): ?>
                            <tr>
                                <td><?php echo $supplier['id']; ?></td>
                                <td><?php echo htmlspecialchars($supplier['name']); ?></td>
                                <td><?php echo htmlspecialchars($supplier['contact_person']); ?></td>
                                <td><?php echo htmlspecialchars($supplier['email']); ?></td>
                                <td><?php echo htmlspecialchars($supplier['phone']); ?></td>
                                <td><?php echo htmlspecialchars($supplier['address']); ?></td>
                                <td class="actions">
                                    <a href="?edit=<?php echo $supplier['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="?delete=<?php echo $supplier['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this supplier?')" 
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
</body>
</html>