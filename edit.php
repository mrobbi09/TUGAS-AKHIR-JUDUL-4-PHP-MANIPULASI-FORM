<?php

require_once 'config.php'; 

require_once 'auth_check.php'; 

$nama = $email = $telepon = $alamat = '';
$errors = [];
$id = $_GET['id'] ?? null;

if (!$id) {
    header('location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $telepon = trim($_POST['telepon']);
    $alamat = trim($_POST['alamat']);

    if (empty($nama)) {
        $errors['nama'] = 'Nama wajib diisi.';
    }
    if (empty($telepon)) {
        $errors['telepon'] = 'Nomor telepon wajib diisi.';
    }
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid.';
    }

    if (empty($errors)) {
        $sql = "UPDATE kontak SET nama = :nama, email = :email, telepon = :telepon, alamat = :alamat WHERE id = :id";
        
        if ($stmt = $pdo->prepare($sql)) {
            $stmt->bindParam(':nama', $nama, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':telepon', $telepon, PDO::PARAM_STR);
            $stmt->bindParam(':alamat', $alamat, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                header('location: index.php');
                exit;
            } else {
                echo "Terjadi kesalahan. Gagal mengupdate data.";
            }
        }
        unset($stmt);
    }
} else {
    $sql = "SELECT * FROM kontak WHERE id = :id";
    if ($stmt = $pdo->prepare($sql)) {
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            if ($stmt->rowCount() == 1) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $nama = $row['nama'];
                $email = $row['email'];
                $telepon = $row['telepon'];
                $alamat = $row['alamat'];
            } else {
                echo "Data tidak ditemukan.";
                exit;
            }
        } else {
            echo "Oops! Terjadi kesalahan.";
            exit;
        }
    }
    unset($stmt);
}
unset($pdo);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kontak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-person-lines-fill"></i> Manajemen Kontak</a>
        </div>
    </nav>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-header">
                        <h4 class="mb-0">Form Edit Kontak</h4>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="POST" class="needs-validation" novalidate>
                            <input type="hidden" name="id" value="<?php echo $id; ?>"/>
                            
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control <?php echo (!empty($errors['nama'])) ? 'is-invalid' : ''; ?>" 
                                       id="nama" name="nama" value="<?php echo htmlspecialchars($nama); ?>" required>
                                <div class="invalid-feedback">
                                    <?php echo $errors['nama'] ?? 'Nama wajib diisi.'; ?>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email (Opsional)</label>
                                <input type="email" class="form-control <?php echo (!empty($errors['email'])) ? 'is-invalid' : ''; ?>" 
                                       id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                                <div class="invalid-feedback">
                                    <?php echo $errors['email'] ?? 'Format email tidak valid.'; ?>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="telepon" class="form-label">Nomor Telepon</label>
                                <input type="tel" class="form-control <?php echo (!empty($errors['telepon'])) ? 'is-invalid' : ''; ?>" 
                                       id="telepon" name="telepon" value="<?php echo htmlspecialchars($telepon); ?>" required>
                                <div class="invalid-feedback">
                                    <?php echo $errors['telepon'] ?? 'Nomor telepon wajib diisi.'; ?>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat (Opsional)</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3"><?php echo htmlspecialchars($alamat); ?></textarea>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-end">
                                <a href="index.php" class="btn btn-secondary me-2">Batal</a>
                                <button type="submit" class="btn btn-primary">Update Kontak</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
          'use strict'
          var forms = document.querySelectorAll('.needs-validation')
          Array.prototype.slice.call(forms)
            .forEach(function (form) {
              form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                  event.preventDefault()
                  event.stopPropagation()
                }
                form.classList.add('was-validated')
              }, false)
            })
        })()
    </script>
</body>
</html>