<?php include('header.php'); ?>

<style>
.report-box {
    background: white;
    padding: 25px;
    border-radius: 10px;
    max-width: 1100px;
    margin: auto;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.report-section {
    margin-top: 35px;
}

.report-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.report-table th {
    background: #222;
    color: white;
    padding: 10px;
}

.report-table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

.chart-container {
    width: 100%;
    margin-top: 20px;
}
</style>

<div class="report-box">
    <h1>Reports & Analytics</h1>

    <div class="report-section">
        <h2>Summary</h2>
        <p><b>Total Bookings:</b> <?= $totalBookings ?></p>
        <p><b>Total Revenue:</b> $<?= number_format($revenue, 2) ?></p>
    </div>

    <div class="report-section">
        <h2>Bookings by Month</h2>

        <table class="report-table">
            <tr>
                <th>Month</th>
                <th>Bookings</th>
            </tr>

            <?php foreach ($bookingsMonthly as $m): ?>
            <tr>
                <td><?= $m['month'] ?></td>
                <td><?= $m['count'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div class="chart-container">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>


    <div class="report-section">
        <h2>Top 5 Most Popular Dishes</h2>

        <table class="report-table">
            <tr>
                <th>Dish</th>
                <th>Total Ordered</th>
            </tr>

            <?php foreach ($popularDishes as $d): ?>
            <tr>
                <td><?= htmlspecialchars($d['dishName']) ?></td>
                <td><?= $d['totalOrdered'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>


        <div class="chart-container">
            <canvas id="dishesChart"></canvas>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const monthlyLabels = <?= json_encode(array_column($bookingsMonthly, 'month')) ?>;
const monthlyData = <?= json_encode(array_column($bookingsMonthly, 'count')) ?>;

new Chart(document.getElementById('monthlyChart'), {
    type: 'line',
    data: {
        labels: monthlyLabels,
        datasets: [{
            label: 'Bookings',
            data: monthlyData,
            borderColor: '#8B1E22',
            backgroundColor: 'rgba(139, 30, 34, 0.2)',
            borderWidth: 2,
            tension: 0.3
        }]
    }
});


const dishLabels = <?= json_encode(array_column($popularDishes, 'dishName')) ?>;
const dishData = <?= json_encode(array_column($popularDishes, 'totalOrdered')) ?>;

new Chart(document.getElementById('dishesChart'), {
    type: 'bar',
    data: {
        labels: dishLabels,
        datasets: [{
            label: 'Ordered',
            data: dishData,
            backgroundColor: '#1a73e8',
            borderColor: '#0f4db3',
            borderWidth: 1
        }]
    }
});
</script>

<?php include('footer.php'); ?>
