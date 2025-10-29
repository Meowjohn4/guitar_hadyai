<?php
include "conn.php";
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จำลองเว็บ Music.co.th (ปรับปรุง Navbar)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKx3n+8q35cxxXb3x/zKq7vKw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php
    include "navbar.php";
    ?>

    <div class="container login-container">
        <div class="card custom-card shadow">
            <div class="card-body p-4 p-md-5">
                <h3 class="mb-4">สมัครสมาชิก</h3>

                <form action="add_user.php" method="POST">
                    <div class="mb-3">
                        <label for="inputFname" class="form-label">ชื่อ</label>
                        <input type="text" name="fname" class="form-control form-control-lg" id="inputFname" placeholder="ชื่อ" required>
                    </div>

                    <div class="mb-3">
                        <label for="inputLname" class="form-label">นามสกุล</label>
                        <input type="text" name="lname" class="form-control form-control-lg" id="inputLname" placeholder="นามสกุล" required>
                    </div>

                    <div class="mb-3">
                        <label for="inputTel" class="form-label">เบอร์โทร</label>
                        <input maxlength="10" type="text" name="tel" class="form-control form-control-lg" id="inputTel" placeholder="เบอร์โทร" required>
                    </div>

                    <div class="mb-3">
                        <label for="inputUsername" class="form-label">ชื่อผู้ใช้</label>
                        <input type="text" name="username" class="form-control form-control-lg" id="inputUsername" placeholder="ชื่อผู้ใช้" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="inputPassword1" class="form-label">รหัสผ่าน</label>
                        <input type="password" name="password1" class="form-control form-control-lg" id="inputPassword1" placeholder="รหัสผ่าน" required>
                    </div>

                    <div class="mb-4">
                        <label for="inputPassword2" class="form-label">รหัสผ่าน</label>
                        <input type="password" name="password2" class="form-control form-control-lg" id="inputPassword2" placeholder="กรอกรหัสผ่านอีกครั้ง" required>
                    </div>

                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" class="btn btn-orange btn-lg">สมัครสมาชิก</button>
                    </div>

                    <div class="text-center my-3 text-secondary small">หรือ</div>
                    
                    <div class="d-grid gap-2">
                        <a href="login.php" class="btn btn-black btn-lg">ลงชื่อเข้าใช้</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php
    include "footer.php";
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>