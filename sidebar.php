<?php
// Get the current page filename from the server (e.g., Dashboard.php)
$current_page = basename($_SERVER['PHP_SELF']);

// Define the "Tenant Group" - all files that should keep the Tenant Management tab highlighted
$tenant_group = [
    'Tenant_management.php', 
    'Add_profile.php', 
    'Tenant_profile.php', 
    'Edit_profile.php'
];

// Check if the current file is part of the tenant management workflow
$is_tenant_active = in_array($current_page, $tenant_group) ? 'active' : '';
?>

<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo">VR-Residences</div>
        <div class="sub-logo">Atlas Admin</div>
    </div>

    <nav class="sidebar-nav">
        <ul>
            <li class="<?php echo ($current_page == 'Dashboard.php') ? 'active' : ''; ?>">
                <a href="Dashboard.php">
                    <span class="icon"><i class="fa-solid fa-house"></i></span> Dashboard
                </a>
            </li>

            <li class="<?php echo ($current_page == 'Room_status.php') ? 'active' : ''; ?>">
                <a href="Room_status.php">
                    <span class="icon"><i class="fa-solid fa-door-closed"></i></span> Room Status
                </a>
            </li>

            <li class="<?php echo ($current_page == 'Bill_computation.php') ? 'active' : ''; ?>">
                <a href="Bill_computation.php">
                    <span class="icon"><i class="fa-solid fa-file-invoice-dollar"></i></span> Bill Computation
                </a>
            </li>

            <li class="<?php echo ($current_page == 'history.php') ? 'active' : ''; ?>">
                <a href="history.php">
                    <span class="icon"><i class="fa-solid fa-history"></i></span> History
                </a>
            </li>

            <li class="<?php echo ($current_page == 'SMS_automation.php') ? 'active' : ''; ?>">
                <a href="SMS_automation.php">
                    <span class="icon"><i class="fa-solid fa-comment-sms"></i></span> SMS/Email Automation
                </a>
            </li>

            <li class="<?php echo $is_tenant_active; ?>">
                <a href="Tenant_management.php">
                    <span class="icon"><i class="fa-regular fa-user"></i></span> Tenant Management
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php" class="logout-link">
            <span class="icon"><i class="fa-solid fa-right-from-bracket"></i></span> Log Out
        </a>
        <p>&copy; 2026 VR-RESIDENCES ATLAS</p>
    </div>
</aside>