<div class="container footer-content">
    <div class="section-one">
        <div class="logo">
            <p class="logo-text">H</p>
            <a class="logo-link"href="<?= $site->url() ?>">Hajar<br>Aarab</a>
        </div>

        <div class="footer-description">
            <p>lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum</p>
    </div>
    </div>

    <div class="section-two footer-pages">
        <p class="footer-subtitle">Pages</p>
        <nav class="footer-nav">
            <ul>
                <?php foreach ($site->children()->listed() as $item): ?>
                    <li>
                        <a class="menu-link" href="<?= $item->url() ?>">
                            <?= $item->title() ?>
                        </a>
                    </li>
                <?php endforeach ?>
            </ul>
        </nav>
    </div>
    
    <div class="section-three">
        <p class="footer-subtitle">Pages</p>
    </div>
    
</div>

<footer class="site-footer">
    <p>&copy; <?= date('Y') ?> Hajar Aarab</p>
</footer>

<?= js('assets/js/main.js') ?>
</body>
</html>