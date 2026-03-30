<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Tenant - Atlas Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="sidebar_css.css"> 
    <link rel="stylesheet" href="Tenant_Profile.css">
    <link rel="stylesheet" href="Add_profile_css.css">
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
                    <h1>Add New Tenant</h1>
                </header>

                <form action="#">
                    <div class="tenant-info-card">
                        <h3>Personal Details</h3>
                        <div class="info-grid">
                            <div class="input-box">
                                <label>Full Name</label>
                                <input type="text" placeholder="e.g. John Smith">
                            </div>
                            <div class="input-box">
                                <label>Unit Number</label>
                                <input type="text" placeholder="e.g. 101">
                            </div>
                            <div class="input-box">
                                <label>Email Address</label>
                                <input type="email" placeholder="john.smith@email.com">
                            </div>
                            <div class="input-box">
                                <label>Phone Number</label>
                                <input type="text" placeholder="+63 900 000 0000">
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="button" class="btn-edit">Add Tenant</button>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>