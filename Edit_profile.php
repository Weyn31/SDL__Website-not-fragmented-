<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Atlas Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="sidebar_css.css"> 
    <link rel="stylesheet" href="Edit_profile_css.css">
</head>
<body>
    <div class="layout-wrapper">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <div class="edit-container">
                <header class="profile-header">
                    <a href="Tenant_profile.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i> Back to Profile
                    </a>
                    <h1 class="page-title">Edit Profile</h1>
                </header>

                <form action="#">
                    <div class="profile-identity">
                        <div class="avatar-circle">
                            <i class="fa-solid fa-user-plus"></i>
                            <div class="camera-overlay">
                                <i class="fa-solid fa-camera"></i>
                            </div>
                        </div>
                    </div>

                    <div class="tenant-info-card">
                        <h3 class="card-title">Personal Details</h3>
                        <div class="info-grid">
                            <div class="input-box">
                                <label>Full Name</label>
                                <input type="text" value="John Smith">
                            </div>
                            <div class="input-box">
                                <label>Unit Number</label>
                                <input type="text" value="101">
                            </div>
                            <div class="input-box">
                                <label>Email Address</label>
                                <input type="email" value="john.smith@email.com">
                            </div>
                            <div class="input-box">
                                <label>Phone Number</label>
                                <input type="text" value="+63 900 000 0000">
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="button" class="btn-save">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>