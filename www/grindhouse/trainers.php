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
            <h1>Trainer Management</h1>
            <button id="addTrainerBtn" class="btn">Add New Trainer</button>
        </header>
        <section class="table-container card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Experience</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="trainersTableBody">
                    </tbody>
            </table>
        </section>
        <div id="trainerModal" class="modal">
            <div class="modal-content">
                <span class="close-btn" onclick="hideModal('trainerModal')">&times;</span>
                <h2>Add/Edit Trainer</h2>
                <form id="trainerForm">
                    <input type="hidden" id="trainerId">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="contact">Contact</label>
                        <input type="text" id="contact">
                    </div>
                    <div class="form-group">
                        <label for="specialization">Specialization</label>
                        <input type="text" id="specialization">
                    </div>
                    <div class="form-group">
                        <label for="experience">Experience (Years)</label>
                        <input type="number" id="experience">
                    </div>
                    <div class="form-group">
                        <label for="salary">Salary (BDT)</label>
                        <input type="number" step="0.01" id="salary">
                    </div>
                    <div class="form-group">
                        <label for="certifications">Certifications</label>
                        <textarea id="certifications"></textarea>
                    </div>
                    <button type="submit" class="btn">Save Trainer</button>
                </form>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
    <script src="js/trainers.js"></script>
</body>
</html>