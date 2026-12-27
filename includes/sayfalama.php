<?php
// Listelerin altındaki sayfa numaraları.
// Çağıran sayfa $sayfa, $sayfaSayisi ve $aranan değişkenlerini verir.
if ($sayfaSayisi > 1): ?>
    <nav aria-label="Sayfalar">
        <ul class="pagination">
            <?php for ($i = 1; $i <= $sayfaSayisi; $i++): ?>
                <li class="page-item <?= $i === $sayfa ? 'active' : '' ?>">
                    <a class="page-link" href="?<?= e(http_build_query(['ara' => $aranan, 'sayfa' => $i])) ?>"
                        <?= $i === $sayfa ? 'aria-current="page"' : '' ?>
                       aria-label="Sayfa <?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>
