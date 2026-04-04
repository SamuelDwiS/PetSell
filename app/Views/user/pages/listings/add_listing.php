<?= $this->extend('user/base'); ?>
<?= $this->section('user_content'); ?>

<main class="main">
    <div class="page-content">
        <div class="container">
            <h2 class="mt-3">Add New Listing</h2>
            <hr>
            <?php if (session()->get('errors')): ?>
                <div class="alert alert-danger">
                    <?php foreach (session()->get('errors') as $error): ?>
                        <p><?= $error ?></p>
                    <?php endforeach ?>
                </div>
            <?php endif; ?>
            <?php if (session()->get('error')): ?>
                <div class="alert alert-danger">
                    <p><?= session()->get('error') ?></p>
                </div>
            <?php endif; ?>
            <?php if (session()->get('message')): ?>
                <div class="alert alert-success text-dark">
                    <p><?= session()->get('message') ?></p>
                </div>
            <?php endif; ?>

            <div class="text-center">
                <h4>Choose Listing Type</h4>
                <p>Select what type of listing you want to create:</p>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-paw fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Animal Listing</h5>
                                <p class="card-text">Create a listing for pets, animals, or livestock</p>
                                <a href="<?= site_url('user/add_animal_listing') ?>" class="btn btn-primary">Add Animal Listing</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-box fa-3x text-success mb-3"></i>
                                <h5 class="card-title">Product Listing</h5>
                                <p class="card-text">Create a listing for pet products, accessories, or food</p>
                                <a href="<?= site_url('user/add_product_listing') ?>" class="btn btn-success">Add Product Listing</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?= $this->endSection(); ?>