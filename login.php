<?php
// Memulai session (wajib di baris paling awal)
session_start();

// Cek apakah ada request POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Variable dummy
    $username_dummy = "athoillah";
    $password_dummy = "7070293435";

    // Ambil input
    $userInput = $_POST['user'];
    $passInput = $_POST['pass'];

    // Validasi kosong (di PHP)
    if (empty($userInput) || empty($passInput)) {
        $error_message = "Username dan Password tidak boleh kosong!";
    } else {
        // Cek Login
        if ($userInput == $username_dummy && $passInput == $password_dummy) {
            // SIMPAN SESSION
            $_SESSION['user'] = $userInput;
            $_SESSION['is_logged_in'] = true;

            // PINDAH KE HALAMAN UTAMA (Redirect)
            header("Location: index.html"); 
            exit; // Stop script agar tidak lanjut ke bawah
        } else {
            $error_message = "Username atau Password Salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | My Daily Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
</head>

<body style="background-color: #1c0574ff;">
    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-12 col-sm-8 col-md-6 m-auto">
                <div class="card border-0 shadow rounded-4">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle h1 display-4"></i>
                            <p>My Daily Journal</p>
                            <hr />
                        </div>

                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-danger text-center">
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="post" id="loginForm">
                            <input 
                                type="text" 
                                name="user" 
                                id="user" 
                                class="form-control my-4 py-2 rounded-4" 
                                placeholder="Username" />
                            <input 
                                type="password" 
                                name="pass" 
                                id="pass" 
                                class="form-control my-4 py-2 rounded-4" 
                                placeholder="Password" />
                            
                            <div id="errorMsg" class="text-danger text-center mb-3"></div>

                            <div class="text-center my-3 d-grid">
                                <button type="submit" class="btn btn-danger rounded-4">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Saya perbaiki script ini agar sesuai dengan ID di HTML
        document.getElementById("loginForm").addEventListener("submit", function(event) {
            const user = document.getElementById("user").value.trim();
            const pass = document.getElementById("pass").value.trim();
            const errorMsg = document.getElementById("errorMsg");

            // Reset pesan error
            errorMsg.textContent = "";

            // Cek username kosong
            if (user === "") {
                errorMsg.textContent = "Username tidak boleh kosong (JS)!";
                event.preventDefault(); 
                return;
            }

            // Cek password kosong
            if (pass === "") {
                errorMsg.textContent = "Password tidak boleh kosong (JS)!";
                event.preventDefault();
                return;
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>