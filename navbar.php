<!-- Modal -->
<!-- <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Profile</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="input-group">
                    <span class="input-group-text" id="visible-addon">@</span>
                    <input type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="visible-addon">
                    <input type="text" class="form-control d-none" placeholder="Hidden input" aria-label="Hidden input" aria-describedby="visible-addon">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div> -->

<nav class="navbar navbar-expand-md navbar-light bg-light sticky-top">
    <div class="container-fluid">
        <button class="navbar-toggler me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <a class="navbar-brand fw-bold" href="index.php">MUSIC.CO.TH</a>

        <div class="flex-grow-1 mx-3 d-none d-md-flex justify-content-center">
            <form class="d-flex" role="search" style="max-width: 400px;">
                <div class="position-relative w-100">
                    <input class="form-control pe-5" type="search" placeholder="ค้นหาสินค้า..." aria-label="Search">
                    <button class="btn position-absolute end-0 top-0 h-100 px-3" type="submit" style="border: none; background: none;">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="dropdown">
            <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="img/user.png" alt="mdo" width="32" height="32" class="rounded-circle">
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <?php
                    session_start();

                    if(!empty($_SESSION["count"])){
                        if($_SESSION["count"] == -1){
                            $_SESSION["count"] = -2;
                ?>
                            <script>
                                Swal.fire({
                                    title: "คุณสมัครสมาชิกสำเร็จ",
                                    icon: "success"
                                });
                            </script>
                <?php
                        }
                    }

                    if(!empty($_SESSION["uid"])){
                        $uid = $_SESSION["uid"];
                        $select_user_sql = "SELECT username,password,fname,lname,tel FROM user WHERE uid='$uid'";
                        $user_query = mysqli_query($conn,$select_user_sql);
                        $user_row = mysqli_fetch_assoc($user_query);
                ?>

                        <?php
                            if($_SESSION["count"] == 0){
                                $_SESSION["count"] = 1;
                        ?>
                                <script>
                                    Swal.fire({
                                        title: "คุณเข้าสู่ระบบสำเร็จ",
                                        icon: "success"
                                    });
                                </script>
                        <?php
                            } 
                        ?>

                        <li>
                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#userModal"><?php echo $user_row["fname"]; ?> <?php echo $user_row["lname"];?></a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="cart.php"><i class="bi bi-bag-heart-fill"></i> ตะกร้าสินค้า</a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        
                        <li>
                            <a class="dropdown-item" href="logout.php">ออกจากระบบ</a>
                        </li>
                <?php
                    }else{
                ?>
                        <li><a class="dropdown-item" href="login.php">ลงชื่อเข้าใช้</a></li>
                        <li><a class="dropdown-item" href="register.php">ลงทะเบียน</a></li>
                <?php
                    }
                ?>
            </ul>
        </div>
    </div>
</nav>

<nav class="main-nav-desktop">
    <div class="container">
        <ul class="nav justify-content-center">
            <li class="nav-item"><a class="nav-link" href="#">BRANDS</a></li>
            <li class="nav-item"><a class="nav-link" href="#">กีตาร์</a></li>
            <li class="nav-item"><a class="nav-link" href="#">เอฟเฟคกีตาร์</a></li>
            <li class="nav-item"><a class="nav-link" href="#">ตู้แอมป์</a></li>
            <li class="nav-item"><a class="nav-link" href="#">กลอง</a></li>
            <li class="nav-item"><a class="nav-link" href="#">อุปกรณ์ดนตรี</a></li>
            <li class="nav-item"><a class="nav-link text-warning" href="#">PROMOTION</a></li>
        </ul>
    </div>
</nav>

<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">เมนู MUSIC.CO.TH</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body">
        <form class="d-flex mb-3 d-md-none" role="search">
            <div class="position-relative w-100">
                <input class="form-control pe-5" type="search" placeholder="ค้นหาสินค้า..." aria-label="Search">
                <button class="btn position-absolute end-0 top-0 h-100 px-3" type="submit" style="border: none; background: none;">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>

        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="#">หน้าแรก</a></li>
            <li class="nav-item"><a class="nav-link" href="#">BRANDS</a></li>
            <li class="nav-item"><a class="nav-link" href="#">กีตาร์</a></li>
            <li class="nav-item"><a class="nav-link" href="#">เอฟเฟคกีตาร์</a></li>
            <li class="nav-item"><a class="nav-link" href="#">ตู้แอมป์</a></li>
            <li class="nav-item"><a class="nav-link" href="#">กลอง</a></li>
            <li class="nav-item"><a class="nav-link" href="#">อุปกรณ์ดนตรี</a></li>
            <li class="nav-item"><a class="nav-link text-danger fw-bold" href="#">PROMOTION</a></li>
            <li class="nav-item mt-3 border-top pt-2">
                <a class="nav-link fw-bold" href="#"><i class="bi bi-person me-2"></i> เข้าสู่ระบบ</a>
            </li>
        </ul>
    </div>
</div>