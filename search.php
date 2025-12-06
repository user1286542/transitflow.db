<?php include "db.php"; ?>

<form method="GET">
    <input type="text" name="from" placeholder="Origin">
    <input type="text" name="to" placeholder="Destination">
    <button type="submit">Search</button>
</form>

<?php
if (isset($_GET['from'])) {
    $from = $_GET['from'];
    $to = $_GET['to'];

    $sql = "SELECT * FROM routes WHERE origin='$from' AND destination='$to'";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        echo "Route Found: " . $row['route_name'] . "<br>";
    }
}
?>
