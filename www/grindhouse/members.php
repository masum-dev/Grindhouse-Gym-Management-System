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
            <h1>Member Management</h1>
            <button id="addMemberBtn" class="btn">Add New Member</button>
        </header>
        <section class="table-container card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Plan</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="membersTableBody">
                    </tbody>
            </table>
        </section>
        <div id="memberModal" class="modal">
            <div class="modal-content">
                <span class="close-btn" onclick="hideModal('memberModal')">&times;</span>
                <h2>Add/Edit Member</h2>
                <form id="memberForm">
                    <input type="hidden" id="memberId">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone">
                    </div>
                    <div class="form-group">
                        <label for="dob">Date of Birth</label>
                        <input type="date" id="dob">
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="plan_id">Plan</label>
                        <select id="plan_id">
                            </select>
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address"></textarea>
                    </div>
                    <button type="submit" class="btn">Save Member</button>
                </form>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
    <script src="js/members.js"></script>
</body>
</html>