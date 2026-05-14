<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php include __DIR__ . "/includes/header.php"; ?>

<div class="banner">
    <h1>Find Your Perfect PG</h1>
    <form action="property_list.php" method="GET">
        <input type="text" name="city" placeholder="Enter city">
        <button type="submit">Search</button>
    </form>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>