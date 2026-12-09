<?php snippet('header') ?>

<div class="project-header">
    <div class="page-info">
        <div class="intro-subtitle">
            <p class="subtitle"><?= $page->subtitle()->html() ?></p>

            <!-- ICON -->
            <?php if ($icon = $page->subtitleIcon()->toFile()): ?>
                <img src="<?= $icon->url() ?>" alt="">
            <?php endif; ?>
        </div>

        <div class="titles-container">
            <div class="title-container">
                <h1><?= $page->title1()->html() ?></h1>
                <h1 class="ampersand"><?= $page->title_styled()->html() ?></h1>
            </div>
        </div>

        <p>
            <?= $page->description()->html() ?>
        </p>

        <div class="project-buttons">
            <a href="">
                See the design
            </a>
            <a href="">
                Wireframes
            </a>
        </div>
    </div>

    <div class="project-info">
        <div class="project-info-item">
            <p class="project-meta-label">Type</p>
            <p class="project-meta-value"><?= $page->projectType()->html() ?></p>
        </div>

        <div class="project-info-item">
            <p class="project-meta-label">Programme</p>
            <p class="project-meta-value"><?= $page->programme()->html() ?></p>
        </div>

        <div class="project-info-item">
            <p class="project-meta-label">Period</p>
            <p class="project-meta-value"><?= $page->period()->html() ?></p>
        </div>

        <div class="project-info-item">
            <p class="project-meta-label">My Role</p>
            <p class="project-meta-value">
                <?php foreach ($page->myRole()->split() as $role): ?>
                    <span><?= esc($role) ?>,</span>
                <?php endforeach; ?>
            </p>
        </div>
    </div>
</div>

</div>
<?php snippet('footer') ?>