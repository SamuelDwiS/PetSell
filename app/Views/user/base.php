<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->include('user/partials/head') ?>
</head>
<body>
    <div class="page-wrapper">
        <?= $this->include('user/partials/header'); ?>
        <?= $this->renderSection('user_content') ?>
    </div>
    <?= $this->include('user/partials/footer') ?>
    <?= $this->include('user/partials/scripts'); ?>
</body>
</html>