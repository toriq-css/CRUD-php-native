<?php
include("conn.php");

$search = $_GET['search']??'';

$safesearch = mysqli_escape_string($conn, $search);

if ($search){
    $query = mysqli_query($conn, "SELECT * FROM user WHERE username LIKE '%{$safesearch}%' OR name LIKE '%{$safesearch}%' OR email LIKE '%{$safesearch}%'");
}else {
    $query = mysqli_query($conn, "SELECT * FROM user");
}

$no = 1;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read - belajar crud php</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class ="conteiner mt-5">
        <div class ="card">

            <div class="card-header bg-primary d-flex justify-content-between alingn-items-center">
                <h5 class= "nb-0 text-white"> Daftar user</h5>

                <a href="create.php">
                <button class ="btn  btn-success">
                    Buat user
                </button>
                </a>

            </div>

            <div class="card-body">

                <form action="" method="get">
                    <div class = "input-group">
                    <input type="text" name="search" id ="search" placeholder = "search..." class= "form-control" value ="<?=htmlspecialchars($search)?>">

                    <button type= "submit" class="btn btn-primary">Search</button>

                    <a href="read.php" class = "btn btn-secondary">Reset</a>
                    </div>
                </form>
                <table class ="table table-boardered">
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Aksi</th>

                        <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                    </tr>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['username'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td class="d-flex gap-3">
                            <a href="ubah.php?id=<?= $row['id']?>">
                                <button class="btn btn-primary">UPDATE</button>
                            </a>

                            <form action="delete.php" method="post" onsubmit="return confirm('yakin  ingin hapus')">

                                <input type="hidden" name="id" VALUE="<?= $row['id'] ?>">
                                
                                <button type="submit" class= "btn btn-danger">DELETE</button>
                            </form>
                        </td>
                    </tr>

                    <?php }?>
                </table>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</body>
</html>