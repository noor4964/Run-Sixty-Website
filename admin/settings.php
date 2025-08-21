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

// Check if settings table exists
$check_table_query = "SHOW TABLES LIKE 'settings'";
$table_exists = $conn->query($check_table_query);

if ($table_exists->num_rows == 0) {
    // Create settings table
    $create_table_query = "CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) NOT NULL UNIQUE,
        setting_value TEXT,
        setting_group VARCHAR(50) DEFAULT 'general',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($create_table_query)) {
        // Insert default settings
        $default_settings = [
            ['site_name', 'Run Sixty3', 'general'],
            ['site_description', 'Premium Footwear and Accessories', 'general'],
            ['contact_email', 'info@runsixty3.com', 'contact'],
            ['contact_phone', '+880 1234567890', 'contact'],
            ['social_facebook', 'https://facebook.com/runsixty3', 'social'],
            ['social_instagram', 'https://instagram.com/runsixty3', 'social'],
            ['social_twitter', 'https://twitter.com/runsixty3', 'social'],
            ['footer_copyright', '© 2023 Run Sixty3. All rights reserved.', 'general']
        ];
        
        $insert_query = "INSERT IGNORE INTO settings (setting_key, setting_value, setting_group) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        
        foreach ($default_settings as $setting) {
            $stmt->bind_param("sss", $setting[0], $setting[1], $setting[2]);
            $stmt->execute();
        }
    } else {
        $error_message = "Error creating settings table: " . $conn->error;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process general settings
    if (isset($_POST['general_settings'])) {
        $site_name = $_POST['site_name'];
        $site_description = $_POST['site_description'];
        $footer_copyright = $_POST['footer_copyright'];
        
        $settings = [
            ['site_name', $site_name],
            ['site_description', $site_description],
            ['footer_copyright', $footer_copyright]
        ];
        
        $success = true;
        
        foreach ($settings as $setting) {
            $update_query = "UPDATE settings SET setting_value = ? WHERE setting_key = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("ss", $setting[1], $setting[0]);
            
            if (!$stmt->execute()) {
                $success = false;
                $error_message = "Error updating settings: " . $conn->error;
                break;
            }
        }
        
        if ($success) {
            $success_message = "General settings updated successfully!";
        }
    }
    
    // Process contact settings
    if (isset($_POST['contact_settings'])) {
        $contact_email = $_POST['contact_email'];
        $contact_phone = $_POST['contact_phone'];
        
        $settings = [
            ['contact_email', $contact_email],
            ['contact_phone', $contact_phone]
        ];
        
        $success = true;
        
        foreach ($settings as $setting) {
            $update_query = "UPDATE settings SET setting_value = ? WHERE setting_key = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("ss", $setting[1], $setting[0]);
            
            if (!$stmt->execute()) {
                $success = false;
                $error_message = "Error updating contact settings: " . $conn->error;
                break;
            }
        }
        
        if ($success) {
            $success_message = "Contact settings updated successfully!";
        }
    }
    
    // Process social media settings
    if (isset($_POST['social_settings'])) {
        $social_facebook = $_POST['social_facebook'];
        $social_instagram = $_POST['social_instagram'];
        $social_twitter = $_POST['social_twitter'];
        
        $settings = [
            ['social_facebook', $social_facebook],
            ['social_instagram', $social_instagram],
            ['social_twitter', $social_twitter]
        ];
        
        $success = true;
        
        foreach ($settings as $setting) {
            $update_query = "UPDATE settings SET setting_value = ? WHERE setting_key = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("ss", $setting[1], $setting[0]);
            
            if (!$stmt->execute()) {
                $success = false;
                $error_message = "Error updating social media settings: " . $conn->error;
                break;
            }
        }
        
        if ($success) {
            $success_message = "Social media settings updated successfully!";
        }
    }
    
    // Process admin account settings
    if (isset($_POST['admin_settings'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Verify current password
        $admin_username = $_SESSION['admin_username'];
        $check_query = "SELECT password FROM admins WHERE username = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("s", $admin_username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            
            if (password_verify($current_password, $admin['password'])) {
                // Check if new passwords match
                if ($new_password === $confirm_password) {
                    // Update password
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $update_query = "UPDATE admins SET password = ? WHERE username = ?";
                    $stmt = $conn->prepare($update_query);
                    $stmt->bind_param("ss", $hashed_password, $admin_username);
                    
                    if ($stmt->execute()) {
                        $success_message = "Admin password updated successfully!";
                    } else {
                        $error_message = "Error updating password: " . $conn->error;
                    }
                } else {
                    $error_message = "New passwords do not match.";
                }
            } else {
                $error_message = "Current password is incorrect.";
            }
        } else {
            $error_message = "Admin account not found.";
        }
    }
}

// Get all settings
$settings_query = "SELECT * FROM settings";
$settings_result = $conn->query($settings_query);
$settings = [];

if ($settings_result && $settings_result->num_rows > 0) {
    while($row = $settings_result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Run Sixty3 Admin</title>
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
        
        /* Settings Styles */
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
        
        .settings-tabs {
            display: flex;
            border-bottom: 1px solid #dee2e6;
            margin-bottom: 25px;
        }
        
        .tab-btn {
            padding: 12px 20px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            font-weight: 600;
            font-size: 14px;
            color: #555;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .tab-btn:hover {
            color: var(--admin-accent);
        }
        
        .tab-btn.active {
            color: var(--admin-accent);
            border-bottom-color: var(--admin-accent);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .form-group {
            margin-bottom: 20px;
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
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--admin-accent);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .form-actions {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            display: flex;
            justify-content: flex-end;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: var(--admin-accent);
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        
        .field-note {
            font-size: 12px;
            color: #777;
            margin-top: 5px;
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
                <li><a href="store-locations.php"><i class="fas fa-store"></i> Store Locations</a></li>
                <li><a href="settings.php" class="active"><i class="fas fa-cog"></i> Settings</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="admin-main">
            <!-- Header -->
            <div class="admin-header">
                <div class="header-title">
                    <h1>Settings</h1>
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
            
            <!-- Settings Content -->
            <div class="content-section">
                <?php if(isset($success_message)): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                
                <?php if(isset($error_message)): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <div class="section-header">
                    <h2><i class="fas fa-cog"></i> Site Settings</h2>
                </div>
                
                <div class="settings-tabs">
                    <button class="tab-btn active" data-tab="general">
                        <i class="fas fa-sliders-h"></i> General
                    </button>
                    <button class="tab-btn" data-tab="contact">
                        <i class="fas fa-envelope"></i> Contact
                    </button>
                    <button class="tab-btn" data-tab="social">
                        <i class="fas fa-share-alt"></i> Social Media
                    </button>
                    <button class="tab-btn" data-tab="admin">
                        <i class="fas fa-user-shield"></i> Admin Account
                    </button>
                </div>
                
                <!-- General Settings -->
                <div class="tab-content active" id="general-tab">
                    <form action="settings.php" method="POST">
                        <input type="hidden" name="general_settings" value="1">
                        
                        <div class="form-group">
                            <label for="site_name">Site Name</label>
                            <input type="text" id="site_name" name="site_name" class="form-control" value="<?php echo htmlspecialchars($settings['site_name'] ?? 'Run Sixty3'); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="site_description">Site Description</label>
                            <input type="text" id="site_description" name="site_description" class="form-control" value="<?php echo htmlspecialchars($settings['site_description'] ?? 'Premium Footwear and Accessories'); ?>">
                            <div class="field-note">This will be used for SEO meta description.</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="footer_copyright">Footer Copyright Text</label>
                            <input type="text" id="footer_copyright" name="footer_copyright" class="form-control" value="<?php echo htmlspecialchars($settings['footer_copyright'] ?? '© 2023 Run Sixty3. All rights reserved.'); ?>">
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save General Settings
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Contact Settings -->
                <div class="tab-content" id="contact-tab">
                    <form action="settings.php" method="POST">
                        <input type="hidden" name="contact_settings" value="1">
                        
                        <div class="form-group">
                            <label for="contact_email">Contact Email</label>
                            <input type="email" id="contact_email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($settings['contact_email'] ?? 'info@runsixty3.com'); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="contact_phone">Contact Phone</label>
                            <input type="text" id="contact_phone" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? '+880 1234567890'); ?>">
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Contact Settings
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Social Media Settings -->
                <div class="tab-content" id="social-tab">
                    <form action="settings.php" method="POST">
                        <input type="hidden" name="social_settings" value="1">
                        
                        <div class="form-group">
                            <label for="social_facebook">Facebook URL</label>
                            <input type="url" id="social_facebook" name="social_facebook" class="form-control" value="<?php echo htmlspecialchars($settings['social_facebook'] ?? 'https://facebook.com/runsixty3'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="social_instagram">Instagram URL</label>
                            <input type="url" id="social_instagram" name="social_instagram" class="form-control" value="<?php echo htmlspecialchars($settings['social_instagram'] ?? 'https://instagram.com/runsixty3'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="social_twitter">Twitter URL</label>
                            <input type="url" id="social_twitter" name="social_twitter" class="form-control" value="<?php echo htmlspecialchars($settings['social_twitter'] ?? 'https://twitter.com/runsixty3'); ?>">
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Social Media Settings
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Admin Account Settings -->
                <div class="tab-content" id="admin-tab">
                    <form action="settings.php" method="POST">
                        <input type="hidden" name="admin_settings" value="1">
                        
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" class="form-control" required>
                            <div class="field-note">Password should be at least 8 characters long.</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-key"></i> Change Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Tab navigation
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const tabName = this.getAttribute('data-tab');
                    
                    // Hide all tab contents
                    tabContents.forEach(content => {
                        content.classList.remove('active');
                    });
                    
                    // Deactivate all tab buttons
                    tabButtons.forEach(btn => {
                        btn.classList.remove('active');
                    });
                    
                    // Activate the clicked tab button
                    this.classList.add('active');
                    
                    // Show the corresponding tab content
                    document.getElementById(tabName + '-tab').classList.add('active');
                });
            });
            
            // Password confirmation validation
            const newPasswordInput = document.getElementById('new_password');
            const confirmPasswordInput = document.getElementById('confirm_password');
            
            confirmPasswordInput.addEventListener('input', function() {
                if (this.value !== newPasswordInput.value) {
                    this.setCustomValidity('Passwords do not match');
                } else {
                    this.setCustomValidity('');
                }
            });
            
            newPasswordInput.addEventListener('input', function() {
                confirmPasswordInput.dispatchEvent(new Event('input'));
            });
        });
    </script>
</body>
</html>
