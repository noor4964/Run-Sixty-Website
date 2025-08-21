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
    
    $delete_query = "DELETE FROM store_locations WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $success_message = "Store location deleted successfully!";
    } else {
        $error_message = "Error deleting store location: " . $conn->error;
    }
}

// Handle add/edit store location
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $hours = $_POST['hours'];
    $map_link = $_POST['map_link'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Check if this is an edit operation
    if (isset($_POST['store_id']) && !empty($_POST['store_id'])) {
        $store_id = $_POST['store_id'];
        
        $update_query = "UPDATE store_locations SET 
                        name = ?, 
                        address = ?, 
                        city = ?, 
                        phone = ?, 
                        email = ?, 
                        hours = ?, 
                        map_link = ?, 
                        is_active = ? 
                        WHERE id = ?";
        
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("sssssssii", $name, $address, $city, $phone, $email, $hours, $map_link, $is_active, $store_id);
        
        if ($stmt->execute()) {
            $success_message = "Store location updated successfully!";
        } else {
            $error_message = "Error updating store location: " . $conn->error;
        }
    } else {
        // Insert new store location
        $insert_query = "INSERT INTO store_locations (name, address, city, phone, email, hours, map_link, is_active) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("sssssssi", $name, $address, $city, $phone, $email, $hours, $map_link, $is_active);
        
        if ($stmt->execute()) {
            $success_message = "Store location added successfully!";
        } else {
            $error_message = "Error adding store location: " . $conn->error;
        }
    }
}

// If store_locations table doesn't exist, create it
$check_table_query = "SHOW TABLES LIKE 'store_locations'";
$table_exists = $conn->query($check_table_query);

if ($table_exists->num_rows == 0) {
    $create_table_query = "CREATE TABLE IF NOT EXISTS store_locations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        address TEXT NOT NULL,
        city VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        email VARCHAR(100),
        hours TEXT,
        map_link TEXT,
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (!$conn->query($create_table_query)) {
        $error_message = "Error creating store_locations table: " . $conn->error;
    }
}

