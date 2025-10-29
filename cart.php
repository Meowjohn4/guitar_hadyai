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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php
    include "navbar.php";
    ?>

    <div class="container my-5">
        <h1 class="mb-4 text-orange">ตะกร้าสินค้าของคุณ</h1>
        <div class="row">
            <div class="col-lg-8 mb-3">
                <?php
                    $sum = 0;
                    $arr = [];

                    $uid = $_SESSION["uid"];
                    $select_collec_sql = "SELECT cart_id,collec_id,amount FROM cart WHERE uid='$uid'";
                    $query_select_collec = mysqli_query($conn,$select_collec_sql);
                ?>

                <?php
                    while($row = mysqli_fetch_assoc($query_select_collec)){

                        $collec_id = $row["collec_id"];
                        $real_collec_sql = "SELECT collec_id,collec_name,collec_detail,collec_price,collec_sale,collec_stock,type_id,collec_img FROM collection WHERE collec_id='$collec_id'";
                        $query_real_collec = mysqli_query($conn,$real_collec_sql);
                        $data = mysqli_fetch_assoc($query_real_collec);

                        // add new data.
                        $cart_id = $row["cart_id"];
                        array_push($arr, $cart_id);

                        // var_dump($arr);
                ?>
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <div class="row g-2 align-items-center">

                            <div class="col-12 col-md-3">
                                <h6 class="card-title fw-bold mb-0 text-truncate">
                                    ชื่อสินค้า: <?php echo $data["collec_name"]; ?>
                                </h6>
                            </div>

                            <div class="col-6 col-md-2 text-md-start">
                                <h6 class="mb-0"><?php echo $row["amount"]; ?> ชิ้น</h6>
                            </div>

                            <div class="d-none d-md-block col-md-4">
                                </div>

                            <div class="col-6 col-md-2 text-end">
                                <div class="text-muted d-md-none">ราคา: </div>

                                <?php
                                    $sum = $sum + ($row["amount"] * $data["collec_price"]);
                                ?>

                                <h5 class="mb-0 text-orange"><?php echo $row["amount"] * $data["collec_price"] ?> บาท</h5>
                            </div>

                            <div class="col-12 col-md-1 text-end d-flex">
                                <a href="delete_cart.php/?cart_id=<?php echo $row["cart_id"]; ?>" class="btn btn-outline-danger btn-sm w-100 w-md-auto" title="ลบสินค้า">
                                    <i class="bi bi-trash"></i> <span class="d-md-none">ลบ</span>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
                <?php
                    }
                ?>

                <a href="index.php" class="btn btn-success btn-lg"><i class="bi bi-arrow-left-short"></i> กลับ</a>
            </div>

            <div class="col-lg-4">
                <div class="card bg-light shadow-sm">
                    <div class="card-header bg-orange text-white">
                        <h4 class="mb-0">สรุปยอดรวม</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                ยอดรวมสินค้า:
                                <span><?php echo $sum; ?> บาท</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                ค่าจัดส่ง:
                                <span>-</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-warning bg-opacity-10">
                                ส่วนลด:
                                <span class="text-success">-</span>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
                                รวมทั้งสิ้น:
                                <span class="text-orange fs-5"><?php echo $sum; ?> บาท</span>
                            </li>
                        </ul>
                        <hr>
                        
                        <a href="check_out.php?uid=<?php echo $uid; ?>" class="btn btn-orange btn-lg w-100">
                            สั่งซื้อสินค้า <span style="position: relative; top: 2px;"><i class="bi bi-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- <?php
    include "footer.php";
    ?> -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>