<?php
require "connect.php";

// Insert movie
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $hotel_name = $_POST['hotel_name'];
    $price = $_POST['price'];
    $city_id = $_POST['city_id'];

     $stmt = $pdo->prepare(
        "INSERT INTO exam_hotels (hotel_id ,hotel_name, price, city_id)
         VALUES (:hotel_name,:hotel_name, :price, :city_id)"
    );

  
    $stmt->execute();

    header("Location: index.php");
    exit;
}
$stmt = $pdo->query("SELECT * FROM exam_cities");
$city_id = $stmt->fetchAll();


$stmt = $pdo->query(
    "SELECT city_id.*, exam_hotels.hotelName
     FROM city_id
     JOIN exam_hotels
     ON city_id.hotelID = exam_hotels.hotelID"
);
$city_id = $stmt->fetchAll();
?>

    <!DOCTYPE html>
<html>
<head>
    <title>Hotels</title>
</head>
<body>

<h1>Hotels</h1>


<form action="" method="POST">

    <label>hotel_name:</label><br>
    <input type="text" name="hotel_name" required><br>

    <label>price:</label><br>
    <input type="number" name="price" required><br>

    <label>city_id:</label><br>
        <input type="number" name="city_id" required><br>

    <select name="hotel_name" required>

        <?php foreach ($hotels as $hotel) { ?>

            <option value="<?php echo $hotel['hotelID']; ?>">
                <?php echo htmlspecialchars($hotel['hotel_name']); ?>
            </option>

        <?php } ?>
</select><br>

    <button type="submit">Submit</button>

</form>


<h2>Hotel  List</h2>

<table border="1">

    <tr>
        <th>name</th>
        <th>price</th>
        <th>city_name</th>
        
    </tr>

    <?php foreach ($citys as $city) { ?>

    <tr>

        <td><?php echo htmlspecialchars($hotel['hotelID']); ?></td>

        <td><?php echo htmlspecialchars($hotel['hotel_name']); ?></td>

        <td><?php echo htmlspecialchars($hotel['price']); ?></td>

        <td><?php echo htmlspecialchars($hotel['city_id']); ?></td>

    </tr>

    <?php } ?>

</table>

</body>
</html>
  




    