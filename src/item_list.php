<?php
include 'db.php';

$result = $conn->query("SELECT * FROM items");

echo "<h2>Items List</h2>";
echo "<a href='item_create.php'>Add New Item</a><br><br>";

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Actions</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['name']}</td>";
    echo "<td>{$row['description']}</td>";
    echo "<td>{$row['price']}</td>";
    echo "<td>
            <a href='item_edit.php?id={$row['id']}'>Edit</a> | 
            <a href='item_delete.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
          </td>";
    echo "</tr>";
}

echo "</table>";
?>
