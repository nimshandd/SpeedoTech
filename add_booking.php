<?php include 'includes/header.php'; ?>
<h2>Add Booking</h2>
<form method="post" action="add_booking.php">
    <label>Customer Name<br><input type="text" name="customer" required></label><br><br>
    <label>Service<br><input type="text" name="service"></label><br><br>
    <button type="submit">Save</button>
</form>
<?php include 'includes/footer.php'; ?>
