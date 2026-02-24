<?php
$conn = new mysqli("localhost", "root", "", "music_awards");
$result = $conn->query("SELECT * FROM nominees ORDER BY votes DESC");
?>

<h1>ADMIN DASHBOARD</h1>
<table border="1" cellpadding="10">
<tr>
<th>Name</th>
<th>Category</th>
<th>Total Votes</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['votes']; ?></td>
</tr>
<?php } ?>

</table>