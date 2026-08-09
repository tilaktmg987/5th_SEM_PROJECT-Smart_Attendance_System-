<?php
    session_start();
    $connection = mysqli_connect('localhost', 'root', '', 'phpclass');

    if(isset($_POST['name']) && !empty($_POST['name'])){
        $name = $_POST['name'];
        $class = $_POST['class'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $roll_no = $_POST['roll_no'];
        $gender = $_POST['gender'];

        if(isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK){
            $fileTmpPath = $_FILES['photo']['tmp_name'];
            $fileName = time().$_FILES['photo']['name'];
            
            $uploadFileDir = './uploaded_files/';
            $dest_path = $uploadFileDir . $fileName;

            if(!move_uploaded_file($fileTmpPath, $dest_path)){
                $_SESSION['Error']= 'There was an error moving the uploaded file.';
                header('Location: index.php');
                exit();}
        }
        $photo = $fileName;
    
        $query = "INSERT INTO students (name, class, phone, address, roll_no, photo, gender) 
        VALUES ('$name', '$class', '$phone', '$address', '$roll_no','$photo', '$gender')";
        $result = mysqli_query($connection, $query);

        if($result){
            $_SESSION['SUCCESS']= 'form submitted successfully';
            header('Location: index.php');
            exit();

        }
        else{
            $_SESSION['Error']= 'form submission failed';
            header('Location: index.php');
            exit();
        }  

    }
    else{
        echo 'form submission failed';
        exit();
    }