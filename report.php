<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Savor Foods - End of Day Sales Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Savor Foods - End of Day Sales Report</h1>
    <table class="table table-dark">
        <thead>
            <tr>
                <th>Food Item</th>
                <th>Quantity Sold</th>
            </tr>
        </thead>
        <tbody>
<?php
$dailySales = ["Chicken Pulao" => 450, "Zinger Burger" => 200, "Fries" => 150];

foreach ($dailySales as $item => $quantity) {
    echo "<tr>";
    echo "<td>" . $item . "</td>";
    echo "<td>" . $quantity . "</td>";
    echo "</tr>";
}
?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
