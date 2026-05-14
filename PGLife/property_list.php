<?php
include "includes/db_connect.php";

$city = $_GET['city'];

$query = "SELECT * FROM properties WHERE city='$city'";
$result = mysqli_query($conn, $query);
?>

<h2>PGs in <?php echo $city; ?></h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
        <img src="<?php echo $row['image']; ?>" width="200">
        <h3><?php echo $row['name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>
        <a href="property_detail.php?id=<?php echo $row['id']; ?>">View</a>
    </div>
<?php } ?>