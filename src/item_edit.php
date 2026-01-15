<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM items WHERE id=$id");
$item = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("UPDATE items SET name=?, description=?, price=? WHERE id=?");
    $stmt->bind_param("ssdi", $name, $description, $price, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}
?>

<form method="post">
    Name: <input type="text" name="name" value="<?php echo $item['name']; ?>" required><br>
    Description: <textarea name="description"><?php echo $item['description']; ?></textarea><br>
    Price: <input type="number" step="0.01" name="price" value="<?php echo $item['price']; ?>"><br>
    <button type="submit">Update Item</button>
</form>
