<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';

$id = (int) ($_GET['id'] ?? 0);

// ดึงข้อมูลวัด
$stmt = $conn->prepare("SELECT * FROM temples WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>ບໍ່ພົບຂໍ້ມູນ</div></div>";
    include 'includes/footer.php';
    exit;
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']);
    $village     = $_POST['village'];
    $district    = $_POST['district'];
    $province    = $_POST['province'];
    $phone       = $_POST['phone'];
    $description = $_POST['description'];
    $map_embed   = $_POST['map_embed'];
    $image       = $data['image']; // รูปเดิมถ้าไม่เปลี่ยน
    $admin_id    = $_SESSION['admin_id']; // 👈 แอดมินที่แก้ไข

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $image = time() . '_' . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetDir . $image);
    }

    $stmt = $conn->prepare("UPDATE temples 
        SET name=?, village=?, district=?, province=?, phone=?, description=?, image=?, map_embed=?, updated_by=?, updated_at=NOW() 
        WHERE id=?");
    $stmt->bind_param("ssssssssii", 
        $name, $village, $district, $province, $phone, $description, $image, $map_embed, $admin_id, $id);

    if ($stmt->execute()) {
        $success = true;
    } else {
        $error = "ຜິດພາດ: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!-- ✅ Style -->
<style>
    .form-label {
        font-weight: 500;
        color: #6c4e2a;
    }
    .form-container {
        max-width: 720px;
        margin: auto;
    }
    .form-control {
        font-size: 0.95rem;
        padding: 0.45rem 0.75rem;
    }
</style>

<!-- ✅ Form Container -->
<div class="container mt-4 form-container">
    <div class="bg-white shadow-sm rounded p-4">
        <h4 class="text-center mb-4 text-warning"><i class="fas fa-edit me-1"></i> ແກ້ໄຂຂໍ້ມູນວັດ</h4>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">ຊື່ວັດ <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name']) ?>" required>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">ບ້ານ</label>
                    <input type="text" name="village" class="form-control" value="<?= htmlspecialchars($data['village']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">ເມືອງ</label>
                    <input type="text" name="district" class="form-control" value="<?= htmlspecialchars($data['district']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">ແຂວງ</label>
                    <input type="text" name="province" class="form-control" value="<?= htmlspecialchars($data['province']) ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">ເບີໂທ</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($data['phone']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">ລາຍລະອຽດ</label>
                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($data['description']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Google Maps Embed (iframe)</label>
                <textarea name="map_embed" class="form-control" rows="3"><?= htmlspecialchars($data['map_embed']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">ຮູບປະຈຸບັນ</label><br>
                <img src="uploads/<?= htmlspecialchars($data['image']) ?>" width="150" class="img-thumbnail mb-2"><br>
                <label class="form-label mt-2">ເລືອກຮູບໃໝ່ (ຖ້າຈະປ່ຽນ)</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="list_temple.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> ກັບ</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> ບັນທຶກການແກ້ໄຂ</button>
            </div>
        </form>
    </div>
</div>

<!-- ✅ SweetAlert2 Success Alert -->
<?php if ($success): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: 'success',
    title: 'ສຳເລັດ!',
    text: 'ແກ້ໄຂຂໍ້ມູນວັດສຳເລັດ',
    confirmButtonText: 'ຕົກລົງ'
}).then(() => {
    window.location = 'list_temple.php';
});
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
