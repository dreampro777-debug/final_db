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
		if(isset($_GET['id']));
		$id = $_GET['id'];

		$products = $conn -> query("SELECT * FROM products WHERE id = $id");
		$product = $products->fetch_assoc();
	?>
	<?php
		$media = "uploads/";
		if(!is_dir($media)) mkdir($media);

		if(isset($_POST['submit'])){
			$id = $_POST['id'];
			$title = $_POST['title'];
			$price = $_POST['price'];
			$image = $_POST['old_image'];
			if(isset($_FILES['image']) && $_FILES['image']['name'] != '') {
				$image = time()."_".basename($_FILES['image']['name']);
				move_uploaded_file($_FILE['image']['tmp_name']. $media.$image);
			}
			$description = $_POST['description'];
			$conn -> query("UPDATE products SET title='$title', price='$price',image='$image',description='$description' WHERE id=$id");
			header("location:product.php");
		}
	?>

    <div class="container">
        <form method="post" enctype="mulitpart/form-data" style="max-width: 500px; border:2px solid black; border-radius:5px; margin: 100px auto;">
		<input type ="hidden" name="id" value="<?php echo $product['id']?>">
		<input type = "hidden" name = "old_image" value = "<?php echo $product['image']?>">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input class="form-control" name = "title" type="text" value="<?php echo $product['title']?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input class="form-control" name = "price" type="text"value="<?php echo $product['price']?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Image</label>
                <input class="form-control" name = "image" type="file">
            </div>
            <div class="mb-3">
                <label class="form-label">Description:</label>
                <textarea class="form-control"name ="description"><?php echo $product['description']?></textarea>
            </div>
            <button class="btn btn-success" name="submit">Save Product</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</html>
</body>