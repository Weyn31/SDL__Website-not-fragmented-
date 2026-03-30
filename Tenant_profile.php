<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Profile - Atlas Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="sidebar_css.css"> 
    <link rel="stylesheet" href="Tenant_Profile.css">
</head>
<body>
    <div class="layout-wrapper">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <div class="profile-container">
                <header class="profile-header">
                    <a href="Tenant_management.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i> Back to List
                    </a>
                    <h1>Tenant Profile</h1>
                </header>

                <div class="profile-identity">
                    <div class="avatar-circle">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <h2>John Smith</h2>
                    <span class="unit-badge">Unit 101</span>
                </div>

                <div class="tenant-info-card">
                    <h3>Personal Details</h3>
                    <div class="info-grid">
                        <div class="input-box">
                            <label>Full Name</label>
                            <input type="text" value="John Smith" disabled>
                        </div>
                        <div class="input-box">
                            <label>Unit Number</label>
                            <input type="text" value="101" disabled>
                        </div>
                        <div class="input-box">
                            <label>Email Address</label>
                            <input type="email" value="john.smith@email.com" disabled>
                        </div>
                        <div class="input-box">
                            <label>Phone Number</label>
                            <input type="text" value="+63 900 000 0000" disabled>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <button type="button" class="btn-remove">Remove Profile</button>
                        <a href="Edit_profile.php" style="text-decoration: none;">
                            <button type="button" class="btn-edit">Edit Profile</button>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>