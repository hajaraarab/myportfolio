<?php snippet('header') ?>

<div class="go-back">
    <a href="<?= $page->parent()->url() ?>">
        All projects
    </a>
</div>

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

<div class="platform-build">
    <div class="container">
        <p class="subtitle">01 / Platform build</p>
        <h2>Building the platform</h2>


        <div class="tools">
            <?php foreach ($page->tools()->toStructure() as $tool): ?>
                <div class="tool-container">
                    <p class="tool-title">
                        <?= $tool->title()->html() ?>
                    </p>

                    <p class="tool-description">
                        <?= $tool->description()->html() ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="other-tools">
            <h2 class="tools-subtitle">
                <?= $page->toolsSubtitle()->html() ?>
            </h2>

            <p class="tools-subtitle-description">
                <?= $page->toolsSubtitleDescription()->html() ?>
            </p>

            <div class="tools">
                <?php foreach ($page->otherTools()->toStructure() as $tool): ?>
                    <div class="tool-container other">
                        <p class="tool-title">
                            <?= $tool->title()->html() ?>
                        </p>

                        <p class="tool-description">
                            <?= $tool->description()->html() ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>



<?php snippet('footer') ?>