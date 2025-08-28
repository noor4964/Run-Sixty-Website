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
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get product image for deletion
    $image_query = "SELECT image FROM products WHERE id = ?";
    $stmt = $conn->prepare($image_query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $image_path = "../" . $product['image'];
        
        // Delete the product image if it exists
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    // Delete the product from the database
    $delete_query = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $success_message = "Product deleted successfully!";
    } else {
        $error_message = "Error deleting product: " . $conn->error;
    }
}

// Get all products
$products_query = "SELECT * FROM products ORDER BY created_at DESC";
$products_result = $conn->query($products_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management - Run Sixty3 Admin</title>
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
        
        .table .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .table .product-name {
            font-weight: 600;
            color: var(--admin-primary);
        }
        
        .table .product-price {
            font-weight: 600;
        }
        
        .table .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: rgba(46, 204, 113, 0.2);
            color: var(--admin-success);
        }
        
        .badge-primary {
            background: rgba(52, 152, 219, 0.2);
            color: var(--admin-accent);
        }
        
        .badge-warning {
            background: rgba(243, 156, 18, 0.2);
            color: var(--admin-warning);
        }
        
        .badge-danger {
            background: rgba(231, 76, 60, 0.2);
            color: var(--admin-danger);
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
        
        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 5px;
        }
        
        .pagination a, .pagination span {
            padding: 8px 12px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            text-decoration: none;
            color: var(--admin-primary);
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .pagination a:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
        }
        
        .pagination .active {
            background: var(--admin-accent);
            color: white;
            border-color: var(--admin-accent);
        }
        
        /* Search and Filters */
        .filters {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }
        
        .search-box input {
            width: 100%;
            padding: 10px 15px;
            padding-left: 40px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: var(--admin-accent);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
        }
        
        .filter-select {
            min-width: 150px;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .filter-select:focus {
            outline: none;
            border-color: var(--admin-accent);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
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
                <li><a href="products.php" class="active"><i class="fas fa-box"></i> Products</a></li>
                <li><a href="collections.php"><i class="fas fa-tags"></i> Collections</a></li>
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
                    <h1>Products Management</h1>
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
            
            <!-- Products Content -->
            <div class="content-section">
                <?php if(isset($success_message)): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                
                <?php if(isset($error_message)): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <div class="section-header">
                    <h2><i class="fas fa-box"></i> All Products</h2>
                    <a href="add-product.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                </div>
                
                <div class="filters">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="productSearch" placeholder="Search products...">
                    </div>
                    
                    <select class="filter-select" id="collectionFilter">
                        <option value="">All Collections</option>
                        <option value="New Arrival">New Arrival</option>
                        <option value="Best Selling">Best Selling</option>
                        <option value="Premium Suede">Premium Suede</option>
                        <option value="Limited Edition">Limited Edition</option>
                        <option value="Daily Deals">Daily Deals</option>
                    </select>
                    
                    <select class="filter-select" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="1">New Products</option>
                        <option value="0">Regular Products</option>
                    </select>
                </div>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Regular Price</th>
                                <th>Sale Price</th>
                                <th>Collection</th>
                                <th>Status</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($products_result->num_rows > 0): ?>
                                <?php while($product = $products_result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <img src="../<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-img">
                                    </td>
                                    <td class="product-name"><?php echo $product['name']; ?></td>
                                    <td><?php echo $product['sku']; ?></td>
                                    <td class="product-price">৳ <?php echo $product['regular_price']; ?></td>
                                    <td class="product-price">৳ <?php echo $product['sale_price']; ?></td>
                                    <td><?php echo $product['collection']; ?></td>
                                    <td>
                                        <?php if($product['is_new']): ?>
                                            <span class="badge badge-success">New</span>
                                        <?php else: ?>
                                            <span class="badge badge-primary">Regular</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($product['stock_quantity'] > 20): ?>
                                            <span class="badge badge-success"><?php echo $product['stock_quantity']; ?> in stock</span>
                                        <?php elseif($product['stock_quantity'] > 0): ?>
                                            <span class="badge badge-warning"><?php echo $product['stock_quantity']; ?> left</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Out of stock</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="products.php?action=delete&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this product?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            <a href="../product.php?id=<?php echo $product['id']; ?>" target="_blank" class="btn btn-sm btn-view">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" style="text-align: center;">No products found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination (Optional) -->
                <!-- <div class="pagination">
                    <a href="#">&laquo;</a>
                    <a href="#" class="active">1</a>
                    <a href="#">2</a>
                    <a href="#">3</a>
                    <a href="#">&raquo;</a>
                </div> -->
            </div>
        </div>
    </div>
    
    <script>
        // Simple client-side filtering
        document.addEventListener('DOMContentLoaded', function() {
            const productSearch = document.getElementById('productSearch');
            const collectionFilter = document.getElementById('collectionFilter');
            const statusFilter = document.getElementById('statusFilter');
            const tableRows = document.querySelectorAll('.table tbody tr');
            
            function filterTable() {
                const searchValue = productSearch.value.toLowerCase();
                const collectionValue = collectionFilter.value;
                const statusValue = statusFilter.value;
                
                tableRows.forEach(row => {
                    const productName = row.querySelector('.product-name').textContent.toLowerCase();
                    const sku = row.querySelectorAll('td')[2].textContent.toLowerCase();
                    const collection = row.querySelectorAll('td')[5].textContent;
                    const isNew = row.querySelectorAll('td')[6].textContent.includes('New');
                    
                    const matchesSearch = productName.includes(searchValue) || sku.includes(searchValue);
                    const matchesCollection = collectionValue === '' || collection.includes(collectionValue);
                    const matchesStatus = statusValue === '' || 
                                         (statusValue === '1' && isNew) || 
                                         (statusValue === '0' && !isNew);
                    
                    if (matchesSearch && matchesCollection && matchesStatus) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
            
            productSearch.addEventListener('input', filterTable);
            collectionFilter.addEventListener('change', filterTable);
            statusFilter.addEventListener('change', filterTable);
        });
    </script>
</body>
</html>
