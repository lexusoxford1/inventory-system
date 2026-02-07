<?php
// Establish a connection to the database
$conn = mysqli_connect("localhost", "root", "Xdkeith-1234", "inventory_system");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Drop the columns (run only once)
$sql = "ALTER TABLE products
DROP COLUMN buying_price,
DROP COLUMN selling_price;";

if (mysqli_query($conn, $sql)) {
    echo "Columns dropped successfully";
} else {
    echo "Error dropping columns: " . mysqli_error($conn);
}

// Define the variables
$p_name = "Product Name";
$p_qty = 10;
$p_types = "Product Type";
$p_expiry = "2024-12-31";
$p_cat = 1;
$media_id = 1;
$date = date("Y-m-d");

// Insert data into the "products" table
$query  = "INSERT INTO products (";
$query .= " name,quantity,types,expiry_date,categorie_id,media_id,date";
$query .= ") VALUES (";
$query .= " '{$p_name}', '{$p_qty}', '{$p_types}', '{$p_expiry}', '{$p_cat}', '{$media_id}', '{$date}'";
$query .= ")";
$query .= " ON DUPLICATE KEY UPDATE name='{$p_name}'";

if (mysqli_query($conn, $query)) {
    echo "Data inserted successfully";
} else {
    echo "Error inserting data: " . mysqli_error($conn);
}

// Close the connection
mysqli_close($conn);
?>