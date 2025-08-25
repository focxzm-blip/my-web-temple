<?php 
include '../config.php';
include 'header.php';
include 'navbar.php';

$id = $_GET['id'] ?? 0;
if (!is_numeric($id)) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>ຂໍ້ມູນຜິດພາດ</div></div>";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM temples WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$temple = $result->fetch_assoc();

if (!$temple) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>ບໍ່ພົບຂໍ້ມູນວັດ</div></div>";
    exit;
}

$image = !empty($temple['image']) ? '../uploads/' . $temple['image'] : 'https://via.placeholder.com/800x400/8b5e3c/ffffff?text=ຮູບພາບວັດ';
?>

<style>
    .temple-hero-img {
        display: block;
        margin-left: auto;
        margin-right: auto;
        width: 100%;
        max-width: 800px; 
        height: 400px;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        margin-bottom: 30px;
        transition: 0.3s ease-in-out;
    }

    .temple-hero-img:hover {
        transform: scale(1.02);
    }

    .temple-title {
        color: #a67c52;
        font-size: 2.5rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 25px;
    }

    .temple-section {
        background: linear-gradient(to right, #fff9f3, #fef1e7);
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 0 25px rgba(212, 177, 125, 0.3);
    }

    .temple-section h5 {
        color: #8b5e3c;
        font-weight: 600;
    }

    .temple-section p {
        color: #333;
        font-size: 1.05rem;
    }

    .map-embed {
        width: 100%;
        max-width: 100%;
        height: 400px;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        margin-top: 30px;
    }

    .map-embed iframe {
        width: 100% !important;
        height: 100% !important;
        border: 0;
    }
</style>

<main class="container my-5">
    <div class="temple-section">
        <div class="temple-title">
            <i class="fas fa-dharmachakra me-2"></i> <?= htmlspecialchars($temple['name']) ?>
        </div>

        <img src="<?= $image ?>" class="temple-hero-img" alt="ຮູບວັດ">

        <div class="row">
            <div class="col-md-6 mb-4">
                <h5><i class="fas fa-map-marked-alt me-1"></i> ສະຖານທີ່ຕັ້ງ</h5>
                <p>
                    ບ້ານ: <?= htmlspecialchars($temple['village']) ?><br>
                    ເມືອງ: <?= htmlspecialchars($temple['district']) ?><br>
                    ແຂວງ: <?= htmlspecialchars($temple['province']) ?>
                </p>

                <?php if (!empty($temple['phone'])): ?>
                    <h5><i class="fas fa-phone me-1"></i> ເບີໂທຕິດຕໍ່</h5>
                    <p><?= htmlspecialchars($temple['phone']) ?></p>
                <?php endif; ?>
            </div>

            <div class="col-md-6 mb-4">
                <h5><i class="fas fa-scroll me-1"></i> ປະຫວັດ ແລະ ຄວາມເປັນມາຂອງວັດ</h5>
                <p><?= nl2br(htmlspecialchars($temple['description'])) ?></p>
            </div>
        </div>

        <?php if (!empty($temple['map_embed'])): ?>
        <div class="map-embed">
            <?= $temple['map_embed'] ?>
        </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>
