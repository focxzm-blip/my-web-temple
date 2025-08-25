<!-- ✅ Beautiful Temple-style Footer -->
 <!-- </main>  -->
<footer class="footer-section mt-5">
  <div class="footer-main">
    <div class="container narrow-footer">
      <div class="row g-4">
        <!-- About -->
        <div class="col-lg-4 col-md-6">
          <div class="footer-widget">
            <div class="footer-logo mb-2">
              <img src="uploads/tammajak.png" alt="logo" class="img-fluid me-2" style="height: 35px;">
              <span class="footer-brand">ຂໍ້ມູນວັດລາວ</span>
            </div>
            <p class="footer-desc">
              ລະບົບຈັດການຂໍ້ມູນວັດ ເພື່ອການຮັກສາມໍລະດົກວັດທະນະທຳລາວ ກະລຸນາພັດທະນາເວັບໄຊນີ້ດ້ວຍເຄົາລົບ ຂໍອບໃຈ
            </p>
            <div class="social-links">
              <a href="#" class="social-link facebook"><i class="fab fa-facebook-f"></i></a>
              <a href="#" class="social-link twitter"><i class="fab fa-twitter"></i></a>
              <a href="#" class="social-link instagram"><i class="fab fa-instagram"></i></a>
              <a href="#" class="social-link youtube"><i class="fab fa-youtube"></i></a>
            </div>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="col-lg-2 col-md-6">
          <div class="footer-widget">
            <h5 class="footer-title">ລິ້ງສຳຄັນ</h5>
            <ul class="footer-links">
              <li><a href="#"><i class="fas fa-home me-2"></i>ໜ້າຫຼັກ</a></li>
              <li><a href="#"><i class="fas fa-university me-2"></i>ຂໍ້ມູນວັດ</a></li>
              <li><a href="#"><i class="fas fa-plus me-2"></i>ເພີ່ມວັດ</a></li>
              <li><a href="#"><i class="fas fa-chart-bar me-2"></i>ສະຖິຕິ</a></li>
            </ul>
          </div>
        </div>

        <!-- Services -->
        <div class="col-lg-3 col-md-6">
          <div class="footer-widget">
            <h5 class="footer-title">ການບໍລິການ</h5>
            <ul class="footer-links">
              <li><a href="#"><i class="fas fa-database me-2"></i>ຈັດການຂໍ້ມູນ</a></li>
              <li><a href="#"><i class="fas fa-search me-2"></i>ຄົ້ນຫາວັດ</a></li>
              <li><a href="#"><i class="fas fa-map-marker-alt me-2"></i>ແຜນທີ່</a></li>
              <li><a href="#"><i class="fas fa-calendar me-2"></i>ກິດຈະກຳ</a></li>
              <li><a href="#"><i class="fas fa-phone me-2"></i>ຕິດຕໍ່</a></li>
            </ul>
          </div>
        </div>

        <!-- Contact -->
        <div class="col-lg-3 col-md-6">
          <div class="footer-widget">
            <h5 class="footer-title">ຕິດຕໍ່ພວກເຮົາ</h5>
            <div class="contact-info">
              <div class="contact-item"><i class="fas fa-map-marker-alt"></i> ນະຄອນຫຼວງວຽງຈັນ, ລາວ</div>
              <div class="contact-item"><i class="fas fa-phone"></i> +856 20 930 54 735</div>
              <div class="contact-item"><i class="fas fa-envelope"></i> chanthala@gmail.com</div>
              <div class="contact-item"><i class="fas fa-clock"></i> ຈັນ - ສຸກ: 8:00-17:00</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Copyright -->
  <div class="footer-bottom">
    <div class="container narrow-footer">
      <div class="row align-items-center">
        <div class="col-md-6 text-md-start text-center">
          <p class="mb-1 text-white">
            &copy; <?= date('Y') ?> Chanthala VONGPHAKDY
          </p>
          <small class="text-muted">ອອກແບບເພື່ອການຮວມລວມຂໍ້ມູນວັດໃນລາວ</small>
        </div>
      </div>
    </div>
  </div>
</footer>
</div>
<!-- Back to Top Button -->
<button onclick="topFunction()" id="backToTopBtn" title="ກັບໄປຂ້າງເທິງ" class="back-to-top">
  <i class="fas fa-arrow-up"></i>
</button>

<!-- ✅ Footer Styles + Script -->
<style>
.narrow-footer {
  max-width: 960px;
  margin: 0 auto;
}

.footer-main {
  background: linear-gradient(135deg, #8B4513, #5a3828);
  color: white;
  padding: 30px 0 20px;
}
.footer-bottom {
  background: #4a2c1a;
  padding: 15px 0;
  border-top: 1px solid rgba(255,255,255,0.1);
}

.footer-widget { margin-bottom: 15px; }
.footer-title { font-size: 1.1rem; color: #FFD700; margin-bottom: 10px; }

.footer-links { list-style: none; padding: 0; }
.footer-links li { margin-bottom: 8px; }
.footer-links a {
  color: #F5E6A3;
  text-decoration: none;
  display: flex;
  align-items: center;
}
.footer-links a:hover {
  color: #FFD700;
}

.footer-logo {
  display: flex;
  align-items: center;
  justify-content: flex-start;
}
.footer-brand {
  font-size: 1.3rem;
  font-weight: bold;
  background: linear-gradient(135deg, #DAA520, #FFD700);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-family: 'Noto Sans Lao', sans-serif;
}

.contact-item {
  margin-bottom: 10px;
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.95rem;
}

.social-links {
  margin-top: 15px;
  display: flex;
  gap: 10px;
}
.social-link {
  width: 36px;
  height: 36px;
  background: rgba(255,255,255,0.1);
  color: #FFD700;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: 0.3s;
}
.social-link:hover {
  background: #FFD700;
  color: #5a3828;
}

.policy-link {
  color: #F5E6A3;
  text-decoration: none;
  margin: 0 5px;
}
.policy-link:hover {
  color: #FFD700;
}
.separator {
  color: #DAA520;
}

/* Back to Top */
.back-to-top {
  display: none;
  position: fixed;
  bottom: 30px;
  right: 30px;
  z-index: 999;
  border: none;
  background: linear-gradient(135deg, #DAA520, #B8860B);
  color: white;
  cursor: pointer;
  padding: 15px;
  border-radius: 50%;
  font-size: 18px;
  width: 55px;
  height: 55px;
  box-shadow: 0 4px 20px rgba(218, 165, 32, 0.4);
  transition: all 0.3s ease;
}
.back-to-top:hover {
  background: linear-gradient(135deg, #B8860B, #8B4513);
  transform: translateY(-3px) scale(1.1);
}

/* Responsive */
@media (max-width: 768px) {
  .footer-main {
    padding: 40px 0 30px;
  }
  .footer-widget {
    margin-bottom: 30px;
    text-align: center;
  }
  .footer-logo {
    justify-content: center;
  }
  .social-links {
    justify-content: center;
  }
  .footer-bottom .row {
    text-align: center;
  }
}
</style>

<script>
function topFunction() {
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

document.addEventListener('DOMContentLoaded', function() {
  const backToTopBtn = document.getElementById("backToTopBtn");
  window.onscroll = function () {
    if (window.scrollY > 300) {
      backToTopBtn.style.display = "block";
    } else {
      backToTopBtn.style.display = "none";
    }
  };
});
</script>
</body>
</html>