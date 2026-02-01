<?php
    include('db.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Product</title>
</head>

<body>
    <?php include('navbar.php') ?>
    <?php
        $media = 'uploads/';
        if(!is_dir($media)) mkdir($media);

        if(isset($_POST['submit'])){
            $title = $_POST['title'];
            $price = $_POST['price'];
            $image = null;
            if (isset($_FILES['image']['title'])){
                $image = time()."_".$basename($_FILES['image']['title']);
                move_uploaded_file($_FILES['image']['tmp_name'], $media.$image);
            };
            $description = $_POST['description'];
            $conn -> query("INSERT INTO products (title,price,image,description)  VALUES ('$title','$price','$image','$description')");
            header("location:product.php");
        }
    ?>

    <div class="container">
        <button class="btn btn-outline-success mb-5" data-bs-toggle="modal" data-bs-target="#createModal">Create Product</button>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Title</th>
                    <th scope="col">Price</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $counter = 1 ?>
                <?php
                    $products = $conn -> query("SELECT * FROM products");
                ?>
                <?php while($product = $products->fetch_assoc()):
                ?>
                <tr>
                    <th scope="row"><?php echo $counter ?></th>
                    <td><?php echo $product['title'] ?> </td>
                    <td><?php echo $product['price']?></td>
                    <td>
                        <a href="product_update.php?id=<?php echo $product['id']?>" class="btn btn-warning"> update </a>
                        <a href="product_delete.php?id=<?php echo $product['id']?>" class="btn btn-danger"> delete </a>
                    </td>
                </tr>
                <?php $counter++ ?>
                <?php endwhile;  ?>
                
            </tbody>
        </table>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="post" enctype = "multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input class="form-control" type="text" name="title">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price</label>
                            <input class="form-control" type="text" name="price">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input class="form-control" type="file" name="image">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description:</label>
                            <textarea class="form-control" name="description"></textarea>
                        </div>
                        <button class="btn btn-success" name="submit">Save Product</button>
                    </form>
                </div>
                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</html>
</body>