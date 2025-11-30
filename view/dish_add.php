<?php include('header.php'); ?>

<div class="dashboard-container">
    <h2>Add New Dish</h2>

    <form method="post" action="../controller/dishes.php?action=add">
        <label>Dish Name:</label><br>
        <input type="text" name="dishName" required><br><br>

        <label>Price:</label><br>
        <input type="number" name="price" step="0.01" required><br><br>

        <button class="button" type="submit">Add Dish</button>
        <a class="button" href="../controller/dishes.php?action=list">Cancel</a>
    </form>
</div>

<?php include('footer.php'); ?>
