<?php include "db.php"; ?>

<h2>Add Schedule</h2>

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

    <input type="time" name="departure_time" required><br><br>
    <input type="time" name="arrival_time" required><br><br>

    <button type="submit" name="save">Add Schedule</button>
</form>

<?php
if (isset($_POST['save'])) {
    $route = $_POST['route_id'];
    $dep = $_POST['departure_time'];
    $arr = $_POST['arrival_time'];

    $sql = "INSERT INTO schedules(route_id, departure_time, arrival_time)
            VALUES('$route', '$dep', '$arr')";

    if (mysqli_query($conn, $sql)) {
        echo "Schedule Added!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
