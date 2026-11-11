<?php snippet('header') ?>

    <div class="intro-subtitle">
        <p class="subtitle"><?= $page->subtitle()->html() ?></p>

        <!-- ICON -->
        <?php if ($icon = $page->subtitleIcon()->toFile()): ?>
            <img src="<?= $icon->url() ?>" alt="">
        <?php endif; ?>
    </div>

</div>
<?php snippet('footer') ?>
