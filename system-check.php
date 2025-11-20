<?php
/**
 * Nosyfrag System Health Check
 * This file helps verify everything is installed and configured correctly
 */

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosyfrag System Check</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f5f1ed;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h1 {
            color: #3d3d3d;
            border-bottom: 3px solid #d4af37;
            padding-bottom: 15px;
        }
        .section {
            margin: 25px 0;
        }
        .check-item {
            padding: 12px;
            margin: 8px 0;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .check-item.pass {
            background: #d4edda;
            border-left: 4px solid #27ae60;
        }
        .check-item.fail {
            background: #f8d7da;
            border-left: 4px solid #e74c3c;
        }
        .check-item.warn {
            background: #fff3cd;
            border-left: 4px solid #f39c12;
        }
        .icon {
            font-size: 20px;
            font-weight: bold;
        }
        .pass .icon { color: #27ae60; }
        .fail .icon { color: #e74c3c; }
        .warn .icon { color: #f39c12; }
        .status-summary {
            margin: 20px 0;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .section h2 {
            color: #3d3d3d;
            font-size: 18px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f5f1ed;
            font-weight: bold;
        }
        .code {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 3px;
            font-family: monospace;
            margin: 10px 0;
            overflow-x: auto;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            background: #d4af37;
            color: #3d3d3d;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 5px 10px 0;
            font-weight: bold;
        }
        .button:hover {
            background: #c4a427;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Nosyfrag System Health Check</h1>
        
        <?php
        $pass_count = 0;
        $fail_count = 0;
        $warn_count = 0;
        
        // PHP Version Check
        echo '<div class="section">';
        echo '<h2>PHP Environment</h2>';
        
        $php_version = phpversion();
        if (version_compare($php_version, '7.4', '>=')) {
            echo '<div class="check-item pass"><span class="icon">✓</span> PHP Version: ' . $php_version . '</div>';
            $pass_count++;
        } else {
            echo '<div class="check-item fail"><span class="icon">✗</span> PHP Version: ' . $php_version . ' (Required: 7.4+)</div>';
            $fail_count++;
        }
        
        // Required Extensions
        $extensions = ['mysqli', 'json', 'pdo'];
        foreach ($extensions as $ext) {
            if (extension_loaded($ext)) {
                echo '<div class="check-item pass"><span class="icon">✓</span> Extension: ' . $ext . ' loaded</div>';
                $pass_count++;
            } else {
                echo '<div class="check-item fail"><span class="icon">✗</span> Extension: ' . $ext . ' not loaded</div>';
                $fail_count++;
            }
        }
        
        echo '</div>';
        
        // File Permissions Check
        echo '<div class="section">';
        echo '<h2>File Permissions</h2>';
        
        $dirs = [
            'assets/uploads' => 'Upload directory',
            'assets/images' => 'Images directory',
            'logs' => 'Logs directory'
        ];
        
        foreach ($dirs as $dir => $desc) {
            if (is_dir($dir)) {
                if (is_writable($dir)) {
                    echo '<div class="check-item pass"><span class="icon">✓</span> ' . $desc . ' (' . $dir . ') writable</div>';
                    $pass_count++;
                } else {
                    echo '<div class="check-item warn"><span class="icon">!</span> ' . $desc . ' (' . $dir . ') not writable</div>';
                    $warn_count++;
                }
            } else {
                echo '<div class="check-item warn"><span class="icon">!</span> ' . $desc . ' (' . $dir . ') not found</div>';
                $warn_count++;
            }
        }
        
        echo '</div>';
        
        // Configuration Check
        echo '<div class="section">';
        echo '<h2>Configuration</h2>';
        
        if (file_exists('includes/config.php')) {
            require 'includes/config.php';
            
            echo '<div class="check-item pass"><span class="icon">✓</span> Config file found</div>';
            $pass_count++;
            
            // Check if configuration is set
            if (defined('DB_HOST')) {
                echo '<div class="check-item pass"><span class="icon">✓</span> Database configuration defined</div>';
                $pass_count++;
            } else {
                echo '<div class="check-item fail"><span class="icon">✗</span> Database configuration missing</div>';
                $fail_count++;
            }
            
            if (defined('BUSINESS_EMAIL')) {
                echo '<div class="check-item pass"><span class="icon">✓</span> Business information configured</div>';
                $pass_count++;
            } else {
                echo '<div class="check-item warn"><span class="icon">!</span> Business information not configured</div>';
                $warn_count++;
            }
        } else {
            echo '<div class="check-item fail"><span class="icon">✗</span> Config file not found</div>';
            $fail_count++;
        }
        
        echo '</div>';
        
        // Database Connection Check
        echo '<div class="section">';
        echo '<h2>Database Connection</h2>';
        
        if (file_exists('includes/config.php') && file_exists('includes/database.php')) {
            require 'includes/database.php';
            
            try {
                $db = Database::getInstance();
                if ($db) {
                    echo '<div class="check-item pass"><span class="icon">✓</span> Database connection successful</div>';
                    $pass_count++;
                    
                    // Check tables
                    $result = $db->query("SHOW TABLES");
                    $table_count = $result ? $result->num_rows : 0;
                    
                    if ($table_count >= 6) {
                        echo '<div class="check-item pass"><span class="icon">✓</span> Database tables found (' . $table_count . ' tables)</div>';
                        $pass_count++;
                    } else {
                        echo '<div class="check-item warn"><span class="icon">!</span> Database tables incomplete (' . $table_count . '/6 tables)</div>';
                        $warn_count++;
                    }
                }
            } catch (Exception $e) {
                echo '<div class="check-item fail"><span class="icon">✗</span> Database connection failed: ' . $e->getMessage() . '</div>';
                $fail_count++;
            }
        } else {
            echo '<div class="check-item fail"><span class="icon">✗</span> Database files not found</div>';
            $fail_count++;
        }
        
        echo '</div>';
        
        // Files Check
        echo '<div class="section">';
        echo '<h2>Core Files</h2>';
        
        $files = [
            'index.php' => 'Home page',
            'includes/functions.php' => 'Core functions',
            'pages/shop.php' => 'Shop page',
            'pages/cart.php' => 'Cart page',
            'pages/checkout.php' => 'Checkout page',
            'assets/css/style.css' => 'Main stylesheet',
            'assets/js/main.js' => 'Main JavaScript'
        ];
        
        foreach ($files as $file => $desc) {
            if (file_exists($file)) {
                echo '<div class="check-item pass"><span class="icon">✓</span> ' . $desc . ' (' . $file . ')</div>';
                $pass_count++;
            } else {
                echo '<div class="check-item fail"><span class="icon">✗</span> ' . $desc . ' (' . $file . ') missing</div>';
                $fail_count++;
            }
        }
        
        echo '</div>';
        
        // Summary
        echo '<div class="section">';
        echo '<h2>Summary</h2>';
        echo '<div class="status-summary">';
        echo '<p><strong>✓ Passed:</strong> ' . $pass_count . '</p>';
        echo '<p><strong>✗ Failed:</strong> ' . $fail_count . '</p>';
        echo '<p><strong>! Warnings:</strong> ' . $warn_count . '</p>';
        
        if ($fail_count === 0 && $warn_count === 0) {
            echo '<p style="color: #27ae60; font-weight: bold;">✓ All systems operational!</p>';
        } elseif ($fail_count === 0) {
            echo '<p style="color: #f39c12; font-weight: bold;">! Some warnings detected. Please review above.</p>';
        } else {
            echo '<p style="color: #e74c3c; font-weight: bold;">✗ Critical issues detected. Please fix before proceeding.</p>';
        }
        
        echo '</div>';
        echo '</div>';
        
        // Quick Actions
        echo '<div class="section">';
        echo '<h2>Quick Actions</h2>';
        echo '<a href="index.php" class="button">Visit Home Page</a>';
        echo '<a href="pages/shop.php" class="button">View Shop</a>';
        echo '<a href="README.md" class="button">Read Documentation</a>';
        echo '</div>';
        
        // Configuration Details (if available)
        if (defined('SITE_URL')) {
            echo '<div class="section">';
            echo '<h2>Current Configuration</h2>';
            echo '<table>';
            echo '<tr><th>Setting</th><th>Value</th></tr>';
            echo '<tr><td>Site URL</td><td>' . htmlspecialchars(SITE_URL) . '</td></tr>';
            echo '<tr><td>Database Host</td><td>' . htmlspecialchars(DB_HOST) . '</td></tr>';
            echo '<tr><td>Database Name</td><td>' . htmlspecialchars(DB_NAME) . '</td></tr>';
            echo '<tr><td>Business Email</td><td>' . htmlspecialchars(BUSINESS_EMAIL) . '</td></tr>';
            echo '<tr><td>Currency</td><td>' . CURRENCY . ' (' . CURRENCY_CODE . ')</td></tr>';
            echo '</table>';
            echo '</div>';
        }
        
        // Next Steps
        echo '<div class="section">';
        echo '<h2>Next Steps</h2>';
        echo '<ol>';
        
        if ($fail_count > 0) {
            echo '<li>Fix all failed checks above</li>';
        }
        
        if ($warn_count > 0) {
            echo '<li>Review and address warnings</li>';
        }
        
        echo '<li>Upload product images to assets/images/</li>';
        echo '<li>Configure payment gateway in includes/config.php</li>';
        echo '<li>Test the shopping cart and checkout</li>';
        echo '<li>Configure email settings for order notifications</li>';
        echo '<li>Set up automatic backups</li>';
        echo '<li>Monitor error logs in logs/ directory</li>';
        echo '</ol>';
        echo '</div>';
        
        ?>
    </div>
</body>
</html>
