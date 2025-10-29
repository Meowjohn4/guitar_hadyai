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

    <!-- Main Content -->
    <main class="container my-5">

        <div class="row">
            <!-- Product Image Gallery -->
            <div class="col-md-6">
                <img src="img\guitar.png" id="main-product-image" class="img-fluid rounded border">
                <div class="row mt-3">
                    <div class="col-3">
                        <img src="img\guitar.png" class="img-fluid thumb-image border rounded">
                    </div>
                    <div class="col-3">
                        <img src="img\guitar.png" class="img-fluid thumb-image border rounded">
                    </div>
                     <div class="col-3">
                        <img src="img\guitar.png" class="img-fluid thumb-image border rounded">
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-md-6">
                <?php
                    $collec_id = $_GET["collec_id"];
                    $sql = "SELECT * FROM collection WHERE collec_id='$collec_id'";
                    $query = mysqli_query($conn,$sql);
                    $data = mysqli_fetch_assoc($query);
                ?>

                <h1><?php echo $data["collec_name"];?></h1>
                <hr>
                <p>รหัสสินค้า: <?php echo $data["collec_id"];?></p>
                <hr>
                <?php
                    $type_id = $data["type_id"];
                    $select_type_sql = "SELECT type_name FROM type WHERE type_id='$type_id'";
                    $query_type = mysqli_query($conn,$select_type_sql);
                    $type = mysqli_fetch_assoc($query_type);
                ?>
                <p>หมวดหมู่: <span class="badge text-bg-warning rounded-pill"><?php echo $type["type_name"]; ?></span></p>
                <hr>
                <p><?php echo $data["collec_detail"];?></p>
                <hr>
                <div class="d-flex mb-3">
                    <div class="me-3 text-danger"><?php echo $data["collec_price"];?> บาท</div>
                    <div>คงเหลือ <?php echo $data["collec_stock"]; ?> ชิ้น</div>
                </div>

                <div class="d-grid gap-2">
                    <form action="add_to_cart.php" method="get" class="d-flex">
                        <input max="<?php echo $data["collec_stock"]; ?>" type="number" class="form-control" style="width: 80px;" name="amount">

                        <!-- input hidden -->
                        <input type="hidden" name="collec_id" value="<?php echo $data["collec_id"]; ?>">
                        <input type="hidden" name="uid" value="<?php echo $_SESSION["uid"]; ?>">

                        <button type="submit" class="btn btn-success ms-3 btn-lg"><i class="bi bi-bag"></i> เพิ่มลงตะกร้า</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Product Description/Specs Tabs -->
        <div class="row mt-5">
            <div class="col-12">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button">รายละเอียดสินค้า</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button">สเปคสินค้า</button>
                    </li>
                </ul>
                <div class="tab-content p-3 border-start border-end border-bottom" id="myTabContent">
                    <div class="tab-pane fade show active" id="description" role="tabpanel">
                        <p>นี่คือส่วนของรายละเอียดสินค้าแบบเต็ม คุณสามารถใส่เนื้อหา, รูปภาพ, หรือวิดีโอได้ที่นี่...</p>
                    </div>
                    <div class="tab-pane fade" id="specs" role="tabpanel">
                        <ul>
                            <li>Wattage: 100 Watts</li>
                            <li>Channels: 2</li>
                            <li>Tube Type: 6L6</li>
                            <li>Controls: Gain, Treble, Mid, Bass, Presence, Reverb</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php
    include "footer.php";
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>