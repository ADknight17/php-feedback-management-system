<?php
include "config.php";

$error="";

if(isset($_POST['submit']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$message=$_POST['message'];

if(empty($name) || empty($email) || empty($message))
{
$error="All fields are required";
}
else if(!filter_var($email,FILTER_VALIDATE_EMAIL))
{
$error="Invalid email format";
}
else
{
$sql="INSERT INTO feedback(name,email,message)
VALUES('$name','$email','$message')";

$conn->query($sql);
}
}

$sql="SELECT * FROM feedback";
$result=$conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
<title>Feedback Form</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Feedback Form</h2>

<form method="POST">

<input type="text" name="name" placeholder="Enter Name">

<input type="email" name="email" placeholder="Enter Email">

<textarea name="message" placeholder="Enter Feedback"></textarea>

<button name="submit">Submit</button>

</form>

<p><?php echo $error ?></p>

<h3>Feedback Records</h3>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Message</th>
<th>Action</th>
</tr>

<?php

if($result->num_rows>0)
{
while($row=$result->fetch_assoc())
{
echo "<tr>";
echo "<td>".$row['id']."</td>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['email']."</td>";
echo "<td>".$row['message']."</td>";
echo "<td><a href='delete.php?id=".$row['id']."'>Delete</a></td>";
echo "</tr>";
}
}

?>

</table>

</body>
</html>