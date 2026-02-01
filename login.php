<?php
    include('db.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Homepage</title>
</head>

<body>
    <?php include('navbar.php') ?>

    <?php
        if(isset($_POST['submit'])){
            $username = $_POST['username'];
            $password = $_POST['password'];
            $user = $conn -> prepare("SELECT * FROM users WHERE username=?");
            $user -> bind_param('s',$username);
            $user -> execute();
            $result = $user->get_result();
            $user = $result -> fetch_assoc();

            if($user && password_verify($password,$user['password'])){
                $_SESSION['username'] = $user['username']; 
		echo "Login successfully";
            }
            else{
                echo "Invalid username or password";
            }
        }
    ?>
    <div class="container">
	
                    <form action="" method="post" enctype = "multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input class="form-control" type="text" name="username">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input class="form-control" type="password" name="password">
                        </div>
          
                        <button class="btn btn-success" name="submit">Login</button>
                    </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</html>
</body>