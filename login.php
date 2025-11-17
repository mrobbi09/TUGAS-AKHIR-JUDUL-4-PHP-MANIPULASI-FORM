<?php

require_once 'config.php';


if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header('location: index.php');
    exit;
}

$username = $password = '';
$error_msg = '';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    
    if (empty(trim($_POST['username'])) || empty(trim($_POST['password']))) {
        $error_msg = 'Silakan masukkan username dan password.';
    } else {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']); 
    }

    
    if (empty($error_msg)) {
        
        $sql = "SELECT id, username, password FROM users WHERE username = :username";
        
        if ($stmt = $pdo->prepare($sql)) {
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            
            if ($stmt->execute()) {
                
                if ($stmt->rowCount() == 1) {
                    
                    if ($row = $stmt->fetch()) {
                        $id = $row['id'];

                        $db_password = $row['password']; 
                        
                       
                        if ($password == $db_password) {
                           
                            $_SESSION['loggedin'] = true;
                            $_SESSION['id'] = $id;
                            $_SESSION['username'] = $username;
                            
                            header('location: index.php');
                            exit; 
                            
                        } else {
                            
                            $error_msg = 'Username atau password yang Anda masukkan salah.';
                        }
                    }
                } else {
                    $error_msg = 'Username atau password yang Anda masukkan salah.';
                }
            } else {
                $error_msg = 'Oops! Terjadi kesalahan.';
            }
            
            unset($stmt);
        }
    }
    
    unset($pdo);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Manajemen Kontak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h3 class="mb-0">Sistem Manajemen Kontak</h3>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title text-center mb-4">Silakan Login</h5>
                    
                    <?php if(!empty($error_msg)): ?>
                        <div class="alert alert-danger"><?php echo $error_msg; ?></div>
                    <?php endif; ?>

                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" novalidate>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" id="username" class="form-control" value="<?php echo htmlspecialchars($username); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <small>Gunakan: `admin` / `admin123`</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>