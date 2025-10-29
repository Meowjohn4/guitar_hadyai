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

    <main class="container my-4">
        <section class="hero-banner shadow-sm"></section>

        <section class="product-section">
            <h2 class="section-title">สินค้ามาใหม่ (New Arrivals)</h2>
            
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                <?php
                    $collec_sql = "SELECT collec_id,collec_name,collec_detail,collec_price,collec_sale,collec_stock,type_id,collec_img FROM collection";
                    $collec_query = mysqli_query($conn,$collec_sql);
                ?>

                <?php
                while($row = mysqli_fetch_assoc($collec_query)){
                ?>

                <div class="col">
                    <div class="card h-100">
                        <img src="img/guitar.png" alt="">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo $row["collec_name"]; ?>
                                <?php
                                    if ($row["collec_sale"] == 1) {
                                ?>
                                    <span class="badge rounded-pill text-bg-danger">SALE</span>
                                <?php
                                    }
                                ?>
                            </h5>
                            <div class="text-secondary">
                                <p><?php echo $row["collec_detail"]; ?></p>
                            </div>
                            <div class="card-price mt-auto"><?php echo $row["collec_price"]; ?> บาท</div>
                            <div class="mb-3">คงเหลือ <?php echo $row["collec_stock"]; ?> ชิ้น</div>

                            <?php
                                if(!empty($_SESSION["uid"])){
                            ?>
                                    <a href="detail.php?collec_id=<?php echo $row["collec_id"]; ?>" class="btn fw-bold" style="background-color: #ff7416;">เพิ่มลงตะกร้า</a>
                            <?php
                                }else{
                            ?>
                                    <button class="btn fw-bold" style="background-color: #ff7416;">เพิ่มลงตะกร้า</button>
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                </div>
                <?php
                }
                ?>
            </div>
        </section>
    </main>

    <?php
    include "footer.php";
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>