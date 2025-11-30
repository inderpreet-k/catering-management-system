<?php
include('header.php');
?>
    <h1>Database Error</h1>
    <p>There was an issue connecting to the database.</p>
    <p><b>Error message:</b> <?php echo $error_message; ?></p>
<?php
include('footer.php');
?>