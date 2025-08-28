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
include '../includes/db_connection.php';

// Initialize variables
$id = '';
$name = '';
$slug = '';
$description = '';
$image = '';
$link_url = '';
$display_order = 0;
$is_active = 1;
$section = 'collection_links';
$error = '';
$success = '';

// Get the page title
$page_title = isset($_GET['id']) ? 'Edit Homepage Collection' : 'Add New Homepage Collection';

// Check if we're editing an existing collection
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM homepage_collections WHERE id = $id";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $collection = $result->fetch_assoc();
        $name = $collection['name'];
        $slug = $collection['slug'];
        $description = $collection['description'];
        $image = $collection['image'];
        $link_url = $collection['link_url'];
        $display_order = $collection['display_order'];
        $is_active = $collection['is_active'];
        $section = $collection['section'];
    } else {
        header('Location: homepage_collections.php');
        exit;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = trim($_POST['name']);
    $slug = trim($_POST['slug']);
    $description = trim($_POST['description']);
    $link_url = trim($_POST['link_url']);
    $display_order = intval($_POST['display_order']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $section = $_POST['section'];
    
    // Validate input
    if (empty($name)) {
        $error = 'Name is required';
    } elseif (empty($link_url)) {
        $error = 'Link URL is required';
    } else {
        // Generate slug if empty
        if (empty($slug)) {
            $slug = strtolower(str_replace(' ', '-', $name));
        }
        
        // Handle image upload
        $image_path = $image; // Keep existing image by default
        
        if (!empty($_FILES['image']['name'])) {
            $upload_dir = '../images/collections/';
            
            // Create directory if it doesn't exist
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $file_name = 'collection-' . time() . '-' . uniqid() . '.' . $file_ext;
            $target_file = $upload_dir . $file_name;
            
            $allowed_types = array('jpg', 'jpeg', 'png', 'gif', 'webp');
            
            if (!in_array($file_ext, $allowed_types)) {
                $error = 'Only JPG, JPEG, PNG, GIF, and WEBP files are allowed';
            } elseif ($_FILES['image']['size'] > 5000000) { // 5MB limit
                $error = 'File size must be less than 5MB';
            } elseif (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_path = 'images/collections/' . $file_name;
            } else {
                $error = 'Failed to upload image';
            }
        }
        
        if (empty($error)) {
            if (empty($id)) {
                // Insert new collection
                $query = "INSERT INTO homepage_collections (name, slug, description, image, link_url, display_order, is_active, section) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("sssssiis", $name, $slug, $description, $image_path, $link_url, $display_order, $is_active, $section);
                
                if ($stmt->execute()) {
                    header('Location: homepage_collections.php?success=Collection added successfully');
                    exit;
                } else {
                    $error = 'Error adding collection: ' . $conn->error;
                }
            } else {
                // Update existing collection
                $query = "UPDATE homepage_collections 
                          SET name = ?, slug = ?, description = ?, image = ?, link_url = ?, 
                              display_order = ?, is_active = ?, section = ? 
                          WHERE id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("sssssisii", $name, $slug, $description, $image_path, $link_url, $display_order, $is_active, $section, $id);
                
                if ($stmt->execute()) {
                    $success = 'Collection updated successfully';
                } else {
                    $error = 'Error updating collection: ' . $conn->error;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Run Sixty3 Admin</title>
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
            --admin-info: #1abc9c;
        }
        
        body {
            font-family: 'Rajdhani', sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
            color: #333;
        }
        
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
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header img {
            max-width: 70px;
            margin-bottom: 10px;
        }
        
        .sidebar-header h3 {
            margin: 0;
            font-size: 20px;
            color: white;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 15px;
        }
        
        .sidebar-menu a:hover, 
        .sidebar-menu a.active {
            background: var(--admin-secondary);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: var(--admin-sidebar-width);
            padding: 20px;
            min-height: 100vh;
        }
        
        /* Header */
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            right: 0;
            left: var(--admin-sidebar-width);
            height: var(--admin-header-height);
            z-index: 99;
        }
        
        .header-title h1 {
            margin: 0;
            font-size: 24px;
            color: var(--admin-primary);
        }
        
        .header-user {
            display: flex;
            align-items: center;
        }
        
        .user-info {
            text-align: right;
            margin-right: 15px;
        }
        
        .user-name {
            font-weight: bold;
            color: var(--admin-primary);
        }
        
        .user-role {
            font-size: 12px;
            color: #777;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--admin-accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-right: 15px;
        }
        
        .logout-btn {
            background: var(--admin-danger);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        /* Content area padding for fixed header */
        .container-fluid {
            padding-top: calc(var(--admin-header-height) + 20px);
        }
        
        /* Card styling */
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }
        
        .card-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-body {
            padding: 20px;
        }
        
        /* Form styling */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-control {
            display: block;
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 15px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--admin-accent);
            outline: none;
        }
        
        .form-control-file {
            display: block;
            width: 100%;
            padding: 10px 0;
        }
        
        .text-muted {
            color: #777;
            font-size: 13px;
            margin-top: 5px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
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
            background: #7f8c8d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #6c7a7d;
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-danger {
            background: #fadbd8;
            color: #943126;
        }
        
        .alert-success {
            background: #d4efdf;
            color: #1e8449;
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
                <li><a href="collections.php"><i class="fas fa-tags"></i> Collections</a></li>
                <li><a href="homepage_collections.php" class="active"><i class="fas fa-home"></i> Homepage Collections</a></li>
                <li><a href="store-locations.php"><i class="fas fa-store"></i> Store Locations</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="admin-main">
            <!-- Header -->
            <div class="admin-header">
                <div class="header-title">
                    <h1><?php echo $page_title; ?></h1>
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

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?php echo empty($id) ? 'Add New' : 'Edit'; ?> Homepage Collection</h1>
    
    <?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <?php if (!empty($success)): ?>
    <div class="alert alert-success">
        <?php echo $success; ?>
    </div>
    <?php endif; ?>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Collection Details</h6>
        </div>
        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="slug">Slug (for URL)</label>
                    <input type="text" class="form-control" id="slug" name="slug" value="<?php echo htmlspecialchars($slug); ?>" placeholder="e.g. premium-collection">
                    <small class="text-muted">Leave blank to auto-generate from name</small>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($description); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="section">Section</label>
                    <select class="form-control" id="section" name="section">
                        <option value="collection_links" <?php echo $section === 'collection_links' ? 'selected' : ''; ?>>Main Collection Links</option>
                        <option value="featured_links" <?php echo $section === 'featured_links' ? 'selected' : ''; ?>>Featured Collection Links</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="image">Image</label>
                    <?php if (!empty($image)): ?>
                    <div class="mb-2">
                        <img src="<?php echo '../' . $image; ?>" alt="Current Image" style="max-width: 200px; max-height: 150px;">
                        <p class="text-muted">Current Image</p>
                    </div>
                    <?php endif; ?>
                    <input type="file" class="form-control-file" id="image" name="image" accept="image/*">
                    <small class="text-muted">Recommended size: 400px x 300px. Max size: 5MB.</small>
                    <div class="mt-2">
                        <img id="image-preview" src="#" alt="Image Preview" style="max-width: 200px; max-height: 150px; display: none;">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="link_url">Link URL</label>
                    <input type="text" class="form-control" id="link_url" name="link_url" value="<?php echo htmlspecialchars($link_url); ?>" required>
                    <small class="text-muted">e.g. collections.php?type=premium</small>
                </div>
                
                <div class="form-group">
                    <label for="display_order">Display Order</label>
                    <input type="number" class="form-control" id="display_order" name="display_order" value="<?php echo $display_order; ?>" min="0">
                    <small class="text-muted">Lower numbers appear first</small>
                </div>
                
                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" <?php echo $is_active ? 'checked' : ''; ?>>
                        <label class="custom-control-label" for="is_active">Active</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="homepage_collections.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
    </div>
    <!-- End of Admin Container -->

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Admin JavaScript -->
    <script>
        // Slug generator
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('name');
            const slugInput = document.getElementById('slug');
            
            nameInput.addEventListener('keyup', function() {
                if (slugInput.value === '') {
                    slugInput.value = nameInput.value
                        .toLowerCase()
                        .replace(/[^\w\s-]/g, '')
                        .replace(/\s+/g, '-')
                        .replace(/-+/g, '-');
                }
            });
            
            // File input preview
            const imageInput = document.getElementById('image');
            const imagePreview = document.getElementById('image-preview');
            
            if (imageInput && imagePreview) {
                imageInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            imagePreview.src = e.target.result;
                            imagePreview.style.display = 'block';
                        }
                        reader.readAsDataURL(this.files[0]);
                    }
                });
            }
        });
    </script>
</body>
</html>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Admin JavaScript -->
    <script>
        // Slug generator
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('name');
            const slugInput = document.getElementById('slug');
            
            nameInput.addEventListener('keyup', function() {
                if (slugInput.value === '') {
                    slugInput.value = nameInput.value
                        .toLowerCase()
                        .replace(/[^\w\s-]/g, '')
                        .replace(/\s+/g, '-')
                        .replace(/-+/g, '-');
                }
            });
            
            // File input preview
            const imageInput = document.getElementById('image');
            const imagePreview = document.getElementById('image-preview');
            
            imageInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        imagePreview.style.display = 'block';
                    }
                    reader.readAsDataURL(this.files[0]);
                }
            });
        });
    </script>
</body>
</html>
