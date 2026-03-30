<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    <link rel="stylesheet" href="Tenant.css">
    <link rel="stylesheet" href="sidebar_css.css">
    <title>Tenant Management - Atlas Admin</title>
</head>
<body>
    <div class="layout-wrapper">
        <?php include('sidebar.php'); ?>

        <main class="main-content">
            <div class="tenant-container">
                <header class="main-header">
                    <h1 style="margin-bottom: 24px; font-size: 2rem; color: #1e293b; font-weight: 700;">Tenant Management</h1>
                </header>

                <div class="action-bar">
                    <div class="search-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search tenants...">
                    </div>
                    <a href="Add_profile.php" class="no-underline">
                        <button class="btn-add"><i class="fas fa-plus"></i> Add Tenant</button>
                    </a>
                </div>

                <div class="log-card">
                    <div class="log-header">
                        <span>UNIT</span>
                        <span>TENANT NAME</span>
                        <span>EMAIL ADDRESS</span>
                        <span class="text-center">ACTION</span>
                    </div>
                    
                    <div class="log-row">
                        <span class="unit-box">101</span>
                        <span class="tenant-name">John Smith</span>
                        <span class="tenant-email">john.smith@email.com</span>
                        <span class="text-center">
                            <a href="Tenant_profile.php">
                                <button class="btn-view">View Profile</button>
                            </a>
                        </span>
                    </div>

                    <div class="log-row">
                        <span class="unit-box">204</span>
                        <span class="tenant-name">Maria Clara</span>
                        <span class="tenant-email">m.clara@email.com</span>
                        <span class="text-center">
                            <a href="Tenant_profile.php">
                                <button class="btn-view">View Profile</button>
                            </a>
                        </span>
                    </div>
                </div> 
            </div> 
        </main>
    </div>
</body>
</html>