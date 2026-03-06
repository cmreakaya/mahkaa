<?php include "../config/db.php"; ?>
<?php
session_start();

include($_SERVER['DOCUMENT_ROOT'] . '/mahkaa/config/db.php');

?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body class="bg-light">
    <div>
        <h3>Ürün Ekleme</h3>

        <form action="" method="POST" enctype="multipart/form-data">
            <label for="title">Başlık:</label>
            <input type="text" name="title" class="kutu" id="title" placeholder="Ürün başlığı..." required>

            <label for="price">Fiyat:</label>
            <input type="number" name="price" class="kutu" id="price" placeholder="0.00" required>

            <label for="image">Resim URL:</label>
            <input type="file" name="image" class="kutu" id="image" placeholder="Resim linki..." required>

            <label class="checkbox-container" class="buton">Anasayfada Göster
                <input type="checkbox" name="home">
                <span class="checkmark"></span>
            </label>

            <button type="submit" name="submit" class="buton">Kaydet</button>
        </form>


        <?php

        // ADD
        if (isset($_POST['title'])) {

            // Anasayfada göster checkbox kontrolü
            $home = isset($_POST['home']) ? 1 : 0;

            // 1️⃣ FOTOĞRAF YÜKLEME ADIMI
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $fileName = $_FILES['image']['name'];
                $fileTmp = $_FILES['image']['tmp_name'];

                move_uploaded_file($fileTmp, "uploads/" . $fileName);
                echo "Fotoğraf yüklendi!";
                $conn->query("INSERT INTO posts (title, price, image, home) VALUES ('" . $_POST['title'] . "', '" . $_POST['price'] . "', '" . $fileName . "', '" . $home . "')");
            } else {
                echo "Fotoğraf yüklenemedi!";
            }
        }

        // DELETE
        if (isset($_GET['delete'])) {
            $conn->query("DELETE FROM posts WHERE id=" . $_GET['delete']);
        }

        // UPDATE
        if (isset($_POST['update'])) {
            $home = isset($_POST['home']) ? 1 : 0;
            $conn->query("UPDATE posts SET
title='" . $_POST['title'] . "',
price='" . $_POST['price'] . "',
image='" . $_POST['image'] . "',
home='" . $home . "'
WHERE id=" . $_POST['id']);
        }

        // FETCH
        $result = $conn->query("SELECT * FROM posts");
        ?>

        <hr>

        <h3>Ürünler</h3>

        <table class="table">

            <tr>
                <th>ID</th>
                <th>Ad</th>
                <th>Fiyat</th>
                <th>Foto</th>
                <th>Anasayfada</th>
                <th>İşlem</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>

                    <form method="POST">

                        <td><?= $row['id'] ?></td>

                        <td>
                            <input name="title" value="<?= $row['title'] ?>">
                        </td>

                        <td>
                            <input name="price" value="<?= $row['price'] ?>">
                        </td>

                        <td>
                            <input name="image" value="<?= $row['image'] ?>">
                        </td>

                        <td>
                            <input type="checkbox" name="home" <?php if ($row['home'])
                                echo 'checked'; ?>>
                        </td>

                        <td>
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">

                            <button name="update" class="btn btn-sm btn-warning">Düzenle</button>

                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger">
                                Sil
                            </a>

                        </td>

                    </form>

                </tr>

            <?php endwhile; ?>

        </table>

    </div>
</body>

</html>