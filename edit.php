<?php
// Display selected user data based on id
include_once("config.php");
$no_urut = 0;
// Getting id from url

// Fetech user data based on id
$result = mysqli_query($mysqli, "SELECT * FROM ukk_buku ORDER BY id ASC ");

while ($user_data = mysqli_fetch_array($result)) {

    $kategori        = $user_data['kategori'];
    $no_isbn         = $user_data['no_isbn'];
    $judul_buku      = $user_data['judul_buku'];
    $pengarang       = $user_data['pengarang'];
    $tahun_terbit    = $user_data['tahun_terbit'];
    $penerbit        = $user_data['penerbit'];
}
?>
<html>

<?php
$result = mysqli_query($mysqli, "SELECT * FROM ukk_buku ORDER BY id ASC ");
?>

<head>
    <link href="css/bootstrap.min.css" rel="stylesheet" />
    <script src="js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" />
    <link rel="stylesheet" href="datatables/datatables.css">
    <link rel="stylesheet" href="font awesome/css/font-awesome.min.css" />

    <style>
        tr {
            background-color: aliceblue;
        }

        .nav-item {
            display: flex;
            justify-content: center;
        }

        .dts {
            background-color: red;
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
                <form action="edit.php" method="GET" class="d-flex" role="search">
                    <input name="kata_cari" class="form-control me-2" type="search" placeholder="Search" aria-label="Search" value="<?php if (isset($_GET['kata_cari'])) {
                                                                                                                                        echo $_GET['kata_cari'];
                                                                                                                                    } ?>" />
                    <button class="btn btn-outline-success" type="submit">
                        Search
                    </button>
                    <a class="btn btn-danger" href="edit.php" type="button">
                        Reset
                    </a>
                </form>
            </div>
        </div>
    </nav>
    <div class="container">
        <h1 class="mt-4">Data Buku</h1>
        <figure>
            <blockquote class="blockquote">
                <p>Apakah anda ingin mengupdate Data Buku yang telah disimpan?</p>
            </blockquote>
        </figure>
        <div class="table-responsive">
            <table id="" class="table align-middle table-bordered table-hover">
                <thead>
                    <tr class="dts">
                        <th colspan="8">
                            <center>Data Buku</center>
                        </th>
                    </tr>
                    <tr>
                    <center>
                            <th>
                                <center>No</center>
                            </th>
                            <th>
                                <center>Kategori</center>
                            </th>
                            <th>
                                <center>NO ISBN</center>
                            </th>
                            <th>
                                <center>Judul Buku</center>
                            </th>
                            <th>
                                <center>Pengarang</center>
                            </th>
                            <th>
                                <center>Tahun Terbit</center>
                            </th>
                            <th>
                                <center>Penerbit</center>
                            </th>
                            <th>
                                <center>Action</center>
                            </th>
                        </center>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    //untuk menyambungkan dengan file koneksi.php
                    include_once("config.php");

                    //jika kita klik cari, maka yang tampil query cari ini
                    if (isset($_GET['kata_cari'])) {
                        //menampung variabel kata_cari dari form pencarian
                        $kata_cari = $_GET['kata_cari'];

                        //mencari data dengan menggunakan query
                        $query = "SELECT * FROM ukk_buku WHERE id like '%" . $kata_cari . "%' OR kategori like '%" . $kata_cari . "%' OR no_isbn like '%" . $kata_cari . "%' OR judul_buku like '%" . $kata_cari . "%' OR pengarang like '%" . $kata_cari . "%' OR tahun_terbit like '%" . $kata_cari . "%' OR penerbit like '%" . $kata_cari . "%' ORDER BY id ASC";
                    } else {
                        //jika tidak ada pencarian, default yang dijalankan query ini
                        $query = "SELECT * FROM ukk_buku ORDER BY id ASC";
                    }

                    $result = mysqli_query($mysqli, $query);

                    if (!$result) {
                        die("Query Error : " . mysqli_errno($mysqli) . " - " . mysqli_error($mysqli));
                    }

                    ?>
                    <?php
                    while ($user_data = mysqli_fetch_array($result)) {
                        $no_urut++;
                    ?>
                               <tr>
                            <td>
                                <center><?php echo $no_urut ?> </center>
                            </td>
                            <td>
                                <center><?php echo $user_data['kategori']; ?> </center>
                            </td>
                            <td>
                                <center><?php echo $user_data['no_isbn']; ?> </center>
                            </td>
                            <td>
                                <center><?php echo $user_data['judul_buku']; ?></center>
                            </td>
                            <td>
                                <center><?php echo $user_data['pengarang']; ?></center>
                            </td>
                            <td>
                                <center><?php echo $user_data['tahun_terbit']; ?></center>
                            </td>
                            <td>
                                <center><?php echo $user_data['penerbit']; ?></center>
                            </td>
                            <td>
                                <center>
                                    <a href="setting.php?id=<?php echo $user_data['id']; ?>" type="button" class="btn btn-success btn-sm">
                                        <i class="fa fa-pencil"></i> &emsp; Edit
                                    </a>

                                </center>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>
</body>
</head>

</html>