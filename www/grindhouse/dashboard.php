<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: index.php");
    exit;
}
?>
<?php include 'includes/header.php'; ?>
<body class="admin-body">
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <header>
            <h1>Dashboard</h1>
        </header>
        <section class="dashboard-grid">
            <div class="card dashboard-card members-card">
                <h3><span id="membersCount">0</span></h3>
                <p>Total Members</p>
            </div>
            <div class="card dashboard-card trainers-card">
                <h3><span id="trainersCount">0</span></h3>
                <p>Total Trainers</p>
            </div>
            <div class="card dashboard-card">
                <h3><span id="equipmentCount">0</span></h3>
                <p>Total Equipment</p>
            </div>
            <div class="card dashboard-card">
                <h3><span id="plansCount">0</span></h3>
                <p>Total Plans</p>
            </div>
            <div class="card dashboard-card">
                <h3><span id="activeMembersCount">0</span></h3>
                <p>Active Members</p>
            </div>
            <div class="card dashboard-card">
                <h3><span id="maintenanceEquipmentCount">0</span></h3>
                <p>Equipment in Maintenance</p>
            </div>
            <div class="card dashboard-card revenue-card">
                <h3><span id="totalRevenueCount">0</span> BDT</h3>
                <p>Total Revenue</p>
            </div>
        </section>
    </div>
    <script src="js/main.js"></script>
    <script src="js/dashboard.js"></script>
</body>
</html>