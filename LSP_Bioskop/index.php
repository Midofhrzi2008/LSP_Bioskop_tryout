<?php
$bioskoplist = [
    ["Avegers Endgame"      , "1.jpg"],
    ["Spider-Man No Way Home", "2.jpg"],
    ["The Batman"            , "3.jpg"],
];

// ambil hanya 3 data pertama
$tampilFilm = array_slice($bioskoplist, 0, 3);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bioskop Modern</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* mengecilkan ukuran foto card */
        .card img {
            height: 220px;
            object-fit: cover;
        }

        /* garis pembatas panjang */
        .pembatas {
            height: 4px;
            background: #333;
            border: none;
            margin: 60px 0;
        }
    </style>

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Bioskop Modern</a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#produk">Lihat Film</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Hero -->
    <section class="bg-dark text-white d-flex align-items-center justify-content-center text-center" style="height: 90vh;">
        <div class="container">
            <h1 class="fw-bold">Selamat Datang di Bioskop Modern</h1>
            <p class="lead mt-3">Tempat terbaik untuk menikmati film anda</p>
            <a href="#produk" class="btn btn-primary btn-lg mt-4">Lihat Film</a>
        </div>
    </section>

    <!-- Produk -->
    <section id="produk">
        <div class="container mt-5">
            <h2 class="text-center">Daftar Film</h2>
            <div class="row mt-4 justify-content-center">

                <!-- disini perulangan untuk foreach -->
                <!-- dan bioskoplist memanggil nilai array yang di atas-->
                <?php foreach ($tampilFilm as $index => $tampil) { ?>
                    <div class="col-md-3 mx-2 mb-4">
                        <div class="card h-100">
                            <img src="img/<?= $tampil[1] ?>" class="card-img-top" alt="">
                            <div class="card-body text-center">
                                <!-- dan (0)disni untuk memamnggil index ke 0 -->
                                <h5 class="card-title"><?= $tampil[0] ?></h5>
                                <!--  dan disini index untuk mengirim data ke transaksi.php-->
                                <a href="transaksi.php?bioskop=<?= $index ?>" class="btn btn-primary">
                                    Pesan tiket
                                </a>
                            </div>
                        </div>
                    </div>
                <?php } ?>

            </div>
        </div>
    </section>

    <!-- garis pembatas -->
    <hr class="pembatas">

</body>

</html>
