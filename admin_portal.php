<?php
// Start session for admin login demo
session_start();

// Demo admin credentials
$demo_admin_username = 'admin';
$demo_admin_password = 'admin123';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    if ($_POST['username'] === $demo_admin_username && $_POST['password'] === $demo_admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = 'Administrator';
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_portal.php');
    exit();
}

// Check if logged in
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Teto Schools Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --teto-green: #0a4b33;
            --teto-gold: #c97e0a;
            --teto-dark: #1e2a41;
            --teto-red: #c0392b;
            --teto-blue: #2980b9;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Login Page Styles */
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--teto-green) 0%, var(--teto-dark) 100%);
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-logo i {
            font-size: 60px;
            color: var(--teto-green);
        }
        
        .login-logo h2 {
            color: var(--teto-dark);
            margin-top: 10px;
        }
        
        /* Admin Dashboard Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100%;
            background: var(--teto-dark);
            color: white;
            transition: all 0.3s;
            z-index: 100;
        }
        
        .sidebar-header {
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h3 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        
        .sidebar-header small {
            opacity: 0.7;
            font-size: 0.8rem;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu-item {
            padding: 12px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .sidebar-menu-item:hover, .sidebar-menu-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar-menu-item i {
            width: 24px;
        }
        
        .main-content {
            margin-left: 260px;
            padding: 20px;
        }
        
        .top-bar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 800;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .stat-icon {
            font-size: 2.5rem;
            opacity: 0.3;
            float: right;
        }
        
        .data-table {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .badge-paid {
            background: #27ae60;
            color: white;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 12px;
        }
        
        .badge-unpaid {
            background: #c0392b;
            color: white;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 12px;
        }
        
        .badge-partial {
            background: #f39c12;
            color: white;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 12px;
        }
        
        .action-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px 10px;
            margin: 0 2px;
        }
        
        .modal-content {
            border-radius: 20px;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                left: -260px;
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar.active {
                left: 0;
            }
        }
        
        .demo-banner {
            background: linear-gradient(135deg, var(--teto-gold), #e67e22);
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 12px;
        }
    </style>
</head>
<body>

<?php if (!$is_logged_in): ?>
    <!-- LOGIN PAGE -->
    <div class="login-container">
        <div class="login-card">
            <div class="login-logo">
                <i class="fas fa-school"></i>
                <h2>TETO SCHOOLS</h2>
                <p class="text-muted">Administrator Portal</p>
            </div>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> <strong>Demo Credentials:</strong><br>
                Username: <code>admin</code><br>
                Password: <code>admin123</code>
            </div>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-user"></i> Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Enter username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>
                <button type="submit" name="login" class="btn w-100" style="background: var(--teto-green); color: white; padding: 12px; border-radius: 50px;">
                    <i class="fas fa-sign-in-alt"></i> Login to Dashboard
                </button>
            </form>
            
            <div class="text-center mt-4">
                <small class="text-muted">Demo Version - For Presentation Only</small>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- ADMIN DASHBOARD -->
    <div class="demo-banner">
        <i class="fas fa-flask"></i> DEMO MODE - All data is simulated for presentation purposes
    </div>
    
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3>TETO SCHOOLS</h3>
            <small>Admin Portal v1.0</small>
        </div>
        <div class="sidebar-menu">
            <a class="sidebar-menu-item active" data-page="dashboard">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a class="sidebar-menu-item" data-page="students">
                <i class="fas fa-users"></i> Students
            </a>
            <a class="sidebar-menu-item" data-page="fees">
                <i class="fas fa-credit-card"></i> Fee Management
            </a>
            <a class="sidebar-menu-item" data-page="boarding">
                <i class="fas fa-bed"></i> Boarding House
            </a>
            <a class="sidebar-menu-item" data-page="results">
                <i class="fas fa-chart-line"></i> Results
            </a>
            <a class="sidebar-menu-item" data-page="staff">
                <i class="fas fa-chalkboard-user"></i> Staff
            </a>
            <a class="sidebar-menu-item" data-page="settings">
                <i class="fas fa-cog"></i> Settings
            </a>
            <hr style="margin: 20px; border-color: rgba(255,255,255,0.1);">
            <a class="sidebar-menu-item" href="?logout=1">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
    
    <div class="main-content" id="mainContent">
        <div class="top-bar">
            <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <i class="fas fa-bell text-muted me-3"></i>
                <i class="fas fa-user-circle fa-2x text-success"></i>
                <span class="ms-2">Welcome, <?php echo $_SESSION['admin_name']; ?></span>
            </div>
        </div>
        
        <!-- Dashboard Content Loads Here -->
        <div id="pageContent">
            <!-- Dashboard will be loaded via JavaScript -->
            <div class="text-center py-5">
                <div class="spinner-border text-success" role="status"></div>
                <p>Loading dashboard...</p>
            </div>
        </div>
    </div>
    
    <script>
        // Toggle sidebar on mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }
        
        // Page data
        const pagesData = {
            dashboard: {
                stats: {
                    totalStudents: 487,
                    totalStaff: 45,
                    totalIncome: 12500000,
                    collectionRate: 94,
                    boardingStudents: 156,
                    avgAttendance: 96
                },
                recentActivities: [
                    { action: 'Chidi Okonkwo checked into boarding house', time: '10 minutes ago', type: 'boarding' },
                    { action: 'Fee payment of ₦125,000 received from Adaeze Nwachukwu', time: '1 hour ago', type: 'fee' },
                    { action: 'Medical report submitted for David Ebere', time: '3 hours ago', type: 'medical' },
                    { action: 'New student enrolled - Emmanuel Peter (JSS 1)', time: 'Yesterday', type: 'student' },
                    { action: 'PTA Meeting scheduled for March 15', time: 'Yesterday', type: 'event' }
                ],
                pendingActions: [
                    { task: 'Exit permit approval - David Ebere', priority: 'high', due: 'Today' },
                    { task: 'Fee reminder for 23 students', priority: 'medium', due: 'Tomorrow' },
                    { task: 'Staff payroll processing', priority: 'high', due: '2 days' }
                ]
            },
            students: [
                { id: 1, name: 'Chidi Okonkwo', class: 'JSS 3A', parent: 'Mr. Okonkwo', phone: '+2348123456789', fees: 'partial', status: 'active' },
                { id: 2, name: 'Adaeze Nwachukwu', class: 'SS 1B', parent: 'Mrs. Nwachukwu', phone: '+2348234567890', fees: 'paid', status: 'active' },
                { id: 3, name: 'David Ebere', class: 'SS 2A', parent: 'Mr. Ebere', phone: '+2348345678901', fees: 'paid', status: 'boarding' },
                { id: 4, name: 'Blessing James', class: 'JSS 2C', parent: 'Mrs. James', phone: '+2348456789012', fees: 'unpaid', status: 'active' },
                { id: 5, name: 'Emmanuel Peter', class: 'JSS 1A', parent: 'Mr. Peter', phone: '+2348567890123', fees: 'partial', status: 'active' }
            ],
            feeSummary: [
                { class: 'JSS 1', total: 32, paid: 28, unpaid: 4, rate: 88, amount: 3840000 },
                { class: 'JSS 2', total: 28, paid: 25, unpaid: 3, rate: 89, amount: 3360000 },
                { class: 'JSS 3', total: 35, paid: 30, unpaid: 5, rate: 86, amount: 4200000 },
                { class: 'SS 1', total: 42, paid: 40, unpaid: 2, rate: 95, amount: 5040000 },
                { class: 'SS 2', total: 38, paid: 36, unpaid: 2, rate: 95, amount: 4560000 },
                { class: 'SS 3', total: 40, paid: 38, unpaid: 2, rate: 95, amount: 4800000 }
            ],
            boardingLogs: [
                { student: 'Chidi Okonkwo', house: 'Grace House', action: 'Check-in', time: '2025-01-15 07:30', status: 'Verified' },
                { student: 'Adaeze Nwachukwu', house: 'Mary House', action: 'Medical', time: '2025-01-15 10:15', status: 'Treated' },
                { student: 'David Ebere', house: 'Joseph House', action: 'Exit Permit', time: '2025-01-14 14:00', status: 'Approved' }
            ]
        };
        
        // Load page content
        function loadPage(page) {
            const contentDiv = document.getElementById('pageContent');
            
            if (page === 'dashboard') {
                contentDiv.innerHTML = `
                    <!-- Stats Cards -->
                    <div class="row">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon"><i class="fas fa-users"></i></div>
                                <div class="stat-value">${pagesData.dashboard.stats.totalStudents}</div>
                                <div class="stat-label">Total Students</div>
                                <small class="text-success"><i class="fas fa-arrow-up"></i> +12 this term</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon"><i class="fas fa-chalkboard-user"></i></div>
                                <div class="stat-value">${pagesData.dashboard.stats.totalStaff}</div>
                                <div class="stat-label">Total Staff</div>
                                <small class="text-success"><i class="fas fa-arrow-up"></i> +3 new</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon"><i class="fas fa-naira-sign"></i></div>
                                <div class="stat-value">₦${(pagesData.dashboard.stats.totalIncome / 1000000).toFixed(1)}M</div>
                                <div class="stat-label">Total Income (Term)</div>
                                <small class="text-success"><i class="fas fa-arrow-up"></i> +15% vs last term</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                                <div class="stat-value">${pagesData.dashboard.stats.collectionRate}%</div>
                                <div class="stat-label">Collection Rate</div>
                                <div class="progress mt-2" style="height: 5px;">
                                    <div class="progress-bar bg-success" style="width: ${pagesData.dashboard.stats.collectionRate}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Charts Row -->
                    <div class="row mt-4">
                        <div class="col-md-8">
                            <div class="data-table">
                                <h5><i class="fas fa-chart-line"></i> Fee Collection Trend</h5>
                                <canvas id="feeTrendChart" height="200"></canvas>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="data-table">
                                <h5><i class="fas fa-chart-pie"></i> Student Distribution</h5>
                                <canvas id="studentChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Activity & Pending Actions -->
                    <div class="row mt-4">
                        <div class="col-md-7">
                            <div class="data-table">
                                <h5><i class="fas fa-clock"></i> Recent Activities</h5>
                                <div class="list-group list-group-flush">
                                    ${pagesData.dashboard.recentActivities.map(activity => `
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas ${activity.type === 'boarding' ? 'fa-bed' : activity.type === 'fee' ? 'fa-credit-card' : 'fa-notes-medical'} me-2 text-success"></i>
                                                ${activity.action}
                                            </div>
                                            <small class="text-muted">${activity.time}</small>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="data-table">
                                <h5><i class="fas fa-tasks"></i> Pending Actions</h5>
                                ${pagesData.dashboard.pendingActions.map(action => `
                                    <div class="alert alert-${action.priority === 'high' ? 'danger' : 'warning'} mb-2">
                                        <div class="d-flex justify-content-between">
                                            <span>${action.task}</span>
                                            <span class="badge bg-${action.priority === 'high' ? 'danger' : 'secondary'}">${action.due}</span>
                                        </div>
                                    </div>
                                `).join('')}
                                <button class="btn btn-success btn-sm w-100 mt-2" onclick="alert('Demo: Action taken')">
                                    <i class="fas fa-check"></i> Review All
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                
                // Initialize charts
                setTimeout(() => {
                    // Fee Trend Chart
                    const ctx = document.getElementById('feeTrendChart')?.getContext('2d');
                    if (ctx) {
                        new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6'],
                                datasets: [{
                                    label: 'Fees Collected (₦ Million)',
                                    data: [2.5, 4.8, 7.2, 9.1, 11.5, 14.2],
                                    borderColor: '#0a4b33',
                                    backgroundColor: 'rgba(10,75,51,0.1)',
                                    tension: 0.4,
                                    fill: true
                                }]
                            },
                            options: { responsive: true, maintainAspectRatio: true }
                        });
                    }
                    
                    // Student Distribution Chart
                    const ctx2 = document.getElementById('studentChart')?.getContext('2d');
                    if (ctx2) {
                        new Chart(ctx2, {
                            type: 'doughnut',
                            data: {
                                labels: ['JSS', 'SS', 'Boarding'],
                                datasets: [{
                                    data: [95, 120, 156],
                                    backgroundColor: ['#0a4b33', '#c97e0a', '#2980b9']
                                }]
                            },
                            options: { responsive: true, maintainAspectRatio: true }
                        });
                    }
                }, 100);
            }
            else if (page === 'students') {
                contentDiv.innerHTML = `
                    <div class="data-table">
                        <div class="table-header">
                            <h5><i class="fas fa-users"></i> Student Management</h5>
                            <button class="btn btn-success btn-sm" onclick="alert('Demo: Add new student form')">
                                <i class="fas fa-plus"></i> Add Student
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr><th>ID</th><th>Name</th><th>Class</th><th>Parent</th><th>Phone</th><th>Fees</th><th>Status</th><th>Actions</th></tr>
                                </thead>
                                <tbody>
                                    ${pagesData.students.map(s => `
                                        <tr>
                                            <td>${s.id}</td>
                                            <td><i class="fas fa-user-graduate"></i> ${s.name}</td>
                                            <td>${s.class}</td>
                                            <td>${s.parent}</td>
                                            <td>${s.phone}</td>
                                            <td><span class="badge-${s.fees === 'paid' ? 'paid' : (s.fees === 'partial' ? 'partial' : 'unpaid')}">${s.fees.toUpperCase()}</span></td>
                                            <td><span class="badge bg-success">${s.status}</span></td>
                                            <td>
                                                <button class="action-btn text-info" onclick="alert('View student: ${s.name}')"><i class="fas fa-eye"></i></button>
                                                <button class="action-btn text-warning" onclick="alert('Edit student: ${s.name}')"><i class="fas fa-edit"></i></button>
                                            </td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            }
            else if (page === 'fees') {
                const totalCollected = pagesData.feeSummary.reduce((sum, c) => sum + (c.total * 120000 * (c.rate/100)), 0);
                const totalExpected = pagesData.feeSummary.reduce((sum, c) => sum + (c.total * 120000), 0);
                
                contentDiv.innerHTML = `
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stat-card text-center">
                                <div class="stat-value">₦${(totalCollected / 1000000).toFixed(1)}M</div>
                                <div class="stat-label">Total Collected</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card text-center">
                                <div class="stat-value">₦${((totalExpected - totalCollected) / 1000000).toFixed(1)}M</div>
                                <div class="stat-label">Outstanding</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card text-center">
                                <div class="stat-value">${Math.round((totalCollected / totalExpected) * 100)}%</div>
                                <div class="stat-label">Collection Rate</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="data-table">
                        <h5><i class="fas fa-chart-bar"></i> Fee Collection by Class</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr><th>Class</th><th>Students</th><th>Paid</th><th>Unpaid</th><th>Rate</th><th>Amount (₦)</th><th>Action</th></tr>
                                </thead>
                                <tbody>
                                    ${pagesData.feeSummary.map(c => `
                                        <tr>
                                            <td><strong>${c.class}</strong></td>
                                            <td>${c.total}</td>
                                            <td class="text-success">${c.paid}</td>
                                            <td class="text-danger">${c.unpaid}</td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-success" style="width: ${c.rate}%">${c.rate}%</div>
                                                </div>
                                            </td>
                                            <td>₦${(c.amount / 1000000).toFixed(1)}M</td>
                                            <td><button class="btn btn-sm btn-warning" onclick="alert('Send reminder to ${c.class}')">Remind</button></td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="data-table">
                        <h5><i class="fas fa-credit-card"></i> Recent Payments</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead><tr><th>Date</th><th>Student</th><th>Amount</th><th>Method</th><th>Status</th></tr></thead>
                                <tbody>
                                    <tr><td>2025-01-15</td><td>Adaeze Nwachukwu</td><td>₦125,000</td><td>Card</td><td><span class="badge-paid">Completed</span></td></tr>
                                    <tr><td>2025-01-14</td><td>David Ebere</td><td>₦115,000</td><td>Bank Transfer</td><td><span class="badge-paid">Completed</span></td></tr>
                                    <tr><td>2025-01-13</td><td>Chidi Okonkwo</td><td>₦37,500</td><td>USSD</td><td><span class="badge-partial">Partial</span></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            }
            else if (page === 'boarding') {
                contentDiv.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="stat-card text-center">
                                <div class="stat-value">${pagesData.dashboard.stats.boardingStudents}</div>
                                <div class="stat-label">Boarding Students</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="stat-card text-center">
                                <div class="stat-value">3</div>
                                <div class="stat-label">Houses</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="data-table">
                        <div class="table-header">
                            <h5><i class="fas fa-list"></i> Today's Boarding Logs</h5>
                            <button class="btn btn-success btn-sm" onclick="alert('Demo: Record check-in')">
                                <i class="fas fa-plus"></i> Record Check-in
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead><tr><th>Student</th><th>House</th><th>Action</th><th>Time</th><th>Status</th><th>SMS Sent</th></tr></thead>
                                <tbody>
                                    ${pagesData.boardingLogs.map(log => `
                                        <tr>
                                            <td>${log.student}</td>
                                            <td>${log.house}</td>
                                            <td>${log.action}</td>
                                            <td>${log.time}</td>
                                            <td><span class="badge bg-success">${log.status}</span></td>
                                            <td><i class="fas fa-check-circle text-success"></i> Parent notified</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="data-table">
                        <h5><i class="fas fa-calendar-alt"></i> Weekend Exit Permits</h5>
                        <div class="table-responsive">
                            <table class="table">
                                <thead><tr><th>Student</th><th>Exit Date</th><th>Return Date</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead>
                                <tbody>
                                    <tr>
                                        <td>David Ebere</td><td>Feb 22, 2025</td><td>Feb 24, 2025</td><td>Family event</td>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                        <td><button class="btn btn-sm btn-success" onclick="alert('Permit approved')">Approve</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            }
            else if (page === 'results') {
                contentDiv.innerHTML = `
                    <div class="data-table">
                        <h5><i class="fas fa-chart-line"></i> Result Block Status</h5>
                        <div class="alert alert-danger">
                            <i class="fas fa-lock"></i> <strong>23 students currently on Financial Hold</strong>
                            <br>Results are blocked for students with outstanding fees.
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead><tr><th>Student</th><th>Class</th><th>Outstanding Balance</th><th>Status</th><th>Action</th></tr></thead>
                                <tbody>
                                    <tr><td>Chidi Okonkwo</td><td>JSS 3A</td><td>₦87,500</td><td><span class="badge-unpaid">BLOCKED</span></td><td><button class="btn btn-sm btn-success" onclick="alert('Send reminder')">Remind Parent</button></td></tr>
                                    <tr><td>Blessing James</td><td>JSS 2C</td><td>₦120,000</td><td><span class="badge-unpaid">BLOCKED</span></td><td><button class="btn btn-sm btn-success" onclick="alert('Send reminder')">Remind Parent</button></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="data-table">
                        <h5><i class="fas fa-graduation-cap"></i> Academic Performance</h5>
                        <canvas id="performanceChart" height="150"></canvas>
                    </div>
                `;
                
                setTimeout(() => {
                    const ctx = document.getElementById('performanceChart')?.getContext('2d');
                    if (ctx) {
                        new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: ['Mathematics', 'English', 'Science', 'SST', 'French'],
                                datasets: [{
                                    label: 'Average Score (%)',
                                    data: [78, 72, 68, 74, 65],
                                    backgroundColor: '#0a4b33'
                                }]
                            },
                            options: { responsive: true }
                        });
                    }
                }, 100);
            }
            else if (page === 'staff') {
                contentDiv.innerHTML = `
                    <div class="data-table">
                        <div class="table-header">
                            <h5><i class="fas fa-chalkboard-user"></i> Staff Directory</h5>
                            <button class="btn btn-success btn-sm" onclick="alert('Demo: Add staff')">Add Staff</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead><tr><th>Name</th><th>Position</th><th>Department</th><th>Phone</th><th>Status</th></tr></thead>
                                <tbody>
                                    <tr><td>Dr. Emmanuel Okonkwo</td><td>Principal</td><td>Administration</td><td>08031234567</td><td><span class="badge bg-success">Active</span></td></tr>
                                    <tr><td>Mrs. Grace Okon</td><td>Boarding Mistress</td><td>Boarding</td><td>08041234567</td><td><span class="badge bg-success">Active</span></td></tr>
                                    <tr><td>Mr. Peter Ebi</td><td>Academic Director</td><td>Academics</td><td>08051234567</td><td><span class="badge bg-success">Active</span></td></tr>
                                    <tr><td>Nurse Blessing</td><td>School Nurse</td><td>Medical</td><td>08061234567</td><td><span class="badge bg-success">Active</span></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            }
            else if (page === 'settings') {
                contentDiv.innerHTML = `
                    <div class="data-table">
                        <h5><i class="fas fa-cog"></i> System Settings</h5>
                        <form onsubmit="alert('Settings saved (Demo)'); return false;">
                            <div class="mb-3">
                                <label>School Name</label>
                                <input type="text" class="form-control" value="Teto Schools, Yenagoa">
                            </div>
                            <div class="mb-3">
                                <label>Academic Session</label>
                                <input type="text" class="form-control" value="2024/2025">
                            </div>
                            <div class="mb-3">
                                <label>Current Term</label>
                                <select class="form-control">
                                    <option>First Term</option>
                                    <option selected>Second Term</option>
                                    <option>Third Term</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Digital Development Fee (per student)</label>
                                <input type="text" class="form-control" value="₦1,500">
                            </div>
                            <button type="submit" class="btn btn-success">Save Settings</button>
                        </form>
                    </div>
                `;
            }
            
            // Update active menu
            document.querySelectorAll('.sidebar-menu-item').forEach(item => {
                item.classList.remove('active');
                if (item.getAttribute('data-page') === page) {
                    item.classList.add('active');
                }
            });
        }
        
        // Set up menu click handlers
        document.querySelectorAll('.sidebar-menu-item[data-page]').forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const page = item.getAttribute('data-page');
                loadPage(page);
            });
        });
        
        // Load dashboard by default
        loadPage('dashboard');
    </script>
    
    <style>
        @media (max-width: 768px) {
            .sidebar { left: -260px; }
            .sidebar.active { left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>

<?php endif; ?>
</body>
</html>