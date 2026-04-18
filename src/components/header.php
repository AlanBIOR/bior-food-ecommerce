<header class="main-header">
    <div class="container">
        <?php if(isset($heroTitle)): ?>
            <div class="brand">
                <h1><?php echo $heroTitle; ?></h1>
                <?php if(isset($heroSubtitle)): ?>
                    <span><?php echo $heroSubtitle; ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</header>