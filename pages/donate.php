<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>

<style>
    .donate-section {
        background-color: #fff8f0;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 0 20px rgba(180, 138, 76, 0.2);
    }

    .donate-title {
        color: #a67c52;
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 1.5rem;
    }

    .donate-box {
        border: 2px dashed #d2b48c;
        border-radius: 12px;
        padding: 25px;
        background-color: #fefaf2;
        text-align: center;
    }

    .donate-box img {
        max-width: 250px;
        margin-bottom: 15px;
        border-radius: 10px;
    }

    .donate-account {
        font-size: 1.2rem;
        font-weight: bold;
        color: #8b5e3c;
    }

    .donate-section p {
        font-size: 1rem;
        color: #5a4a36;
    }
</style>

<main class="container my-5">
    <div class="donate-section">
        <h2 class="text-center donate-title">
            <i class="fas fa-hand-holding-heart me-2"></i> ຮັບບໍລິຈາກໃນການພັດທະນາເວັບໄຊ
        </h2>
        <p class="text-center mb-5">ທ່ານສາມາດຮ່ວມບຸນບໍລິຈາກໄດ້ຜ່ານ QR Code ຫຼື ໂອນບັນຊີຂ້າງລຸ່ມນີ້</p>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="donate-box">
                    <img src="images/qr-chan.png" alt="QR Code ບໍລິຈາກ">
                    <p class="donate-account">ຊື່ບັນຊີ: CHANTHALA VONGPHAKDY NOVICE</p>
                    <p class="donate-account">ເລກບັນຊີ: 123-4-56789-0</p>
                    <p>ທະນາຄານ: ການຄ້າຕ່າງປະເທດ</p>
                </div>
            </div>
        </div>

        <div class="mt-5 text-center text-muted">
            <p>ຂອບໃຈທ່ານທີ່ມີນໍ້າໃຈດີ ທຸກບາດທຸກກີບຄືບຸນອັນປະເສີດ</p>
            <p><i class="fas fa-pray"></i> ຂໍໃຫ້ຜົນບຸນສົ່ງເສີມທ່ານໃຫ້ມີຄວາມສຸກ ແລະ ຈະເລີນຮຸ່ງເຮືອງ</p>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
