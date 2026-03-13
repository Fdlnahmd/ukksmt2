    <?php

    // Check If form submitted, insert form data into users table.
    if (isset($_POST['Submit'])) {
        $kategori = $_POST['kategori'];
        $no_isbn = $_POST['no_isbn'];
        $judul_buku = $_POST['judul_buku'];
        $pengarang = $_POST['pengarang'];
        $tahun_terbit = $_POST['tahun_terbit'];
        $penerbit = $_POST['penerbit'];
        header("Location: pinjambuku.php");

        // include database connection file
        include_once("config.php");

        // Insert user data into table
        $result = mysqli_query($mysqli, "INSERT INTO ukk_buku(kategori,no_isbn,judul_buku,pengarang,tahun_terbit,penerbit) VALUES('$kategori','$no_isbn','$judul_buku','$pengarang','$tahun_terbit','$penerbit')");


        // Show message when user added
        echo "Data Buku added successfully.";
    }
    ?>
    <html>

    <head>
        <title>Add Users</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" />
        <link href="css/bootstrap.min.css" rel="stylesheet" />
        <script src="js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="font awesome/css/font-awesome.min.css" />
        <style>
            li {
                cursor: default;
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

            .add {
                background: #46de4b;
                color: white;
                font-size: 11pt;
                width: 100%;
                border: none;
                border-radius: 3px;
                padding: 10px 20px;
            }

            .reset {
                background: red;
                color: white;
                font-size: 11pt;
                width: 100%;
                border: none;
                border-radius: 3px;
                padding: 10px 20px;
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
        <div class="container">
            <center>
                <img src="buku.jpg" width="100px" height="90px" alt="">
                <figure>
                    <blockquote class="blockquote">
                        <p>Tambah Data Buku </p>
                    </blockquote>
                </figure>
                <form action="add.php" method="post" name="form1">
                    <table border="2">
                        <td>
                            <div class="mb-3 row">
                                <label for="kategori" class="col-sm-2 col-form-label">kategori</label>
                                <div class="col-sm-10">
                                    <select name="kategori" id="kategori" class="form-control" required>
                                        <option value=""> Kategori</option>
                                        <option value="Novel">Novel</option>
                                        <option value="Majalah">Majalah</option>
                                        <option value="Komik">Komik</option>

                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="no-isbn" class="col-sm-2 col-form-label">NO ISBN</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="no_isbn" required>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="judul_buku" class="col-sm-2 col-form-label">Judul Buku</label>
                                <div class="col-sm-10">
                                    <input type="text" name="judul_buku" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="pengarang" class="col-sm-2 col-form-label">Pengarang</label>
                                <div class="col-sm-10">
                                    <input type="text" name="pengarang" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="tahun_terbit" class="col-sm-2 col-form-label">Tahun Terbit</label>
                                <div class="col-sm-10">
                                    <input type="text" name="tahun_terbit" class="form-control"  required>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="penerbit" class="col-sm-2 col-form-label">Penerbit</label>
                                <div class="col-sm-10">
                                    <input type="text" name="penerbit" class="form-control" required>
                                </div>
                            </div>

                            <tr>
                                <td><input class="add " type="submit" name="Submit" value="Add"> <input class="reset " type="reset" value="Reset"></td>
                            </tr>
                        <td></td>
                        </td>
                        </tr>
                    </table>
                </form>
            </center>
        </div>



    </body>

    </html>