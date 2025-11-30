<?php include('header.php'); ?>

<div class="dashboard-container">
    <h2>Edit Dish</h2>

    <form method="post" action="../controller/dishes.php?action=update">

        <input type="hidden" name="dishID" value="<?php echo $dish['dishID']; ?>">

        <label>Dish Name:</label><br>
        <input type="text" name="dishName" 
               value="<?php echo htmlspecialchars($dish['dishName']); ?>"
               required><br><br>

        <label>Price:</label><br>
        <input type="number" step="0.01" name="price"
               value="<?php echo $dish['price']; ?>"
               required><br><br>

        <button class="button" type="submit">Save Changes</button>
        <a class="button" href="../controller/dishes.php?action=list">Cancel</a>
    </form>
</div>

<?php include('footer.php'); ?>
