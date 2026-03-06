<?php
session_start();
include "config/db.php";

// SİLME İŞLEMİ EN ÜSTTE
if (isset($_GET['remove'])) {
    $key = array_search($_GET['remove'], $_SESSION['cart']);
    if ($key !== false) {
        unset($_SESSION['cart'][$key]);
    }
    header("Location: sepet.php");
    exit;
}
?>


<!DOCTYPE html>
<html>

<head>
    <title>Sepet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css?v=1">
</head>

<body>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasMenuLabel">Menü</h5> <button type="button" class="btn-close"
                data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><a href="./MENU/canta.php" class="menulink">ÇANTA</a></li>
                <li class="list-group-item"><a href="./MENU/sapka.php" class="menulink">ŞAPKA</a></li>
                <li class="list-group-item"><a href="./MENU/sal.php" class="menulink">ŞAL</a></li>
                <li class="list-group-item"><a href="./MENU/patik.php" class="menulink">PATİK</a></li>
                <li class="list-group-item"><a href="./MENU/oyuncak.php" class="menulink">OYUNCAK</a></li>
                <li class="list-group-item"><a href="./MENU/hakkimizda.php" class="menulink">HAKKIMIZDA</a></li>
            </ul>
        </div>
    </div>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasMenuLabel">Menü</h5> <button type="button" class="btn-close"
                data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><a href="./MENU/canta.php" class="menulink">ÇANTA</a></li>
                <li class="list-group-item"><a href="./MENU/sapka.php" class="menulink">ŞAPKA</a></li>
                <li class="list-group-item"><a href="./MENU/sal.php" class="menulink">ŞAL</a></li>
                <li class="list-group-item"><a href="./MENU/patik.php" class="menulink">PATİK</a></li>
                <li class="list-group-item"><a href="./MENU/oyuncak.php" class="menulink">OYUNCAK</a></li>
                <li class="list-group-item"><a href="./MENU/hakkimizda.php" class="menulink">HAKKIMIZDA</a></li>
            </ul>
        </div>
    </div>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid"> <button class="btn btn-light me-3" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu"> <i class="bi bi-three-dots"></i>
                </button>
                <div class="logo"> <a href="index.php" style="text-decoration:none;color:inherit"> <img
                            src="./images/logo.png" alt="Mehtosun.orguleri Logo"> </a>
                    <span class="brand">Mehtosun.orguleri</span>
                </div> <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                    aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <div class="search-bar mx-auto">
                        <form class="d-flex"> <input class="form-control me-2" type="search" placeholder="Arama..."
                                aria-label="Search"> <button class="btn btn-outline-success" type="submit">Ara</button>
                        </form>
                    </div>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"> <a class="nav-link" href="index.html"><i class="bi bi-house"></i>
                                Anasayfa</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="sepet.php"><i class="bi bi-cart"></i> Sepet</a>
                        </li>
                        <li class="nav-item"> <a class="nav-link" href="favorites.php">⭐ Favoriler</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="login.html"><i class="bi bi-person"></i>
                                Profil</a> </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="container mt-5">

        <h2>Sepetim</h2>

        <?php
        if (isset($_GET['remove'])) {
            $key = array_search($_GET['remove'], $_SESSION['cart']);
            if ($key !== false) {
                unset($_SESSION['cart'][$key]);
            }
            header("Location: sepet.php");
            exit;
        }

        if (empty($_SESSION['cart'])) {
            echo "Sepet boş.";
            exit;
        }

        $ids = implode(",", $_SESSION['cart']);

        $result = $conn->query("SELECT * FROM posts WHERE id IN ($ids)");
        ?>


        <table class="table">

            <tr>
                <th>Ürün</th>
                <th>Fiyat</th>
                <th>İşlem</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()):

                $total += (int) $row['price'];
                ?>

                <tr>

                    <td>
                        <img class="sepetimg" src="admin/uploads/<?= $row['image'] ?>">
                        <?= $row['title'] ?>
                    </td>

                    <td><?= $row['price'] ?></td>

                    <td>
                        <a href="?remove=<?= $row['id'] ?>" id="sepetbuton" class="btn btn-sm btn-danger">
                            Çıkar
                        </a>
                    </td>

                </tr>

            <?php endwhile; ?>

        </table>

        <h4>Toplam: <?= $total ?> TL</h4>

        <a href="index.php" class="btn btn-secondary">Alışverişe devam et</a>

    </div>

</body>

</html>