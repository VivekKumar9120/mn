<?php
include "includes/db_connect.php"; // database connect

$id = $_GET['id']; // URL से id लेना
?>
<h3>All Reviews</h3>

<?php
$query = "SELECT * FROM reviews WHERE property_id=$id";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)) {
?>
    <div>
        <p>Rating: ⭐ <?php echo $row['rating']; ?></p>
        <p><?php echo $row['comment']; ?></p>
    </div>
<?php } ?>