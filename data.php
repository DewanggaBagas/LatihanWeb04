<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "web_visitor";

$conn = new mysqli($host, $user, $pass, $db);

$result = $conn->query("SELECT bulan, nilai FROM grafik_data ORDER BY bulan");

$xValues = [];
$yValues = [];

while ($row = $result->fetch_assoc()) {
  $xValues[] = $row['bulan'];
  $yValues[] = $row['nilai'];
}

echo json_encode(['x' => $xValues, 'y' => $yValues]);
?>
