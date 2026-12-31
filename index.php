<?php
require 'connect.php';
$error = "";
$hotelName = '';
$price = '';
$cityID = '';
try{
	if ($_SERVER['REQUEST_METHOD'] === 'POST'){
		$hotelName = trim($_POST['hotel_name']  ?? '');
		$price = trim($_POST['price'] ?? '');
		$cityID = trim($_POST['city'] ?? '');
		if($hotelName == '' || mb_strlen($hotelName<2)){
			$error = 'Hotel Name must be between greater than 2';
		}else if($price == '' || !is_numeric($price) || $price<=0){
			$error = 'Price must be numeric and greater than 0';
		}else if($cityID == '' || !is_numeric($cityID) || $cityID<=0 || $cityID>5){
			$error = 'City Id must be from 1 to 5 and numeric';
		}else{
			$stmt = $pdo->prepare("INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (?,?,?)");
			$stmt->execute([$hotelName,$price,$cityID]);
			header('Location: index.php');
			exit();
		}
	}

	$sql = $pdo->prepare("SELECT * FROM exam_hotels
		                  INNER JOIN exam_cities ON exam_hotels.city_id = exam_cities.city_id");
	$sql->execute();
	$results = $sql->fetchAll();
}
catch(PDOException $e){
	echo "Error";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<section>
		<h1>Hotels</h1>
		<?php if($error) :?>
		<p><?= htmlspecialchars($error) ?></p>
	<?php endif; ?>
		<form method="post">
  <label for="hotel_name">Hotel name:</label><br>
  <input type="text" id="hotel_name" name="hotel_name" value="<?= htmlspecialchars($hotelName) ?>"><br>
  <label for="price">Price:</label><br>
  <input type="number" id="price" name="price" value="<?= htmlspecialchars($price) ?>"><br>
   <label for="city">City ID:</label><br>
  <input type="number" id="city" name="city" value="<?= htmlspecialchars($cityID) ?>"><br><br>
  <input type="submit" value="Add Hotel">
</form>  <br> <br>


<table border="1">
  <tr>
    <th>Hotel Name</th>
    <th>Price</th>
    <th>City Name</th>
  </tr>

 <?php foreach ($results as $result): ?>
                <tr>
                    <td><?= htmlspecialchars($result['hotel_name']) ?></td>
                    <td><?= htmlspecialchars($result['price']) ?></td>
                    <td><?= htmlspecialchars($result['city_name']) ?></td>
   <?php endforeach; ?>
</table>


	</section>
</body>
</html>

