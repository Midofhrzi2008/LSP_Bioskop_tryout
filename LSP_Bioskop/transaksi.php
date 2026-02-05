<?php
// =============================
// DAFTAR FILM
// =============================
$bioskoplist = [
    ["Avengers Endgame", "1.jpg"],
    ["Spider-Man No Way Home", "2.jpg"],
    ["The Batman", "3.jpg"],
];

// ambil index film dari URL (?bioskop=0,1,2)
$id = $_GET['bioskop'] ?? null;
if ($id === null || !isset($bioskoplist[(int)$id])) {
    header("Location: index.php");
    exit;
}
$id = (int)$id;
$film = $bioskoplist[$id];

// =============================
// AMBIL DATA DARI FORM
$jam = $_POST['jam'] ?? '';
$ruang = $_POST['ruang'] ?? 'Reguler';
$jumlah = $_POST['jumlah'] ?? 1;
$metode = $_POST['metode'] ?? 'Tunai';

// =============================
// HITUNG HARGA
$harga_ruang = ($ruang == 'VIP') ? 150000 : 75000;
$admin_per_tiket = 2500;
$subtotal = 0;
$admin = 0;
$total = 0;

// =============================
// LOGIKA HITUNG & PESAN
$show_nota = false;
$pesan_sukses = false;

if (isset($_POST['hitung'])) {
    $subtotal = $harga_ruang * $jumlah;
    $admin = $admin_per_tiket * $jumlah;
    $total = $subtotal + $admin;
    $show_nota = true; // menampilkan nota dan tombol pesan
}

if (isset($_POST['pesan'])) {
    // hitung ulang agar nilai selalu benar
    $subtotal = $harga_ruang * $jumlah;
    $admin = $admin_per_tiket * $jumlah;
    $total = $subtotal + $admin;
    $pesan_sukses = true;
    $show_nota = true;

    // tampilkan alert
    echo "<script>
    alert(
'TIKET BERHASIL DIPESAN\\n\\n' +
'Film        : {$film[0]}\\n' +
'Jam Tayang  : $jam\\n' +
'Ruangan     : $ruang\\n' +
'Jumlah Tiket: $jumlah\\n' +
'Metode Bayar: $metode\\n\\n' +
'Harga tiket : Rp " . number_format($harga_ruang, 0, ',', '.') . " x $jumlah = Rp " . number_format($subtotal, 0, ',', '.') . "\\n' +
'Biaya Admin : Rp " . number_format($admin_per_tiket, 0, ',', '.') . " x $jumlah = Rp " . number_format($admin, 0, ',', '.') . "\\n' +
'TOTAL BAYAR : Rp " . number_format($total, 0, ',', '.') . "'
    );
      window.location.href='index.php';
    </script>";
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Transaksi Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">

        <div class="card p-4">

            <div class="text-center mb-4">
                <img src="img/<?= $film[1] ?>" class="img-fluid rounded mb-3" style="max-height:300px;">
                <h4><?= $film[0] ?></h4>
            </div>

            <form method="post">

                <!-- Jam Tayang -->
                <div class="mb-3">
                    <label class="form-label">Jam Tayang</label><br>
                    <?php foreach (['12.00', '16.00', '18.00'] as $j): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jam" value="<?= $j ?>" <?= ($jam == $j) ? 'checked' : '' ?> required>
                            <label class="form-check-label"><?= $j ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Jenis Ruangan -->
                <div class="mb-3">
                    <label class="form-label">Jenis Ruangan</label><br>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="ruang" value="Reguler" <?= ($ruang == 'Reguler') ? 'checked' : '' ?>>
                        <label class="form-check-label">Reguler - Rp 75.000</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="ruang" value="VIP" <?= ($ruang == 'VIP') ? 'checked' : '' ?>>
                        <label class="form-check-label">VIP - Rp 150.000</label>
                    </div>
                </div>

                <!-- Jumlah Tiket -->
                <div class="mb-3">
                    <label>Jumlah Tiket</label>
                    <input type="number" class="form-control" name="jumlah" value="<?= $jumlah ?>" min="1" required>
                </div>

                <!-- Metode Pembayaran -->
                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select class="form-select" name="metode" required>
                        <?php
                        $metodeList = ['Tunai', 'QRIS', 'DANA', 'GoPay', 'OVO', 'BCA', 'Mandiri'];
                        foreach ($metodeList as $m): ?>
                            <option value="<?= $m ?>" <?= ($metode == $m) ? 'selected' : '' ?>><?= $m ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Tombol Hitung -->
                <button class="btn btn-primary mb-3" name="hitung">Hitung Total</button>

                <!-- NOTA & Tombol Pesan (hanya muncul jika hitung ditekan) -->
                <?php if ($show_nota): ?>
                    <div class="card bg-light p-3 mb-3">
                        <h5>Nota Transaksi</h5>
                        <p><strong>Film:</strong> <?= $film[0] ?></p>
                        <p><strong>Jam Tayang:</strong> <?= $jam ?></p>
                        <p><strong>Ruangan:</strong> <?= $ruang ?></p>
                        <p><strong>Jumlah Tiket:</strong> <?= $jumlah ?></p>
                        <p><strong>Harga Tiket:</strong> Rp <?= number_format($harga_ruang, 0, ',', '.') ?> x <?= $jumlah ?> = Rp <?= number_format($subtotal, 0, ',', '.') ?></p>
                        <p><strong>Biaya Admin:</strong> Rp <?= number_format($admin_per_tiket, 0, ',', '.') ?> x <?= $jumlah ?> = Rp <?= number_format($admin, 0, ',', '.') ?></p>
                        <p><strong>Total Bayar:</strong> Rp <?= number_format($total, 0, ',', '.') ?></p>
                        <p><strong>Metode Pembayaran:</strong> <?= $metode ?></p>
                    </div>

                    <!-- Tombol Pesan -->
                    <button class="btn btn-success mb-3" name="pesan">Pesan Tiket</button>
                    
                <?php endif; ?>

            </form>

        </div>

    </div>
</body>

</html>