<?php include('header.php'); ?>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h2>Dish Management</h2>
        <a class="button" href="../controller/dishes.php?action=add_form">➕ Add New Dish</a>
    </div>

    <?php if (empty($dishes)): ?>
        <p class="empty-msg">No dishes available.</p>
    <?php else: ?>
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Dish Name</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($dishes as $d): ?>
                <tr>
                    <td><?php echo $d['dishID']; ?></td>
                    <td><?php echo htmlspecialchars($d['dishName']); ?></td>
                    <td>$<?php echo number_format($d['price'], 2); ?></td>

                    <td>
                        <a class="action-btn btn-edit" 
                           href="../controller/dishes.php?action=edit_form&dishID=<?php echo $d['dishID']; ?>">
                           Edit
                        </a>

                        <a class="action-btn btn-cancel"
                           href="../controller/dishes.php?action=delete&dishID=<?php echo $d['dishID']; ?>"
                           onclick="return confirm('Delete this dish?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>

<?php include('footer.php'); ?>
