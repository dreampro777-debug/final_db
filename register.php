<?php
    include('db.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charst="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Homepage</title>
</head>

<body>
    <?php include('navbar.php') ?>
	
    <?php
	if(isset($_POST['submit'])){
		$username = $_POST['username'];
		$password = password_hash($_POST['password'],PASSWORD_DEFAULT);  //to encrypt the password
		$user = $conn -> prepare("INSERT INTO users (username,password) VALUES (?,?)");
        $user -> bind_param('ss', $username, $password); // to prevent SQL injection

        if($user -> execute()){
            echo "Registered successfully!!";
        }
        else{
            echo "Register failed";
        }
	}
    ?>



    
    <div class="container">
	
                    <form action="" method="post" enctype = "multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input class="form-control" type="text" name="username" require>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input class="form-control" type="password" name="password" require>
                        </div>
          
                        <button class="btn btn-success" name="submit">Register</button>
                    </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</html>
</body>