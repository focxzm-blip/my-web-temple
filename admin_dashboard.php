<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<style>
    .dashboard-card {
        border-left: 5px solid #8b5e3c;
        background: #fff9f0;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        transition: all 0.3s;
    }
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .dashboard-icon {
        font-size: 2.5rem;
        color: #c2924b;
    }
</style>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold" style="color:#8b5e3c;">ສະບາຍດີ ທ່ານ <?= htmlspecialchars($_SESSION['admin_username']) ?></h2>
        <p class="text-muted">ເລືອກເມນູດ້ານລຸ່ມເພື່ອຈັດການຂໍ້ມູນຂອງວັດ</p>
    </div>

    <div class="row justify-content-center g-4">
        <!-- Card 1 -->
        <div class="col-md-4 text-center">
            <a href="list_temple.php" class="text-decoration-none text-dark">
                <div class="dashboard-card">
                    <div class="dashboard-icon mb-2"><i class="fa-solid fa-dharmachakra"></i></div>
                    <h5>ຈັດການວັດ</h5>
                    <p class="small text-muted">ເພີ່ມ / ແກ້ໄຂ / ລຶບ ຂໍ້ມູນວັດ</p>
                </div>
            </a>
        </div>

        <!-- Card 2 -->
        <div class="col-md-4 text-center">
            <a href="logout.php" class="text-decoration-none text-dark">
                <div class="dashboard-card">
                    <div class="dashboard-icon mb-2"><i class="fas fa-sign-out-alt"></i></div>
                    <h5>ອອກຈາກລະບົບ</h5>
                    <p class="small text-muted">ປິດໄຟ ແລະ ອອກຈາກລະບົບ</p>
                </div>
            </a>
        </div>
    </div>
</div>


<?php include 'includes/footer.php'; ?>
