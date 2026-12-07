<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$con=mysqli_connect("localhost","root","","myhmsdb");
require_once __DIR__ . '/include/password_auth.php';
if(isset($_POST['adsub'])){
	$username=trim($_POST['username1']);
	$password=$_POST['password2'];
	$stmt = $con->prepare('SELECT username, password FROM admintb WHERE username = ? LIMIT 1');
	$stmt->bind_param('s', $username);
	$stmt->execute();
	$result = $stmt->get_result();
	$row = $result ? $result->fetch_assoc() : null;
	$stmt->close();
	if($row && verify_and_upgrade_password($con, 'admintb', 'username', $row['username'], $row['password'], $password))
	{
		session_regenerate_id(true);
		$_SESSION['username']=$row['username'];
		$_SESSION['role']='admin';
		header("Location:admin-panel1.php");
		exit;
	}
	else
		// header("Location:error2.php");
		echo("<script>alert('Invalid Username or Password. Try Again!');
          window.location.href = 'index.php';</script>");
}
if(isset($_POST['update_data']))
{
	$contact=$_POST['contact'];
	$status=$_POST['status'];
	$query="update appointmenttb set payment='$status' where contact='$contact';";
	$result=mysqli_query($con,$query);
	if($result)
		header("Location:updated.php");
}




function display_docs()
{
	global $con;
	$query="select * from doctb";
	$result=mysqli_query($con,$query);
	while($row=mysqli_fetch_array($result))
	{
		$name=$row['name'];
		# echo'<option value="" disabled selected>Select Doctor</option>';
		echo '<option value="'.$name.'">'.$name.'</option>';
	}
}