// Get all store locations
$locations_query = "SELECT * FROM store_locations ORDER BY name ASC";
$locations_result = $conn->query($locations_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Locations - Run Sixty3 Admin</title>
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
        
        .btn-secondary {
            background: #95a5a6;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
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
        
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: rgba(46, 204, 113, 0.2);
            color: var(--admin-success);
        }
        
        .badge-danger {
            background: rgba(231, 76, 60, 0.2);
            color: var(--admin-danger);
        }
        
        /* Form Styles */
        .store-form {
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
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        
        .form-group {
            flex: 1;
            min-width: 250px;
            padding: 0 10px;
            margin-bottom: 15px;
        }
        
        .form-group.full-width {
            flex: 0 0 100%;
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
        
        .form-check {
            display: flex;
            align-items: center;
            margin-top: 10px;
        }
        
        .form-check-input {
            margin-right: 10px;
        }
        
        .form-check-label {
            font-weight: 500;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
        }
        
        .store-details {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .store-name {
            font-weight: 600;
            color: var(--admin-primary);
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
                <li><a href="store-locations.php" class="active"><i class="fas fa-store"></i> Store Locations</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="admin-main">
            <!-- Header -->
            <div class="admin-header">
                <div class="header-title">
                    <h1>Store Locations</h1>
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
            
            <!-- Store Locations Content -->
            <div class="content-section">
                <?php if(isset($success_message)): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                
                <?php if(isset($error_message)): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <div class="section-header">
                    <h2><i class="fas fa-store"></i> All Store Locations</h2>
                    <button class="btn btn-primary" id="addStoreBtn">
                        <i class="fas fa-plus"></i> Add New Store
                    </button>
                </div>
                
                <!-- Add/Edit Store Form -->
                <div class="store-form" id="storeForm">
                    <h3 class="form-title" id="formTitle">Add New Store Location</h3>
                    
                    <form action="store-locations.php" method="POST">
                        <input type="hidden" id="store_id" name="store_id">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Store Name *</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="city">City *</label>
                                <input type="text" id="city" name="city" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="address">Address *</label>
                                <textarea id="address" name="address" class="form-control" required></textarea>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="text" id="phone" name="phone" class="form-control">
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="hours">Opening Hours</label>
                                <textarea id="hours" name="hours" class="form-control" placeholder="e.g. Monday - Friday: 10AM - 8PM, Saturday: 10AM - 6PM, Sunday: Closed"></textarea>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="map_link">Google Maps Link</label>
                                <input type="text" id="map_link" name="map_link" class="form-control" placeholder="https://goo.gl/maps/...">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" id="is_active" name="is_active" class="form-check-input" checked>
                                <label for="is_active" class="form-check-label">Active Store Location</label>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save"></i> <span id="submitBtnText">Save Store</span>
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Store Name</th>
                                <th>Address</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($locations_result && $locations_result->num_rows > 0): ?>
                                <?php while($location = $locations_result->fetch_assoc()): ?>
                                <tr>
                                    <td class="store-name"><?php echo htmlspecialchars($location['name']); ?></td>
                                    <td class="store-details">
                                        <?php echo htmlspecialchars($location['address']); ?><br>
                                        <strong>City:</strong> <?php echo htmlspecialchars($location['city']); ?>
                                    </td>
                                    <td class="store-details">
                                        <?php if(!empty($location['phone'])): ?>
                                            <strong>Phone:</strong> <?php echo htmlspecialchars($location['phone']); ?><br>
                                        <?php endif; ?>
                                        
                                        <?php if(!empty($location['email'])): ?>
                                            <strong>Email:</strong> <?php echo htmlspecialchars($location['email']); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($location['is_active']): ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-edit edit-store-btn" 
                                                    data-id="<?php echo $location['id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($location['name']); ?>"
                                                    data-address="<?php echo htmlspecialchars($location['address']); ?>"
                                                    data-city="<?php echo htmlspecialchars($location['city']); ?>"
                                                    data-phone="<?php echo htmlspecialchars($location['phone']); ?>"
                                                    data-email="<?php echo htmlspecialchars($location['email']); ?>"
                                                    data-hours="<?php echo htmlspecialchars($location['hours']); ?>"
                                                    data-map-link="<?php echo htmlspecialchars($location['map_link']); ?>"
                                                    data-is-active="<?php echo $location['is_active']; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            <a href="store-locations.php?action=delete&id=<?php echo $location['id']; ?>" 
                                               class="btn btn-sm btn-delete" 
                                               onclick="return confirm('Are you sure you want to delete this store location?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            
                                            <?php if(!empty($location['map_link'])): ?>
                                                <a href="<?php echo htmlspecialchars($location['map_link']); ?>" 
                                                   target="_blank" 
                                                   class="btn btn-sm btn-view">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">No store locations found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Store form handling
        document.addEventListener('DOMContentLoaded', function() {
            const storeForm = document.getElementById('storeForm');
            const addStoreBtn = document.getElementById('addStoreBtn');
            const cancelBtn = document.getElementById('cancelBtn');
            const formTitle = document.getElementById('formTitle');
            const submitBtnText = document.getElementById('submitBtnText');
            const storeIdInput = document.getElementById('store_id');
            const nameInput = document.getElementById('name');
            const addressInput = document.getElementById('address');
            const cityInput = document.getElementById('city');
            const phoneInput = document.getElementById('phone');
            const emailInput = document.getElementById('email');
            const hoursInput = document.getElementById('hours');
            const mapLinkInput = document.getElementById('map_link');
            const isActiveInput = document.getElementById('is_active');
            
            // Show form for adding new store
            addStoreBtn.addEventListener('click', function() {
                formTitle.textContent = 'Add New Store Location';
                submitBtnText.textContent = 'Save Store';
                storeIdInput.value = '';
                nameInput.value = '';
                addressInput.value = '';
                cityInput.value = '';
                phoneInput.value = '';
                emailInput.value = '';
                hoursInput.value = '';
                mapLinkInput.value = '';
                isActiveInput.checked = true;
                storeForm.style.display = 'block';
                nameInput.focus();
            });
            
            // Edit store button click
            const editButtons = document.querySelectorAll('.edit-store-btn');
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const name = this.getAttribute('data-name');
                    const address = this.getAttribute('data-address');
                    const city = this.getAttribute('data-city');
                    const phone = this.getAttribute('data-phone');
                    const email = this.getAttribute('data-email');
                    const hours = this.getAttribute('data-hours');
                    const mapLink = this.getAttribute('data-map-link');
                    const isActive = parseInt(this.getAttribute('data-is-active'));
                    
                    formTitle.textContent = 'Edit Store Location';
                    submitBtnText.textContent = 'Update Store';
                    storeIdInput.value = id;
                    nameInput.value = name;
                    addressInput.value = address;
                    cityInput.value = city;
                    phoneInput.value = phone;
                    emailInput.value = email;
                    hoursInput.value = hours;
                    mapLinkInput.value = mapLink;
                    isActiveInput.checked = isActive === 1;
                    storeForm.style.display = 'block';
                    nameInput.focus();
                });
            });
            
            // Cancel button
            cancelBtn.addEventListener('click', function() {
                storeForm.style.display = 'none';
            });
        });
    </script>
</body>
</html>
