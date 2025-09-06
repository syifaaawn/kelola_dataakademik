<?php
$servername = "localhost"; // Update this with your database host
$username = "root";      // Your database username
$password = "";          // Your database password
$database = "mahasiswa";  // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set headers for Excel file
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=mhs_data.csv");

$output = fopen("php://output", "w");

// Write the header row
fputcsv($output, ["namaMhs", "NIPD", "tanggalLahir", "Alamat"]);

// Fetch data from the table
$sql = "SELECT namaMhs, NIPD, tanggalLahir, Alamat FROM mhs";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}

fclose($output);
$conn->close();
exit();
?>
