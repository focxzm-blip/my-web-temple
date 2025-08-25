<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM temples WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$temple = $result->fetch_assoc();
$stmt->close();

if (!$temple) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>ບໍ່ພົບຂໍ້ມູນ</div></div>";
    include 'includes/footer.php';
    exit;
}

$imagePath = !empty($temple['image']) ? "uploads/{$temple['image']}" : "uploads/default.jpg";
?>

<style>
    .temple-wrapper {
        background: #fffefa;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        padding: 20px;
        margin-bottom: 40px;
    }

    .temple-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        align-items: flex-start;
    }

    .temple-img-container {
        flex: 1 1 350px;
        min-width: 300px;
        max-width: 500px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .temple-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        aspect-ratio: 4 / 3;
        transition: transform 0.4s ease;
    }

    .temple-img-container:hover .temple-img {
        transform: scale(1.03);
    }

    .temple-text {
        flex: 1 1 400px;
    }

    .temple-title {
        font-size: 28px;
        font-weight: bold;
        color: #7a5c20;
        margin-bottom: 20px;
    }

    .temple-detail p {
        font-size: 16px;
        color: #333;
        margin-bottom: 10px;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .temple-detail p strong {
        color: #c59d28;
    }

    .map-responsive iframe {
        width: 100%;
        height: 300px;
        border: none;
        border-radius: 16px;
    }

    @media (max-width: 768px) {
        .temple-row {
            flex-direction: column;
        }

        .temple-title {
            text-align: center;
        }

        .temple-img-container {
            width: 100%;
        }
    }
</style>

<div class="container mt-5">
    <div class="temple-wrapper">
        <div class="temple-row">
            <div class="temple-img-container">
                <img src="<?= $imagePath ?>" alt="Temple Image" class="temple-img">
            </div>
            <div class="temple-text">
                <div class="temple-title">
                    <i class="fa-solid fa-pagoda me-2"></i><?= htmlspecialchars($temple['name']) ?>
                </div>
                <div class="temple-detail">
                    <p><strong>ບ້ານ:</strong> <?= htmlspecialchars($temple['village']) ?></p>
                    <p><strong>ເມືອງ:</strong> <?= htmlspecialchars($temple['district']) ?></p>
                    <p><strong>ແຂວງ:</strong> <?= htmlspecialchars($temple['province']) ?></p>
                    <p><strong>ເບີໂທ:</strong> <?= htmlspecialchars($temple['phone']) ?></p>
                    <p><strong>ປະຫວັດ ແລະ ຄວາມເປັນຂອງວັດ:</strong><br><?= nl2br(htmlspecialchars($temple['description'])) ?></p>
                </div>
            </div>
        </div>

        <?php if (!empty($temple['map_embed'])): ?>
        <div class="map-responsive mt-4">
            <?= $temple['map_embed'] ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
