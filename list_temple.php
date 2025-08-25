<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- FontAwesome & SweetAlert2 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Custom Style -->
<style>
:root {
    --temple-gold: #DAA520;
    --temple-dark-gold: #B8860B;
    --temple-brown: #8B4513;
    --temple-light: #fff9f0;
}

.btn-temple {
    background: linear-gradient(135deg, var(--temple-gold), var(--temple-dark-gold));
    border: none;
    color: white;
    font-weight: 600;
    padding: 10px 20px;
    font-size: 1.1rem;
    border-radius: 50px;
    transition: all 0.3s ease;
}
.btn-temple:hover {
    background: linear-gradient(135deg, var(--temple-dark-gold), var(--temple-brown));
    box-shadow: 0 5px 15px rgba(139, 69, 19, 0.3);
    transform: translateY(-2px);
}

.card-temple {
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card-temple:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
}
.card-img-top {
    height: 200px;
    object-fit: cover;
    border: none;
}
.card-title {
    color: #a9740e;
    font-weight: bold;
}
.card-footer {
    background: #fff;
    border-top: 1px solid #eee;
}
.btn-sm {
    font-size: 0.85rem;
}
</style>

<div class="container mt-4">
    <h1 class="mb-4 text-center text-warning">
        <i class="fas fa-university"></i> ລາຍຊື່ວັດໃນລາວ
    </h1>

    <!-- Search Form -->
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-9 col-sm-8">
            <input type="text" name="search" class="form-control form-control-lg shadow-sm" 
                   placeholder="🔍 ຄົ້ນຫາຊື່ວັດ, ບ້ານ, ເມືອງ..." 
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        </div>
        <div class="col-md-3 col-sm-4">
            <button type="submit" class="btn w-100 btn-temple shadow-sm">
                <i class="fas fa-search me-1"></i> ຄົ້ນຫາ
            </button>
        </div>
    </form>

    <!-- Temple Card List -->
    <div class="row">
        <?php
        $search = $_GET['search'] ?? '';
        $searchParam = "%{$search}%";

        $stmt = $conn->prepare("
            SELECT 
                MIN(t.id) AS id,
                t.name,
                t.village,
                t.district,
                t.province,
                t.phone,
                t.description,
                t.image,
                a1.username AS created_by_name,
                a2.username AS updated_by_name
            FROM temples t
            LEFT JOIN admins a1 ON t.created_by = a1.id
            LEFT JOIN admins a2 ON t.updated_by = a2.id
            WHERE t.name LIKE ?
            GROUP BY t.name
            ORDER BY id DESC
        ");
        $stmt->bind_param("s", $searchParam);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
                $imagePath = !empty($row['image']) ? "uploads/{$row['image']}" : "uploads/default.jpg";
        ?>
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card card-temple h-100">
                <img src="<?= $imagePath ?>" class="card-img-top" alt="Temple Image">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                    <p class="card-text text-muted mb-2">
                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                        <?= htmlspecialchars($row['village']) ?>, <?= htmlspecialchars($row['district']) ?>, <?= htmlspecialchars($row['province']) ?>
                        <br><small><i class="fas fa-phone me-1"></i> <?= htmlspecialchars($row['phone']) ?></small>
                    </p>
                    <p class="card-text"><?= mb_strimwidth(strip_tags($row['description']), 0, 100, "...") ?></p>

                    <!-- Show admin info -->
                    <p class="card-text text-muted small">
                        <i class="fas fa-user text-primary me-1"></i> ຜູ້ເພີ່ມ: <?= htmlspecialchars($row['created_by_name'] ?? 'N/A') ?><br>
                        <i class="fas fa-user-pen text-success me-1"></i> ແກ້ໄຂ: <?= htmlspecialchars($row['updated_by_name'] ?? 'N/A') ?>
                    </p>
                </div>
                <div class="card-footer text-end">
                    <a href="view_temple.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm me-1">
                        <i class="fas fa-eye"></i> ລາຍລະອຽດ
                    </a>
                    <a href="edit_temple.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm me-1">
                        <i class="fas fa-edit"></i> ແກ້ໄຂ
                    </a>
                    <button onclick="confirmDelete(<?= $row['id'] ?>)" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash-alt"></i> ລົບ
                    </button>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
        <div class="col-12 text-center text-muted">
            <p>🔍 ບໍ່ພົບຂໍ້ມູນວັດທີ່ຄົ້ນຫາ</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- SweetAlert2 Confirm Delete -->
<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'ຢືນຢັນການລົບ?',
        text: 'ຂໍ້ມູນຈະຖືກລົບຖາວອນ!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'ລົບ',
        cancelButtonText: 'ຍົກເລີກ'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'delete_temple.php?id=' + id;
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>
