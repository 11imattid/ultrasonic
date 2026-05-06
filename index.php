<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Security System</title>
    <meta http-equiv="refresh" content="2">
    <style>
        body { font-family: Arial; text-align: center; }
        table { margin: auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid black; }
    </style>
</head>
<body>

<h2>Real-Time Security Monitoring</h2>

<table>
<tr>
<th>ID</th>
<th>Distance (cm)</th>
<th>Zone</th>
<th>Time</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM readings ORDER BY id DESC");

while($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['distance']}</td>
            <td>{$row['zone']}</td>
            <td>{$row['time']}</td>
          </tr>";
}
?>

</table>

</body>
</html>