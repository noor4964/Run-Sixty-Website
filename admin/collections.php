<?php
// Initialize session
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Redirect to login page
    header("Location: index.php");
    exit;
}

// Include database connection
require_once '../includes/db_connection.php';

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['collection'])) {
    $collection = $_GET['collection'];
    
    // Check if collection has products
    $check_query = "SELECT COUNT(*) as count FROM products WHERE collection = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("s", $collection);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row['count'] > 0) {
        $error_message = "Cannot delete collection '{$collection}' because it contains products. Remove or reassign products first.";
    } else {
        // Delete collection from collections table
        $delete_query = "DELETE FROM collections WHERE name = ?";
        $stmt = $conn->prepare($delete_query);
        $stmt->bind_param("s", $collection);
        
        if ($stmt->execute()) {
            $success_message = "Collection deleted successfully!";
        } else {
            $error_message = "Error deleting collection: " . $conn->error;
        }
    }
}

// Handle add/edit collection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $old_name = isset($_POST['old_name']) ? $_POST['old_name'] : null;
    
    // Check if this is an edit operation
    if ($old_name) {
        // Update collection name in collections table
        $update_collection_query = "UPDATE collections SET name = ?, description = ? WHERE name = ?";
        $stmt = $conn->prepare($update_collection_query);
        $stmt->bind_param("sss", $name, $description, $old_name);
        
        if ($stmt->execute()) {
            // Update collection name in products table
            $update_products_query = "UPDATE products SET collection = ? WHERE collection = ?";
            $stmt = $conn->prepare($update_products_query);
            $stmt->bind_param("ss", $name, $old_name);
            $stmt->execute();
            
            $success_message = "Collection updated successfully!";
        } else {
            $error_message = "Error updating collection: " . $conn->error;
        }
    } else {
        // Check if collection already exists
        $check_query = "SELECT COUNT(*) as count FROM collections WHERE name = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['count'] > 0) {
            $error_message = "Collection '{$name}' already exists.";
        } else {
            // Insert new collection
            $insert_query = "INSERT INTO collections (name, description) VALUES (?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("ss", $name, $description);
            
            if ($stmt->execute()) {
                $success_message = "Collection added successfully!";
            } else {
                $error_message = "Error adding collection: " . $conn->error;
            }
        }
    }
}

// Get all collections with product counts
$collections_query = "SELECT c.name, c.description, COUNT(p.id) as product_count 
                    FROM collections c 
                    LEFT JOIN products p ON c.name = p.collection 
                    GROUP BY c.name 
                    ORDER BY c.name ASC";
                    
$collections_result = $conn->query($collections_query);

// If collections table doesn't exist, create it
if (!$collections_result) {
    $create_table_query = "CREATE TABLE IF NOT EXISTS collections (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL UNIQUE,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($create_table_query) === TRUE) {
        // Check for existing collections in products table
        $distinct_collections_query = "SELECT DISTINCT collection FROM products WHERE collection IS NOT NULL AND collection != ''";
        $distinct_result = $conn->query($distinct_collections_query);
        
        if ($distinct_result->num_rows > 0) {
            while($row = $distinct_result->fetch_assoc()) {
                $collection_name = $row['collection'];
                
                // Insert existing collections into the new table
                $insert_query = "INSERT IGNORE INTO collections (name) VALUES (?)";
                $stmt = $conn->prepare($insert_query);
                $stmt->bind_param("s", $collection_name);
                $stmt->execute();
            }
        }
        
        // Re-run the collections query
        $collections_result = $conn->query($collections_query);
    } else {
        $error_message = "Error creating collections table: " . $conn->error;
    }
}

