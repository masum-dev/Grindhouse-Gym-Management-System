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
            <h1>Plans Management</h1>
            <button id="addPlanBtn" class="btn">Add New Plan</button>
        </header>
        <section class="table-container card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Duration (Months)</th>
                        <th>Price (BDT)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="plansTableBody">
                    </tbody>
            </table>
        </section>
        <div id="planModal" class="modal">
            <div class="modal-content">
                <span class="close-btn" onclick="hideModal('planModal')">&times;</span>
                <h2>Add/Edit Plan</h2>
                <form id="planForm">
                    <input type="hidden" id="planId">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="duration_months">Duration (Months)</label>
                        <input type="number" id="duration_months">
                    </div>
                    <div class="form-group">
                        <label for="price_bdt">Price (BDT)</label>
                        <input type="number" step="0.01" id="price_bdt">
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="btn">Save Plan</button>
                </form>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
    <script src="js/plans.js"></script>
</body>
</html>