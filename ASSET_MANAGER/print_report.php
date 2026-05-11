<?php
include("../db.php");

$res = $conn->query("
    SELECT a.asset_name, COUNT(ar.id) as total
    FROM asset_requests ar
    JOIN assets a ON ar.asset_id = a.id
    GROUP BY ar.asset_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Print Report</title>

<style>
body{
    font-family:Arial;
    padding:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #000;
    padding:10px;
    text-align:center;
}

@media print{
    button{display:none;}
}
</style>
</head>

<body>

<h2>Asset Borrowing Report</h2>

<table>
<tr>
    <th>Asset</th>
    <th>Total Borrows</th>
</tr>

<?php while($row = $res->fetch_assoc()) { ?>

<tr>
    <td><?= $row['asset_name'] ?></td>
    <td><?= $row['total'] ?></td>
</tr>

<?php } ?>

</table>

<br>

<button onclick="window.print()">PRINT REPORT</button>

</body>
</html>