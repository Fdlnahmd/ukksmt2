<?php
// include database connection file
include_once("config.php");

// Check if form is submitted for user update, then redirect to homepage after update
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $kategori     = $_POST['kategori'];
    $no_isbn      = $_POST['no_isbn'];
    $judul_buku   = $_POST['judul_buku'];
    $pengarang    = $_POST['pengarang'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $penerbit     = $_POST['penerbit'];
    header("Location: pinjambuku.php");

    echo "Data telah di update";

    // update user data
    $result = mysqli_query($mysqli, "UPDATE ukk_buku SET kategori='$kategori',no_isbn='$no_isbn',judul_buku='$judul_buku',pengarang='$pengarang',tahun_terbit='$tahun_terbit',penerbit='$penerbit' WHERE id=$id");

    // Redirect to homepage to display updated user in list
    header("Location: pinjambuku.php");
}
?>
<?php
// Display selected user data based on id
// Getting id from url
$id = $_GET['id'];

// Fetech user data based on id
$result = mysqli_query($mysqli, "SELECT * FROM ukk_buku WHERE id=$id ");

while ($user_data = mysqli_fetch_array($result)) {
 $kategori     = $user_data['kategori'];
 $no_isbn      = $user_data['no_isbn'];
 $judul_buku   = $user_data['judul_buku'];
 $pengarang    = $user_data['pengarang'];
 $tahun_terbit = $user_data['tahun_terbit'];
 $penerbit     = $user_data ['penerbit'];

}
?>
<html>
<center>

    <head>
        <link href="css/bootstrap.min.css" rel="stylesheet" />
        <script src="js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" />

        <link rel="stylesheet" href="font awesome/css/font-awesome.min.css" />

        <style>
            table {
                width: 50%;
            }

            td {
                padding: 25px 50px 5px 70px;
            }

            .form-control {
                box-sizing: border-box;
                width: 100%;
                padding: 10px;
                font-size: 11pt;
                margin-bottom: 20px;
            }

            .primary {
                background: #46de4b;
                color: white;
                font-size: 11pt;
                width: 100%;
                border: none;
                border-radius: 3px;
                padding: 10px 20px;
            }

            .links a {
                font-size: 30px;
                color: #3d535f;
                /*top right bottom left*/
                margin: 10px -10px 0px 20px;
            }

            .yt:hover {
                color: red;
            }

            .ig:hover {
                color: palevioletred;
            }
        </style>
    </head>

    <body>
        <nav class="navbar navbar-expand-lg bg-body-tertiary mb-3">
            <div class="container">
                <a class="navbar-brand" href="pinjambuku.php"><img src="buku.jpg" width="100" alt=""></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a href="add.php" type="button" class="btn btn-primary">
                                <i class="fa fa-plus"></i>
                                Tambah Data
                            </a>
                        </li>
                        &emsp;
                        <li class="nav-item">
                            <a href="edit.php" type="button" class="btn btn-success">
                                <i class="fa fa-pencil"></i> Edit Data
                            </a>
                        </li>
                        &emsp;
                        <li class="nav-item">
                            <a href="delete.php" type="button" class="btn btn-danger ">
                                <i class="fa fa-trash"></i> Delete Data
                            </a>
                        </li>
                        <div class="links">
                            <a href="https://www.instagram.com/smktelkomjakarta/"><i class="ig fab fa-instagram"></i></a>
                            <a href="https://www.youtube.com/@smktelkom.jakarta"><i class="yt fab fa-youtube"></i></a>
                        </div>
                    </ul>
                </div>
            </div>
        </nav>
        <img src="buku.jpg" width="100px" height="90px" alt="">
        <figure>
            <blockquote class="blockquote">
                <p> Update Data Buku </p>
            </blockquote>
        </figure>
        <div class="container">

            <form name="update_user" method="post" action="setting.php">
                <table border="2">
                    <tr>
                        <td>kategori</td>
                        <td>
                        <select name="kategori" id="kategori" class="form-control" required>
                                        <option value="">Kategori</option>
                                        <option value="Novel" <?php if ($kategori == 'Novel') {
                                                            echo "selected";
                                                        } ?>>Novel</option>
                                        <option value="Majalah" <?php if ($kategori == 'Majalah') {
                                                            echo "selected";
                                                        } ?>>Majalah</option>
                                        <option value="Komik" <?php if ($kategori == 'Komik') {
                                                            echo "selected";
                                                        } ?>>Komik</option>
                                    </select>
                        </td>
                    </tr>
                    <tr>
                        <td>NO ISBN</td>
                        <td><input type="text" name="no_isbn" class="form-control" value=<?php echo $no_isbn; ?>></td>
                    </tr>
                    <tr>
                        <td>Judul Buku</td>
                        <td><input type="text" name="judul_buku" class="form-control" value=<?php echo $judul_buku; ?>></td>
                    </tr>
                    <tr>
                        <td>Pengarang</td>
                        <td><input type="text" name="pengarang" class="form-control" value=<?php echo $pengarang; ?>></td>
                    </tr>
                    <tr>
                        <td>Tahun Terbit</td>
                        <td><input type="text" name="tahun_terbit" class="form-control" value=<?php echo $tahun_terbit; ?>></td>
                    </tr>
                    <tr>
                        <td>Penerbit</td>
                        <td><input type="text" name="penerbit" class="form-control" value=<?php echo $penerbit; ?>></td>
                    </tr>

                    <tr>
                        <td><input type="hidden" name="id" value=<?php echo $_GET['id']; ?>></td>
                        <td><input type="submit" name="update" value="update" class=" primary"></td>
                    </tr>
                </table>
            </form>
</center>
</div>
</body>

</html>