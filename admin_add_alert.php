<?php include "db.php"; ?>

<h2>Add Alert</h2>

<form method="post">
    <select name="route_id" required>
        <option value="">Select Route</option>
        <?php
        $routes = mysqli_query($conn, "SELECT * FROM routes");
        while ($r = mysqli_fetch_assoc($routes)) {
            echo "<option value='".$r['route_id']."'>".$r['route_name']."</option>";
        }
        ?>
    </select><br><br>

    <textarea name="message" placeholder="Alert message" required></textarea><br><br>

    <button type="submit" name="save">Send Alert</button>
</form>

<?php
if (isset($_POST['save'])) {
    $route = $_POST['route_id'];
    $msg = $_POST['message'];

    $sql = "INSERT INTO alerts(route_id, message, date_created)
            VALUES('$route', '$msg', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "Alert Added!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
