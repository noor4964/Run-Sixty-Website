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

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: products.php?error=No product ID provided");
    exit;
}

$product_id = $_GET['id'];

// Get collections for dropdown
$collections_query = "SELECT DISTINCT collection FROM products ORDER BY collection ASC";
$collections_result = $conn->query($collections_query);
$collections = [];

if ($collections_result->num_rows > 0) {
    while($row = $collections_result->fetch_assoc()) {
        $collections[] = $row['collection'];
    }
}

// Get product data
$product_query = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($product_query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: products.php?error=Product not found");
    exit;
}

$product = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'];
    $sku = $_POST['sku'];
    $description = $_POST['description'];
    $regular_price = $_POST['regular_price'];
    $sale_price = $_POST['sale_price'] ?: null;
    $collection = $_POST['collection'];
    $stock_quantity = $_POST['stock_quantity'];
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    // Image handling
    $image_path = $product['image']; // Default to current image
    $upload_error = false;
    
    // Check if a new image was uploaded
    if (isset($_FILES["product_image"]) && $_FILES["product_image"]["error"] != 4) { // 4 means no file was uploaded
        $target_dir = "../images/products/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        $file_name = basename($_FILES["product_image"]["name"]);
        $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Generate unique file name
        $new_file_name = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_file_name;
        
        // Check if image file is a actual image
        if ($_FILES["product_image"]["tmp_name"]) {
            $check = getimagesize($_FILES["product_image"]["tmp_name"]);
            if($check !== false) {
                // Check file size (limit to 5MB)
                if ($_FILES["product_image"]["size"] <= 5000000) {
                    // Allow certain file formats
                    if(in_array($file_extension, ["jpg", "jpeg", "png", "gif"])) {
                        // Upload file
                        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                            // Delete old image if it exists
                            $old_image_path = "../" . $product['image'];
                            if (file_exists($old_image_path) && $product['image']) {
                                unlink($old_image_path);
                            }
                            
                            $image_path = "images/products/" . $new_file_name;
                        } else {
                            $upload_error = true;
                            $error_message = "Sorry, there was an error uploading your file.";
                        }
                    } else {
                        $upload_error = true;
                        $error_message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                    }
                } else {
                    $upload_error = true;
                    $error_message = "Sorry, your file is too large. Maximum size is 5MB.";
                }
            } else {
                $upload_error = true;
                $error_message = "File is not an image.";
            }
        }
    }
    
    // If no upload error, proceed with database update
    if (!$upload_error) {
        $update_query = "UPDATE products SET 
                        name = ?, 
                        sku = ?, 
                        description = ?, 
                        regular_price = ?, 
                        sale_price = ?, 
                        image = ?, 
                        collection = ?, 
                        stock_quantity = ?, 
                        is_new = ?, 
                        is_featured = ?, 
                        updated_at = NOW() 
                        WHERE id = ?";
        
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("sssddssiiis", $name, $sku, $description, $regular_price, $sale_price, $image_path, $collection, $stock_quantity, $is_new, $is_featured, $product_id);
        
        if ($stmt->execute()) {
            // Redirect to products page with success message
            header("Location: products.php?success=Product updated successfully!");
            exit;
        } else {
            $error_message = "Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Run Sixty3 Admin</title>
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
        
        /* Form Styles */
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
        
        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .alert-danger {
            background: rgba(231, 76, 60, 0.2);
            color: var(--admin-danger);
            border: 1px solid var(--admin-danger);
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px 20px;
        }
        
        .form-group {
            flex: 1;
            min-width: 250px;
            padding: 0 10px;
            margin-bottom: 20px;
        }
        
        .form-group.full-width {
            flex: 0 0 100%;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--admin-primary);
        }
        
        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--admin-accent);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .form-check-input {
            margin-right: 10px;
        }
        
        .form-check-label {
            font-weight: 500;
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
        
        .btn-secondary {
            background: #95a5a6;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        
        .image-preview {
            width: 100%;
            min-height: 200px;
            border: 2px dashed #dee2e6;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
            overflow: hidden;
            position: relative;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 200px;
            object-fit: contain;
        }
        
        .current-image-label {
            margin-top: 10px;
            font-size: 14px;
            color: #777;
            display: block;
        }
        
        .meta-info {
            background: #f8f9fa;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .meta-info p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }
        
        .meta-info strong {
            color: var(--admin-primary);
            font-weight: 600;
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
                <li><a href="store-locations.php"><i class="fas fa-store"></i> Store Locations</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="admin-main">
            <!-- Header -->
            <div class="admin-header">
                <div class="header-title">
                    <h1>Edit Product</h1>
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
            
            <!-- Edit Product Form -->
            <div class="content-section">
                <?php if(isset($error_message)): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <div class="section-header">
                    <h2><i class="fas fa-edit"></i> Edit Product: <?php echo $product['name']; ?></h2>
                    <a href="products.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Products
                    </a>
                </div>
                
                <div class="meta-info">
                    <p><strong>Product ID:</strong> <?php echo $product['id']; ?></p>
                    <p><strong>Created:</strong> <?php echo date('F j, Y, g:i a', strtotime($product['created_at'])); ?></p>
                    <?php if($product['updated_at']): ?>
                        <p><strong>Last Updated:</strong> <?php echo date('F j, Y, g:i a', strtotime($product['updated_at'])); ?></p>
                    <?php endif; ?>
                </div>
                
                <form action="edit-product.php?id=<?php echo $product_id; ?>" method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Product Name *</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="sku">SKU *</label>
                            <input type="text" id="sku" name="sku" class="form-control" value="<?php echo htmlspecialchars($product['sku']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group full-width">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" class="form-control" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="regular_price">Regular Price (৳) *</label>
                            <input type="number" id="regular_price" name="regular_price" class="form-control" min="0" step="0.01" value="<?php echo $product['regular_price']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="sale_price">Sale Price (৳)</label>
                            <input type="number" id="sale_price" name="sale_price" class="form-control" min="0" step="0.01" value="<?php echo $product['sale_price']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="collection">Collection *</label>
                            <select id="collection" name="collection" class="form-control" required>
                                <option value="">Select Collection</option>
                                <?php foreach($collections as $collection): ?>
                                    <option value="<?php echo $collection; ?>" <?php echo ($product['collection'] === $collection) ? 'selected' : ''; ?>><?php echo $collection; ?></option>
                                <?php endforeach; ?>
                                <option value="New Arrival" <?php echo ($product['collection'] === 'New Arrival') ? 'selected' : ''; ?>>New Arrival</option>
                                <option value="Best Selling" <?php echo ($product['collection'] === 'Best Selling') ? 'selected' : ''; ?>>Best Selling</option>
                                <option value="Premium Suede" <?php echo ($product['collection'] === 'Premium Suede') ? 'selected' : ''; ?>>Premium Suede</option>
                                <option value="Limited Edition" <?php echo ($product['collection'] === 'Limited Edition') ? 'selected' : ''; ?>>Limited Edition</option>
                                <option value="Daily Deals" <?php echo ($product['collection'] === 'Daily Deals') ? 'selected' : ''; ?>>Daily Deals</option>
                                <option value="other">Other (New Collection)</option>
                            </select>
                        </div>
                        
                        <div class="form-group" id="newCollectionGroup" style="display: none;">
                            <label for="new_collection">New Collection Name *</label>
                            <input type="text" id="new_collection" name="new_collection" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="stock_quantity">Stock Quantity *</label>
                            <input type="number" id="stock_quantity" name="stock_quantity" class="form-control" min="0" value="<?php echo $product['stock_quantity']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="product_image">Product Image</label>
                            <input type="file" id="product_image" name="product_image" class="form-control" accept="image/*">
                            <span class="current-image-label">Current image: <?php echo $product['image']; ?></span>
                            <div class="image-preview" id="imagePreview">
                                <?php if($product['image']): ?>
                                    <img src="../<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                                <?php else: ?>
                                    <div class="image-preview-placeholder">
                                        <i class="fas fa-image"></i>
                                        <p>No image available</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" id="is_new" name="is_new" class="form-check-input" <?php echo $product['is_new'] ? 'checked' : ''; ?>>
                                <label for="is_new" class="form-check-label">Mark as New Product</label>
                            </div>
                            
                            <div class="form-check">
                                <input type="checkbox" id="is_featured" name="is_featured" class="form-check-input" <?php echo $product['is_featured'] ? 'checked' : ''; ?>>
                                <label for="is_featured" class="form-check-label">Feature on Homepage</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="products.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Image preview
        document.getElementById('product_image').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            const file = e.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                }
                
                reader.readAsDataURL(file);
            } else {
                // If no new file selected, keep the current image
                <?php if($product['image']): ?>
                preview.innerHTML = `<img src="../<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">`;
                <?php else: ?>
                preview.innerHTML = `
                    <div class="image-preview-placeholder">
                        <i class="fas fa-image"></i>
                        <p>No image available</p>
                    </div>
                `;
                <?php endif; ?>
            }
        });
        
        // Show/hide new collection field
        document.getElementById('collection').addEventListener('change', function() {
            const newCollectionGroup = document.getElementById('newCollectionGroup');
            const newCollectionInput = document.getElementById('new_collection');
            
            if (this.value === 'other') {
                newCollectionGroup.style.display = 'block';
                newCollectionInput.setAttribute('required', 'required');
            } else {
                newCollectionGroup.style.display = 'none';
                newCollectionInput.removeAttribute('required');
            }
        });
        
        // Sale price validation
        document.getElementById('sale_price').addEventListener('input', function() {
            const regularPrice = parseFloat(document.getElementById('regular_price').value) || 0;
            const salePrice = parseFloat(this.value) || 0;
            
            if (salePrice > regularPrice && salePrice > 0) {
                this.setCustomValidity('Sale price cannot be greater than regular price');
            } else {
                this.setCustomValidity('');
            }
        });
        
        document.getElementById('regular_price').addEventListener('input', function() {
            const salePrice = document.getElementById('sale_price');
            salePrice.dispatchEvent(new Event('input'));
        });
    </script>
</body>
</html>
