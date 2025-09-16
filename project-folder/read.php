<?php
include 'database.php';

$sql = "SELECT id, name, description, price FROM products";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table class='products-table'>";
    echo "<tr><th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Actions</th></tr>";
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td>" . $row["description"] . "</td>";
        echo "<td>$" . $row["price"] . "</td>";
        echo "<td>
                <a href='update_form.php?id=" . $row["id"] . "' class='action-btn edit-btn'>Edit</a>
                <a href='delete.php?id=" . $row["id"] . "' class='action-btn delete-btn' onclick='return confirm(\"Are you sure?\")'>Delete</a>
              </td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No products found";
}

$conn->close();
?>