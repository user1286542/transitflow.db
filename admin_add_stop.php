<?php include "db.php"; ?>

<h2>Add Stop</h2>

<form method="post">
    <select name="route_id">
        <option value="">Select Route</option>
        <?php
        $routes = mysqli_query($conn, "SELECT * FROM routes");
        while ($r = mysqli_fetch_assoc($routes)) {
            echo "<option value='".$r['route_id']."'>".$r['route_name']."</option>";
        }
        ?>
    </select><br><br>

    <input type="text" name="stop_name" placeholder="Stop Name" required><br><br>

    <button type="submit" name="save">Add Stop</button>
</form>

<?php
if (isset($_POST['save'])) {
    $route_id = $_POST['route_id'];
    $stop_name = $_POST['stop_name'];

    $sql = "INSERT INTO stops(route_id, stop_name)
            VALUES('$route_id', '$stop_name')";

    if (mysqli_query($conn, $sql)) {
        echo "Stop Added!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
