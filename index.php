<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="./admin/image/logo.png" type="image/x-icon">
</head>

<body>
    <div class="container">
        <div class="content-container">
            <h2>Login <span>Posyandu</span></h2>
            <?php
            if (isset($_GET['pesan'])) {
                if ($_GET['pesan'] == "gagal") {
                    echo "Login gagal! username dan password salah!";
                } else if ($_GET['pesan'] == "logout") {
                    echo "Anda telah berhasil logout";
                } else if ($_GET['pesan'] == "belum_login") {
                    echo "Anda harus login untuk mengakses halaman admin";
                }
            }
            ?>

            <form action="proses_login.php" method="post">
                <label for="username">Username :</label>
                <input type="text" name="username" required>

                <label for="password">Password :</label>
                <input type="password" name="password" required>

                <input type="submit" value="Login">
            </form>
        </div>
    </div>

    <script src="admin/js/script.js"></script>
    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const pesan = urlParams.get('pesan');

        if (pesan === "berhasil") {
            alert("Anda berhasil login!");
            window.history.replaceState({}, document.title, window.location.pathname);
        } else if (pesan === "logout") {
            alert("Anda telah berhasil logout!");
            window.history.replaceState({}, document.title, window.location.pathname);
        } else if (pesan === "gagal") {
            alert("Login gagal! Username atau password salah!");
            window.history.replaceState({}, document.title, window.location.pathname);
        } else if (pesan === "belum_login") {
            alert("Anda harus login untuk mengakses halaman admin!");
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>

</body>

</html>