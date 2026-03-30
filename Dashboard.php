<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="Style.css">
    <link rel="stylesheet" href="sidebar_css.css">
    <title>Atlas Admin - Dashboard</title>
</head>
<body>
    
    <div class="layout-wrapper">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <header>
                <h1>Dashboard</h1>
                <p>Overview of VR-Residences Atlas</p>
            </header>
    
            <div class="grid-container">
                <div class="stat-card">
                    <div class="stat-content">
                        <span class="stat-label">Total Rooms</span>
                        <span class="stat-value">12</span>
                        <span class="stat-desc">8 occupied, 3 vacant</span>
                    </div>
                    <div class="stat-icon icon-blue"><i class="fa-solid fa-door-open"></i></div>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <span class="stat-label">Occupancy Rate</span>
                        <span class="stat-value">66.7%</span>
                        <span class="stat-desc">8 out of 12 rooms</span>
                    </div>
                    <div class="stat-icon icon-green"><i class="fa-solid fa-people-group"></i></div>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <span class="stat-label">Outstanding Balance</span>
                        <span class="stat-value">$6,400</span>
                        <span class="stat-desc">2 overdue, 2 pending</span>
                    </div>
                    <div class="stat-icon icon-orange"><i class="fa-solid fa-dollar-sign"></i></div>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <span class="stat-label">Maintenance Rooms</span>
                        <span class="stat-value">1</span>
                        <span class="stat-desc">Require attention</span>
                    </div>
                    <div class="stat-icon icon-red"><i class="fa-solid fa-circle-exclamation"></i></div>
                </div>
            </div>

            <div class="balance-section">
                <h3>Rooms with Outstanding Balances</h3>
                <div class="balance-list">
                    <div class="balance-item">
                        <div class="item-details">
                            <span class="room-id">Room 105</span>
                            <span class="tenant-name">Sarah Johnson</span>
                        </div>
                        <div class="item-status">
                            <span class="amount">$2,800</span>
                            <span class="last-date">Last: 11/20/2025</span>
                        </div>
                    </div>
                </div>
            </div>

        </main> 
    </div> 

    <script src="Script.js"></script> 
</body>
</html>