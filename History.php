<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="History.css">
    <link rel="stylesheet" href="sidebar_css.css">
    <title>History - VR-Residences</title>
</head>
<body>
    <div class="layout-wrapper">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <header class="content-header">
                <h1>Transaction History</h1>
                <p>View payment and billing history</p>
            </header>
    
            <div class="search-content">
                <div class="search-bar">
                    <div class="search-input-wrapper">
                        <span class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" placeholder="Search by room number or tenant name..." class="search-input">
                    </div>
                    <select class="action-dropdown">
                        <option value="all">All Actions</option>
                        <option value="payments">Payments</option>
                        <option value="bills">Bills</option>
                        <option value="fees">Fees</option>
                    </select>
                </div>
            </div>

            <div class="grid-history">
                <div class="stat-card">
                    <div class="stat-icon-wrapper payments"><i class="fa-solid fa-circle-arrow-up"></i></div>
                    <div class="stat-info">
                        <span class="stat-label">Total Payments</span>
                        <span class="stat-value">5</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon-wrapper bills"><i class="fa-regular fa-file-lines"></i></div>
                    <div class="stat-info">
                        <span class="stat-label">Bills Generated</span>
                        <span class="stat-value">4</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon-wrapper late"><i class="fa-solid fa-circle-exclamation"></i></div>
                    <div class="stat-info">
                        <span class="stat-label">Late Fees</span>
                        <span class="stat-value">1</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon-wrapper total"><i class="fa-solid fa-circle-arrow-down"></i></div>
                    <div class="stat-info">
                        <span class="stat-label">Total Records</span>
                        <span class="stat-value">10</span>
                    </div>
                </div>
            </div>

            <div class="Transaction-log">
                <h3>Transaction Log</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Room</th>
                                <th>Tenant</th>
                                <th>Action</th>
                                <th>Amount</th>
                                <th>Previous Balance</th>
                                <th>New Balance</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Feb 8, 2026</td>
                                <td>101</td>
                                <td>John Smith</td>
                                <td><span class="badge payment"><i class="fa-solid fa-circle-arrow-up"></i> Payment Received</span></td>
                                <td>$1,330</td>
                                <td class="neg-bal">-$1,330</td>
                                <td class="zero-bal">$0</td>
                            </tr>
                            <tr>
                                <td>Feb 7, 2026</td>
                                <td>105</td>
                                <td>Jan Wayne</td>
                                <td><span class="badge late"><i class="fa-solid fa-circle-exclamation"></i> Late Fee Applied</span></td>
                                <td>$100</td>
                                <td class="neg-bal">-$2,700</td>
                                <td class="neg-bal">-$2,800</td>
                            </tr>
                            <tr>
                                <td>Feb 5, 2026</td>
                                <td>202</td>
                                <td>John Weyn</td>
                                <td><span class="badge bill"><i class="fa-solid fa-file-lines"></i> Bill Generated</span></td>
                                <td>$1,655</td>
                                <td class="neg-bal">-$1,500</td>
                                <td class="neg-bal">-$3,155</td>
                            </tr>
                            <tr>
                                <td>Feb 3, 2026</td>
                                <td>301</td>
                                <td>Jahn</td>
                                <td><span class="badge payment"><i class="fa-solid fa-circle-arrow-up"></i> Payment Received</span></td>
                                <td>$1,990</td>
                                <td class="neg-bal">-$1,990</td>
                                <td class="zero-bal">$0</td>
                            </tr>
                            <tr>
                                <td>Feb 1, 2026</td>
                                <td>102</td>
                                <td>Wyn</td>
                                <td><span class="badge late"><i class="fa-solid fa-circle-exclamation"></i> Late Fee Applied</span></td>
                                <td>$50</td>
                                <td class="zero-bal">$0</td>
                                <td class="neg-bal">-$50</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>