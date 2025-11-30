<?php
include('header.php');
?>

<h1>Admin Dashboard</h1>

<p>Welcome, <?php echo $_SESSION['staffName']; ?>!</p>

<p><a href="../controller/login.php?action=logout">Logout</a></p>

<h2>Menu</h2>

<ul>
    <li><a href="../controller/admin.php?action=staff_list">Manage Staff</a></li>
    <li><a href="../controller/admin.php?action=booking_list">View All Bookings</a></li>
    <li><a href="../controller/dishes.php?action=list">Manage Dishes</a></li>
    <li><a href="../controller/reports.php?action=view">Reports</a></li>
</ul>

<?php
include('footer.php');
?>
