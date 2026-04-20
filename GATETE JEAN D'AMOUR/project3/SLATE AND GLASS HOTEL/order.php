<?php
include 'db.php';

$selectedItem = isset($_GET['item']) ? ucfirst($_GET['item']) : '';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $menu = $_POST['menu'];
    $address = $_POST['address'];
    $date = $_POST['date'];
    
    $conn->query("INSERT INTO orders(name,email,phone,menu,address,date)
    VALUES('$name','$email','$phone','$menu','$address','$date')");
    echo "<h2 style='color:green; text-align:center;'>Order Successful! Thank you for your order.</h2>";
    echo "<p style='text-align:center;'><a href='index.html'>Back to Home</a></p>";
} else {
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Place Your Order</h2>

<form action="order.php" method="POST">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Phone" required>
<select name="menu" required>
<option value="">Select Item</option>
<option value="Class Drinks" <?php if($selectedItem == 'Class Drinks') echo 'selected'; ?>>Class Drinks</option>
<option value="Brochettes" <?php if($selectedItem == 'Brochettes') echo 'selected'; ?>>Brochettes</option>
<option value="Self Service buffet" <?php if($selectedItem == 'Self Service buffet') echo 'selected'; ?>>Self Service buffet</option>
<option value="Burger" <?php if($selectedItem == 'Burger') echo 'selected'; ?>>Burger</option>
<option value="Chicken" <?php if($selectedItem == 'Chicken') echo 'selected'; ?>>Chicken</option>
<option value="VIP buffet" <?php if($selectedItem == 'VIP buffet') echo 'selected'; ?>>VIP buffet</option>
<option value="Hot coffee" <?php if($selectedItem == 'Hot coffee') echo 'selected'; ?>>Hot coffee</option>
<option value="Grilled fish" <?php if($selectedItem == 'Grilled fish') echo 'selected'; ?>>Grilled fish</option>
<option value="Fresh Juice" <?php if($selectedItem == 'Fruit Juice') echo 'selected'; ?>>Fruit Juice</option>
<option value="Fried Potatoes" <?php if($selectedItem == 'Fried Potatoes') echo 'selected'; ?>>Fried Potatoes</option>
<option value="Fruits" <?php if($selectedItem == 'Fruits') echo 'selected'; ?>>Fruits</option>
<option value="Pilau Rice" <?php if($selectedItem == 'Pilau Rice') echo 'selected'; ?>>Pilau Rice</option>
<option value="Pizza" <?php if($selectedItem == 'Pizza') echo 'selected'; ?>>Pizza</option>
</select>
<input type="text" name="address" placeholder="Address" required>
<input type="date" name="date" required>
<button type="submit">Place Order</button>
</form>

</body>
</html>
<?php
}
?>