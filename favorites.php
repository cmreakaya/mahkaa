<?php
session_start();
include "config/db.php";

// çıkar
if(isset($_GET['remove'])){
$key=array_search($_GET['remove'],$_SESSION['favorites']);
if($key!==false){
unset($_SESSION['favorites'][$key]);
}
header("Location: favorites.php");
exit;
}
?>

<!DOCTYPE html>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<html>

<head>
    <title>Favoriler</title>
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
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid"> <button class="btn btn-light me-3" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu"> <i class="bi bi-three-dots"></i>
                </button>
                <div class="logo"> <a href="index.php"> <img src="./images/logo.png" alt="Mehtosun.orguleri Logo"> </a>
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

    <div class="container">

        <h2>Favorilerim</h2>
        <?php
        if (empty($_SESSION['favorites'])) {
            echo "<div class='alert alert-warning'>Henüz favori yok.</div>";
            return;
        }
        ?>

        <?php

        if (empty($_SESSION['favorites'])) {
            echo "Favori yok";
            exit;
        }

        // çıkar
        if (isset($_GET['remove'])) {
            $key = array_search($_GET['remove'], $_SESSION['favorites']);
            if ($key !== false) {
                unset($_SESSION['favorites'][$key]);
            }
            header("Location: favorites.php");
        }

        $clean = array_filter($_SESSION['favorites']);
        $clean = array_map('intval', $clean);
        $ids = implode(",", $clean);
        if (empty($ids)) {
            echo "Favori yok.";
            exit;
        }
        $result = $conn->query("SELECT * FROM posts WHERE id IN ($ids)");

        ?>

        <div class="row justify-content-center">

            <?php while ($row = $result->fetch_assoc()): ?>

                <div class="favcard">

                    <div class="card" style="width:18rem;">

                        <img src="admin/uploads/<?= $row['image'] ?>" class="card-img-top" alt="">

                        <div class="card-body text-center">

                            <h5 class="card-title"><?= $row['title'] ?></h5>

                            <p class="card-text"><?= $row['price'] ?> TL</p>

                            <a href="?remove=<?= $row['id'] ?>" class="btn btn-danger w-100">
                                Favoriden Sil
                            </a>

                        </div>
                    </div>
                </div>

            <?php endwhile; ?>

        </div>



        <a href="index.php" id="geributonu" class="btn btn-secondary">Geri dön</a>

    </div>

</body>

</html>