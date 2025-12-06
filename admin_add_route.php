<?php include "db.php"; ?>

<form method="post">
    <input type="text" name="route_name" placeholder="Route Name">
    <input type="text" name="origin" placeholder="Origin">
    <input type="text" name="destination" placeholder="Destination">
    <button type="submit" name="save">Save</button>
</form>

<?php
if (isset($_POST['save'])) {
    $name = $_POST['route_name'];
    $origin = $_POST['origin'];
    $dest = $_POST['destination'];

    $sql = "INSERT INTO routes(route_name, origin, destination)
            VALUES ('$name', '$origin', '$dest')";
    
    if (mysqli_query($conn, $sql)) {
        echo "Route Added!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
