<?php
include("conn.php");

$id = $_GET['id'];

$get_data = mysqli_query($conn, "SELECT * FROM user where id=$id");
$data = mysqli_fetch_assoc($get_data);


if (isset($_POST['update'])) {
    $username = $_POST ['username'];
    $name = $_POST ['name'];
    $email = $_POST ['email'];

    $query = mysqli_query($conn, "UPDATE user SET username = '$username', name = '$name', email = '$email' where id=$id");
    if($query){
        header('location: read.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPDATE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class ="conteiner mt-5">
        <div class ="card">

            <div class="card-header bg-primary d-flex justify-content-between alingn-items-center">
                <h5 class= "nb- text-white"> Update user</h5>

                <a href="read.php">
                    <button class ="btn  btn-success">
                        Kembali
                    </button>
                </a>
                    
            </div>

            <div class="card-body">

                <form action="" method="post">

                    <div class="mt-3">
                        <label for="username" class ="form-label">username:</label>
                        <input type="text" class ="form-control" type ="text" name="username" value ='<?= $data['username']?>' class="form-control" required>

                    <div class="mt-3">
                        <label for="name" class ="form-label">nama:</label>
                        <input type="text" class ="form-control" type ="text" name="name"  value ='<?= $data['name']?>' class="form-control" required>
                    </div>

                    <div class="mt-3">
                        <label for="email" class ="form-label">email:</label>
                        <input type="text" class ="form-control" type ="text" name="email" value ='<?= $data['email']?>' class="form-control" required>
                    </div>

                    <div class=nb-3>
                        <button type="submit" class="btn btn-primary mt-3" name="update">UPDATE</button>

                    </div>
                    
                </form>
                
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</body>
</html>