// Get all distinct collections from products table as fallback
if (!$collections_result || $collections_result->num_rows === 0) {
    $fallback_query = "SELECT collection as name, '' as description, COUNT(*) as product_count 
                      FROM products 
                      WHERE collection IS NOT NULL AND collection != '' 
                      GROUP BY collection 
                      ORDER BY collection ASC";
    $collections_result = $conn->query($fallback_query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collections Management - Run Sixty3 Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/advanced-effects.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --admin-sidebar-width: 250px;
            --admin-header-height: 70px;
            --admin-primary: #2c3e50;
            --admin-secondary: #34495e;
            --admin-accent: #3498db;
            --admin-success: #2ecc71;
            --admin-warning: #f39c12;
            --admin-danger: #e74c3c;
        }
        
        body {
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        
        /* Admin Layout */
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .admin-sidebar {
            width: var(--admin-sidebar-width);
            background: var(--admin-primary);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header img {
            max-width: 120px;
            margin-bottom: 10px;
        }
        
        .sidebar-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }
        
        .sidebar-menu {
            padding: 0;
            margin: 0;
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sidebar-menu a:hover, 
        .sidebar-menu a.active {
            background-color: var(--admin-secondary);
            border-left: 4px solid var(--admin-accent);
        }
        
        .sidebar-menu i {
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: var(--admin-sidebar-width);
            padding: 20px;
            padding-top: calc(var(--admin-header-height) + 20px);
        }
        
        /* Admin Header */
        .admin-header {
            background: white;
            height: var(--admin-header-height);
            position: fixed;
            top: 0;
            left: var(--admin-sidebar-width);
            right: 0;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 999;
        }
        
        .header-title h1 {
            margin: 0;
            font-size: 24px;
            color: var(--admin-primary);
        }
        
        .header-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-user .user-info {
            text-align: right;
        }
        
        .header-user .user-name {
            font-weight: 600;
            font-size: 16px;
        }
        
        .header-user .user-role {
            font-size: 12px;
            color: #777;
        }
        
        .header-user .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--admin-accent);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        .logout-btn {
            background: var(--admin-danger);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        /* Table Styles */
        .content-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .section-header h2 {
            margin: 0;
            font-size: 22px;
            color: var(--admin-primary);
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            border: none;
        }
        
        .btn-primary {
            background: var(--admin-accent);
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .alert-success {
            background: rgba(46, 204, 113, 0.2);
            color: var(--admin-success);
            border: 1px solid var(--admin-success);
        }
        
        .alert-danger {
            background: rgba(231, 76, 60, 0.2);
            color: var(--admin-danger);
            border: 1px solid var(--admin-danger);
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th {
            background: #f8f9fa;
            padding: 12px 15px;
            text-align: left;
            border-bottom: 2px solid #dee2e6;
            color: var(--admin-primary);
            font-weight: 600;
        }
        
        .table td {
            padding: 12px 15px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }
        
        .table tr:hover {
            background: #f8f9fa;
        }
        
        .table .btn-group {
            display: flex;
            gap: 5px;
        }
        
        .btn-sm {
            padding: 6px 10px;
            font-size: 12px;
        }
        
        .btn-edit {
            background: var(--admin-warning);
            color: white;
        }
        
        .btn-delete {
            background: var(--admin-danger);
            color: white;
        }
        
        .btn-view {
            background: var(--admin-accent);
            color: white;
        }
        
        /* Form styles */
        .collection-form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
            display: none;
        }
        
        .form-title {
            margin-top: 0;
            margin-bottom: 15px;
            color: var(--admin-primary);
            font-size: 18px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: var(--admin-primary);
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--admin-accent);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 15px;
        }
        
        .product-count {
            font-weight: 600;
            text-align: center;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-primary {
            background: rgba(52, 152, 219, 0.2);
            color: var(--admin-accent);
        }
        
        .badge-success {
            background: rgba(46, 204, 113, 0.2);
            color: var(--admin-success);
        }
        
        .badge-danger {
            background: rgba(231, 76, 60, 0.2);
            color: var(--admin-danger);
        }
        
        .collection-description {
            max-width: 300px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <img src="../images/logo.png" alt="Run Sixty3 Logo">
                <h3>Admin Panel</h3>
            </div>
            
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
                <li><a href="collections.php" class="active"><i class="fas fa-tags"></i> Collections</a></li>
                <li><a href="homepage_collections.php"><i class="fas fa-home"></i> Homepage Collections</a></li>
                <li><a href="store-locations.php"><i class="fas fa-store"></i> Store Locations</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="admin-main">
            <!-- Header -->
            <div class="admin-header">
                <div class="header-title">
                    <h1>Collections Management</h1>
                </div>
                
                <div class="header-user">
                    <div class="user-info">
                        <div class="user-name"><?php echo $_SESSION['admin_username']; ?></div>
                        <div class="user-role">Administrator</div>
                    </div>
                    
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
            
            <!-- Collections Content -->
            <div class="content-section">
                <?php if(isset($success_message)): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                
                <?php if(isset($error_message)): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <div class="section-header">
                    <h2><i class="fas fa-tags"></i> All Collections</h2>
                    <button class="btn btn-primary" id="addCollectionBtn">
                        <i class="fas fa-plus"></i> Add New Collection
                    </button>
                </div>
                
                <!-- Add/Edit Collection Form -->
                <div class="collection-form" id="collectionForm">
                    <h3 class="form-title" id="formTitle">Add New Collection</h3>
                    
                    <form action="collections.php" method="POST">
                        <input type="hidden" id="old_name" name="old_name">
                        
                        <div class="form-group">
                            <label for="name">Collection Name *</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" class="form-control"></textarea>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save"></i> <span id="submitBtnText">Save Collection</span>
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Collection Name</th>
                                <th>Description</th>
                                <th>Products</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($collections_result && $collections_result->num_rows > 0): ?>
                                <?php while($collection = $collections_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($collection['name']); ?></td>
                                    <td class="collection-description">
                                        <?php echo htmlspecialchars($collection['description'] ?? 'No description available'); ?>
                                    </td>
                                    <td class="product-count">
                                        <?php if($collection['product_count'] > 0): ?>
                                            <span class="badge badge-primary"><?php echo $collection['product_count']; ?> products</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">No products</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-edit edit-collection-btn" 
                                                    data-name="<?php echo htmlspecialchars($collection['name']); ?>"
                                                    data-description="<?php echo htmlspecialchars($collection['description'] ?? ''); ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            <a href="collections.php?action=delete&collection=<?php echo urlencode($collection['name']); ?>" 
                                               class="btn btn-sm btn-delete" 
                                               onclick="return confirm('Are you sure you want to delete this collection? This action cannot be undone.')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            
                                            <a href="products.php?filter=<?php echo urlencode($collection['name']); ?>" class="btn btn-sm btn-view">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center;">No collections found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Collection form handling
        document.addEventListener('DOMContentLoaded', function() {
            const collectionForm = document.getElementById('collectionForm');
            const addCollectionBtn = document.getElementById('addCollectionBtn');
            const cancelBtn = document.getElementById('cancelBtn');
            const formTitle = document.getElementById('formTitle');
            const submitBtnText = document.getElementById('submitBtnText');
            const oldNameInput = document.getElementById('old_name');
            const nameInput = document.getElementById('name');
            const descriptionInput = document.getElementById('description');
            
            // Show form for adding new collection
            addCollectionBtn.addEventListener('click', function() {
                formTitle.textContent = 'Add New Collection';
                submitBtnText.textContent = 'Save Collection';
                oldNameInput.value = '';
                nameInput.value = '';
                descriptionInput.value = '';
                collectionForm.style.display = 'block';
                nameInput.focus();
            });
            
            // Edit collection button click
            const editButtons = document.querySelectorAll('.edit-collection-btn');
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const name = this.getAttribute('data-name');
                    const description = this.getAttribute('data-description');
                    
                    formTitle.textContent = 'Edit Collection';
                    submitBtnText.textContent = 'Update Collection';
                    oldNameInput.value = name;
                    nameInput.value = name;
                    descriptionInput.value = description;
                    collectionForm.style.display = 'block';
                    nameInput.focus();
                });
            });
            
            // Cancel button
            cancelBtn.addEventListener('click', function() {
                collectionForm.style.display = 'none';
            });
        });
    </script>
</body>
</html>
