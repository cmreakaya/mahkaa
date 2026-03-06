<?php
session_start();
include "config/db.php";
?>

<?php include "config/db.php"; ?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mahka</title>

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
                                aria-label="Search"> <button class="btn btn-outline-secondary" type="submit">Ara</button>
                        </form>
                    </div>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"> <a class="nav-link" href="index.php"><i class="bi bi-house"></i>
                                Anasayfa</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="sepet.php"><i class="bi bi-cart"></i> Sepet</a>
                        </li>
                        <li class="nav-item"> <a class="nav-link" href="favorites.php"><i class="bi bi-star"></i> Favoriler</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="login.php"><i class="bi bi-person"></i>
                                Profil</a> </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active"> <img src="./images/topluçanta.jpeg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item"> <img src="./images/şapkalar.jpeg" class="d-block w-100" alt="..."> </div>
            <div class="carousel-item"> <img src="./images/sal.jpeg" class="d-block w-100" alt="..."> </div>
        </div> <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying"
            data-bs-slide="prev"> <span class="carousel-control-prev-icon" aria-hidden="true"></span> <span
                class="visually-hidden">Previous</span> </button> <button class="carousel-control-next" type="button"
            data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next"> <span class="carousel-control-next-icon"
                aria-hidden="true"></span> <span class="visually-hidden">Next</span> </button>
    </div>

    <!-- ÜRÜNLER -->

    <div class="container">

        <h2 class="text-center mb-4">Ürünler</h2>
        <div class="container">
            <?php
            $result = $conn->query("SELECT * FROM posts");

            while ($row = $result->fetch_assoc()):
                ?>

                <div class="col-md-4 mb-4">

                    <div class="card shadow position-relative" style="width:18rem;margin:auto">

                        <img src="admin/uploads/<?= $row['image'] ?>" class="card-img-top">

                        <!-- FAVORI -->

                        <form method="POST" class="position-absolute top-0 end-0 p-2">
                            <input type="hidden" name="fav_id" value="<?= $row['id'] ?>">

                            <button type="submit" name="fav" style="background:none;border:none;font-size:20px">
                                <i class="bi bi-star"></i>
                            </button>
                        </form>

                        <div class="card-body text-center">

                            <h5 class="card-title"><?= $row['title'] ?></h5>

                            <p class="card-text"><?= $row['price'] ?> TL</p>

                            <!-- SEPET -->

                            <form method="POST">
                                <input type="hidden" name="product_id" value="<?= $row['id'] ?>">

                                <button name="add" class="buton2">
                                    Sepete Ekle
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

            <?php endwhile; ?>



            <div class="row">

                <?php

                $q = $conn->query("SELECT * FROM products");

                while ($p = $q->fetch_assoc()) {
                    ?>

                    <div class="col-md-4 mb-4">

                        <div class="card">

                            <img src="uploads/<?= $p['image'] ?>" class="card-img-top">

                            <div class="card-body">

                                <h5><?= $p['title'] ?></h5>

                                <p><?= $p['description'] ?></p>

                                <strong><?= $p['price'] ?> TL</strong>

                                <form method="POST" action="cart.php">

                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">

                                    <button class="btn btn-dark w-100 mt-2">Sepete Ekle</button>

                                </form>

                            </div>
                        </div>
                    </div>

                <?php } ?>

            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

        <?php

        if (isset($_POST['add'])) {

            $id = $_POST['product_id'];

            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            $_SESSION['cart'][] = $id;

            header("Location: index.php");
            exit;

        }


        ?>

        <?php

        if (isset($_POST['fav'])) {

            $id = $_POST['fav_id'];

            if (!isset($_SESSION['favorites'])) {
                $_SESSION['favorites'] = [];
            }

            $_SESSION['favorites'][] = $id;

            header("Location: index.php");
            exit;

        }

        ?>



</body>

</html>