<?php
include "includes/db_vegefoods.inc";
// Truy vấn dữ liệu từ bảng feedback
$sql = "SELECT * FROM feedback";
$result = $conn->query($sql);
?>

<div class="container py-5">
    <div class="testimonial-header text-center">
        <h4 class="text-primary">Lời Nhận Xét Của Khách Hàng</h4>
        <h1 class="display-5 mb-5 text-dark">Khách hàng của chúng tôi nói!</h1>
    </div>
    <div class="owl-carousel testimonial-carousel">
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                ?>
                <div class="testimonial-item img-border-radius bg-light rounded p-4">
                    <div class="position-relative">
                        <i class="fa fa-quote-right fa-2x text-secondary position-absolute" style="bottom: 30px; right: 0;"></i>
                        <div class="mb-4 pb-4 border-bottom border-secondary">
                            <p class="mb-0"><?php echo $row['Review']; ?></p>
                        </div>
                        <div class="d-flex align-items-center flex-nowrap">
                            <div class="bg-secondary rounded">
                                <img src="img/testimonial-1.jpg" class="img-fluid rounded" style="width: 100px; height: 100px;" alt="">
                            </div>
                            <div class="ms-4 d-block">
                                <h4 class="text-dark"><?php echo $row['HoTen']; ?></h4>
                                <p class="m-0 pb-3"><?php echo $row['Email']; ?></p>
                                <div class="d-flex pe-5">
                                    <?php
                                    for ($i = 0; $i < 5; $i++) {
                                        if ($i < $row['Rate']) {
                                            echo '<i class="fas fa-star text-primary"></i>';
                                        } else {
                                            echo '<i class="fas fa-star"></i>';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "Không có nhận xét nào.";
        }
        $conn->close();
        ?>
    </div>
</div>