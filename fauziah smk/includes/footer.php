  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="brand" style="margin-bottom:1rem;">
            <svg class="brand-crest" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <path d="M32 4L56 13V31C56 46.2 45.4 56.8 32 60C18.6 56.8 8 46.2 8 31V13L32 4Z" fill="#0F4430" stroke="#C7A254" stroke-width="2.5"/>
              <path d="M22 25H42M22 32H42M26 39H38" stroke="#DCC07E" stroke-width="2.4" stroke-linecap="round"/>
              <circle cx="32" cy="18" r="3" fill="#DCC07E"/>
            </svg>
            <div class="brand-text">
              <span class="brand-foundation" style="color:#dcc07e;"><?= e($SCHOOL['foundation']) ?></span>
              <span class="brand-name" style="color:#ffffff;"><?= e($SCHOOL['name']) ?></span>
            </div>
          </div>
          <p style="font-size:0.9rem;color:#b8c4bd;margin:0 0 1rem;">
            Lembaga pendidikan kejuruan Terakreditasi <strong><?= e($SCHOOL['accreditation']) ?></strong> (NPSN <?= e($SCHOOL['npsn']) ?>) sejak tahun <?= e($SCHOOL['founded_year']) ?> yang menekankan kedisiplinan, karakter, keberagaman inklusif, dan komitmen Sekolah Anti-Bullying.
          </p>
          <span class="ribbon-pill">Kepala Sekolah: Muhammad Yunus, S.E.</span>
        </div>

        <div>
          <h4 class="footer-title">Navigasi Utama</h4>
          <ul class="footer-links">
            <li><a href="index.php">Beranda Sekolah</a></li>
            <li><a href="informasi.php">Informasi &amp; Profil</a></li>
            <li><a href="jurusan.php">Kompetensi Keahlian</a></li>
            <li><a href="portal.php">Menu Portal &amp; Artikel</a></li>
            <li><a href="portal_admin.php">Portal Admin (CRUD Artikel)</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer-title">Jurusan Andal</h4>
          <ul class="footer-links">
            <li><a href="jurusan.php?kode=akl">Akuntansi Keuangan Lembaga (AKL)</a></li>
            <li><a href="jurusan.php?kode=tkj">Teknik Komputer &amp; Jaringan (TKJ)</a></li>
            <li><a href="jurusan.php?kode=tkr">Teknik Kendaraan Ringan (TKR)</a></li>
            <li><a href="informasi.php#ekstrakurikuler">12 Ekstrakurikuler</a></li>
            <li><a href="informasi.php#fasilitas">Fasilitas Sekolah</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer-title">Kontak &amp; Lokasi</h4>
          <ul class="footer-links" style="color:#b8c4bd;">
            <li><strong>Alamat:</strong><br><?= e($SCHOOL['address']) ?></li>
            <li><strong>Narahubung:</strong> <?= e($SCHOOL['phone']) ?></li>
            <li><strong>Instagram:</strong> <a href="<?= e($SCHOOL['instagram_url']) ?>" target="_blank" rel="noopener noreferrer" style="color:#dcc07e;"><?= e($SCHOOL['instagram']) ?></a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; <?= date('Y') ?> <?= e($SCHOOL['name']) ?> &mdash; <?= e($SCHOOL['foundation']) ?>. Seluruh hak cipta dilindungi.</span>
        <span>Terakreditasi A &bull; NPSN <?= e($SCHOOL['npsn']) ?> &bull; Karadenan, Cibinong, Kab. Bogor</span>
      </div>
    </div>
  </footer>

  <script src="assets/js/main.js"></script>
</body>
</html>
