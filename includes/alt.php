</main>
<footer class="alt-bilgi">
    <div class="kap">
        <a class="marka" href="index.php">
            <img src="assets/logo.svg" alt="" width="50" height="44">
            <span><strong>Nilüfer</strong> Kütüphanesi</span>
        </a>
        <ul>
            <li><a href="kitap_form.php">Kitap ekle</a></li>
            <li><a href="uye_form.php">Üye ekle</a></li>
            <li><a href="kitaplar.php">Kitaplar</a></li>
            <li><a href="uyeler.php">Üyeler</a></li>
        </ul>
        <p>Masadaki görevli: <?= e($_SESSION['gorevli']['ad_soyad']) ?></p>
        <p>Kütüphane, görevli ve üyeler hayalidir.</p>
    </div>
</footer>
<script src="assets/bootstrap.bundle.min.js"></script>
<script src="assets/masa.js"></script>
</body>
</html>
