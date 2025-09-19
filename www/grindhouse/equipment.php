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
        <header class="page-header">
            <h1>Equipment Management</h1>
            <button id="addEquipmentBtn" class="btn">Add New Equipment</button>
        </header>
        <section class="table-container card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Purchase Date</th>
                        <th>Cost (BDT)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="equipmentTableBody">
                    </tbody>
            </table>
        </section>
        <div id="equipmentModal" class="modal">
            <div class="modal-content">
                <span class="close-btn" onclick="hideModal('equipmentModal')">&times;</span>
                <h2>Add/Edit Equipment</h2>
                <form id="equipmentForm">
                    <input type="hidden" id="equipmentId">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status">
                            <option value="Active">Active</option>
                            <option value="Maintenance">Maintenance</option>
                            <option value="Out of Order">Out of Order</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="warranty">Warranty</label>
                        <input type="text" id="warranty">
                    </div>
                    <div class="form-group">
                        <label for="purchase_date">Purchase Date</label>
                        <input type="date" id="purchase_date">
                    </div>
                    <div class="form-group">
                        <label for="cost">Cost (BDT)</label>
                        <input type="number" step="0.01" id="cost">
                    </div>
                    <button type="submit" class="btn">Save Equipment</button>
                </form>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
    <script src="js/equipment.js"></script>
</body>
</html>