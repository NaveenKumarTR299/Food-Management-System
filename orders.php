<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<style>
.manage-container {
    padding: 20px;
    margin-left: 260px;
}

h2 {
    margin-bottom: 20px;
    color: #2d3436;
}

/* TABLE DESIGN */
.user-table {
    width: 98%;
    border-collapse: collapse;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.user-table th {
    background: #1e272e;
    color: white;
    padding: 12px;
    font-size: 16px;
}

.user-table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

/* STATUS BADGE */
.badge-active {
    background: #27ae60;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 14px;
}

.badge-inactive {
    background: #e74c3c;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 14px;
}

/* DELETE BUTTON */
.btn-delete {
    background: #e74c3c;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
}

.btn-delete:hover {
    background: #ff6b6b;
}
</style>

<div class="manage-container">

<h2>👥 Manage Users</h2>

<?php
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<table class="user-table">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Role</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($u = mysqli_fetch_assoc($users)) { ?>

<tr>
    <td><?= $u['id'] ?></td>
    <td><?= $u['name'] ?></td>
    <td><?= $u['email'] ?></td>
    <td><?= $u['phone'] ?></td>
    <td><?= $u['role'] ?></td>

    <td>
        <?php if($u['status'] == "Active") { ?>
            <span class="badge-active">Active</span>
        <?php } else { ?>
            <span class="badge-inactive">Inactive</span>
        <?php } ?>
    </td>

    <td>
        <a class="btn-delete" 
           href="delete_user.php?id=<?= $u['id'] ?>"
           onclick="return confirm('Delete this user?');">
           Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>

<?php include 'footer.php'; ?>
