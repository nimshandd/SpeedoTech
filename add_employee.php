<?php include 'includes/header.php'; ?>
<h2>Add Employee</h2>
<form method="post" action="add_employee.php">
    <label>Name<br><input type="text" name="name" required></label><br><br>
    <label>Role<br><input type="text" name="role"></label><br><br>
    <button type="submit">Add</button>
</form>
<?php include 'includes/footer.php'; ?>
