<!DOCTYPE html>
<html lang="en">

<?= $this->include('admin/partials/header') ?>

<body>

    <?= $this->include('admin/partials/sidebar') ?>

    <?= $this->renderSection('admin_content') ?>
    
    <?= $this->include('admin/partials/scripts') ?>
</body>

</html>