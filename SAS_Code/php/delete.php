<?php
// database connection
$connection = @mysqli_connect('localhost', 'root', '', 'phpclass');

// check for primary id of the record-set in url
if(isset($_GET['id'])){

	// retrieve id from url
	$id = (int)$_GET['id'];

	// sql delete query
	$query = "DELETE FROM students WHERE id =" . $id;
}else{
	$_SESSION['error'] = 'User data couldn\'t be deleted';
	header('Location: index.php');
}

//query execution
$result = mysqli_query($connection,$query);

//display message to user 
if($result){
	$_SESSION['success'] = 'User data deleted successfully';
	header('Location: index.php');
}else{
	$_SESSION['error'] = 'User data couldn\'t be deleted';
	header('Location: index.php');
}	