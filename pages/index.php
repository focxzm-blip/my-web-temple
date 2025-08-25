<?php
include '../config.php';
include 'header.php';
include 'navbar.php';

$search = $_GET['search'] ?? '';
$searchParam = "%{$search}%";

$stmt = $conn->prepare("SELECT * FROM temples 
    WHERE name LIKE ? OR village LIKE ? OR district LIKE ? OR province LIKE ?
    ORDER BY created_at DESC");
$stmt->bind_param("ssss", $searchParam, $searchParam, $searchParam, $searchParam);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- AOS Animation -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>

<style>
    .text-gold {
        color: #b48a4c;
    }
    .card-temple {
        transition: transform 0.3s, box-shadow 0.3s;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #e8d4b0;
        background: #fffdf7;
    }
    .card-temple:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }
    .card-temple img {
        height: 220px;
        object-fit: cover;
        border-bottom: 1px solid #f0e6d2;
    }
    .temple-header {
        background: linear-gradient(90deg, #f9f1dd, #fff9ef);
        padding: 2rem 1rem;
        text-align: center;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .btn-outline-warning {
        border-radius: 20px;
    }

    /* 🔍 Search bar enhancements */
    .input-group .form-control {
        border-radius: 30px 0 0 30px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        border: 1px solid #e3c9a4;
        padding-left: 1.5rem;
    }

    .input-group .form-control:focus {
        border-color: #ffda77;
        box-shadow: 0 0 0 0.2rem rgba(255, 218, 119, 0.25);
    }

    .input-group .btn {
        border-radius: 0 30px 30px 0;
        background-color: #f2c94c;
        border-color: #f2c94c;
        padding: 0.5rem 1.5rem;
        transition: background-color 0.3s ease;
    }

    .input-group .btn:hover {
        background-color: #e0b63a;
        border-color: #d5a937;
    }
</style>

<main class="container my-5">
    <div class="temple-header" data-aos="fade-down">
        <h2 class="text-gold">
            <i class="fas fa-dharmachakra me-2"></i> ລາຍການວັດທັງໝົດ
        </h2>
        <p class="text-muted">ແຈ້ງລາຍລະອຽດ ທີ່ຢູ່ ແລະ ຮູບພາບຂອງແຕ່ລະວັດທົ່ວປະເທດ</p>
    </div>

    <!-- Search Bar -->
    <form method="get" action="" class="mb-4" data-aos="fade-up">
        <div class="input-group">
            <input type="text" name="search" class="form-control form-control-lg" placeholder="🔍 ຄົ້ນຫາຊື່ວັດ, ບ້ານ, ເມືອງ..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-warning btn-lg" type="submit">
                <i class="fas fa-search me-1"></i> ຄົ້ນຫາ
            </button>
        </div>
    </form>

    <!-- Show search result text -->
    <?php if ($search): ?>
        <p class="text-center text-muted mb-4" data-aos="fade-in">
            ຜົນການຄົ້ນຫາສໍາລັບ: <strong class="text-gold"><?= htmlspecialchars($search) ?></strong>
        </p>
    <?php endif; ?>

    <!-- Temple List -->
    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($temple = $result->fetch_assoc()):
                $image = !empty($temple['image']) ? '../uploads/' . $temple['image'] : 'https://via.placeholder.com/400x250/8b5e3c/ffffff?text=ວັດ';
            ?>
            <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="card card-temple shadow-sm h-100">
                    <img src="<?= $image ?>" class="card-img-top" alt="<?= htmlspecialchars($temple['name']) ?>">
                    <div class="card-body">
                        <h5 class="card-title text-gold"><?= htmlspecialchars($temple['name']) ?></h5>
                        <p class="card-text">
                            <i class="fas fa-map-marker-alt text-secondary me-1"></i>
                            ບ້ານ <?= htmlspecialchars($temple['village']) ?>,
                            ເມືອງ <?= htmlspecialchars($temple['district']) ?>,
                            ແຂວງ <?= htmlspecialchars($temple['province']) ?>
                        </p>
                        <a href="view_temple.php?id=<?= $temple['id'] ?>" class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-eye"></i> ເບິ່ງລາຍລະອຽດ
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center" data-aos="fade-up">
                <div class="alert alert-warning" role="alert">
                    <i class="fas fa-exclamation-circle"></i> ບໍ່ພົບຂໍ້ມູນວັດທີ່ທ່ານຄົ້ນຫາ
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>
