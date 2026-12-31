<?php
require 'connect.php';

$sql = "SELECT h.hotel_name, h.price, c.city_name 
		FROM exam_hotels h
		INNER JOIN exam_cities c ON h.city_id=c.city_id;";
$stmt = $pdo->query($sql)-> fetchall(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="style.css">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hotels</title>
</head>
<body>
	<h1>Hotels</h1>
	<p> Add your hotel below </p>
	<form method="POST" action="add.php">
		<b>hotel_name: </b><input type="text" name="hotel_name" required><br><br>
		<b>price: </b><input type="integer" name="price"><br><br>
		<b>city_id: </b><input type="number" name="city_id" required min='1' max='5'>
		<button>Submit</button>
	</form>
	<br><br>
	<div class="centre">
	  <table>
	    <tr>
	      <th>Hotel Name </th>
	      <th> Price </th>
	      <th> City Name </th>
	    </tr>
	    <?php foreach ($stmt as $row): ?>
	    <tr>
	      <td><?= htmlspecialchars($row['hotel_name']) ?></td>
	      <td><?= htmlspecialchars($row['price']) ?></td>
	      <td><?= htmlspecialchars($row['city_name']) ?></td>
	    </tr>
	    <?php endforeach; ?>
	  </table>
</div>
</body>
</html>
