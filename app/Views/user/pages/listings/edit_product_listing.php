<?= $this->extend('user/base'); ?>
<?= $this->section('user_content'); ?>

<main class="main">
    <div class="page-content">
        <div class="container">
            <h2 class="mt-3">Edit Product Listing</h2>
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
                <div class="alert alert-success">
                    <p><?= session()->get('message') ?></p>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('user/edit_listing/' . $listing['listing_id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-sm-4">
                                <label>Category *</label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">-- Choose Category --</option>
                                    <?php foreach ($dataCategories as $category): ?>
                                        <option value="<?= $category['category_id'] ?>" <?= $category['category_id'] == $listing['category_id'] ? 'selected' : '' ?>><?= $category['category_name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-8">
                                <label>Title *</label>
                                <input type="text" name="title" class="form-control" required placeholder="Contoh: Makanan Kucing Royal Canin" value="<?= esc($listing['title']) ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <label>Price (Rp) *</label>
                                <input type="number" name="price" class="form-control" required value="<?= esc($listing['price']) ?>">
                            </div>
                            <div class="col-sm-6">
                                <label>Location (City) *</label>
                                <input type="text" name="city_location" class="form-control" required value="<?= esc($listing['city_location']) ?>">
                            </div>
                        </div>

                        <label>Description *</label>
                        <textarea name="description" class="form-control" rows="4" required><?= esc($listing['description']) ?></textarea>

                        <hr>

                        <!-- Product Details Section -->
                        <div class="bg-light p-4 rounded mb-3">
                            <h4 class="text-success"><i class="fas fa-box"></i> Product Details</h4>
                            <div class="row">
                                <div class="col-sm-4">
                                    <label>Brand *</label>
                                    <input type="text" name="brand" class="form-control" required value="<?= esc($productDetail['brand']) ?>">
                                </div>
                                <div class="col-sm-4">
                                    <label>Condition *</label>
                                    <select name="condition" class="form-control" required>
                                        <option value="New" <?= $productDetail['condition'] == 'New' ? 'selected' : '' ?>>New</option>
                                        <option value="Used" <?= $productDetail['condition'] == 'Used' ? 'selected' : '' ?>>Used</option>
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label>Stock *</label>
                                    <input type="number" name="stock" class="form-control" required min="1" value="<?= esc($productDetail['stock']) ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Weight (Gr/Kg)</label>
                                    <input type="text" name="weight" class="form-control" placeholder="e.g. 500gr or 2kg" value="<?= esc($productDetail['weight']) ?>">
                                </div>
                                <div class="col-sm-6">
                                    <label>Dimensions</label>
                                    <input type="text" name="dimensions" class="form-control" placeholder="e.g. 30x20x10 cm" value="<?= esc($productDetail['dimensions']) ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Color</label>
                                    <input type="text" name="color" class="form-control" value="<?= esc($productDetail['color']) ?>">
                                </div>
                                <div class="col-sm-6">
                                    <label>Material</label>
                                    <input type="text" name="material" class="form-control" value="<?= esc($productDetail['material']) ?>">
                                </div>
                            </div>

                            <!-- Image Upload Section -->
                            <div class="upload-container p-4 border rounded mt-3" style="border-style: dashed !important;">
                                <button type="button" class="btn btn-success text-white mb-3" onclick="document.getElementById('file-input').click()">
                                    <i class="fas fa-upload"></i> Change Product Photo (Optional)
                                </button>

                                <input type="file" id="file-input" name="image" style="display:none" accept="image/*">

                                <div class="preview-wrapper row">
                                    <?php if(isset($image) && $image['image_path']): ?>
                                        <div class="col-sm-6" id="image-preview-existing">
                                            <div class="preview-card">
                                                <img src="<?= base_url('upload/user/listing/product/' . $image['image_path']) ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 5px;">
                                                <div class="file-info p-2">
                                                    <span class="file-name">Current Image</span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success btn-xl btn-block">
                            Update Product Listing
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    // Simple image preview for single file upload
    document.getElementById('file-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const uploadContainer = e.target.closest('.upload-container');
        const wrapper = uploadContainer.querySelector('.preview-wrapper');

        // Clear previous preview
        wrapper.innerHTML = '';

        const reader = new FileReader();
        reader.onload = function(event) {
            const html = `
               <div class="col-sm-6" id="image-preview">
                     <div class="preview-card">
                         <img src="${event.target.result}" style="width: 100%; height: 200px; object-fit: cover; border-radius: 5px;">
                         <div class="file-info p-2">
                             <span class="file-name">${file.name}</span>
                             <span class="text-muted">${(file.size / 1024).toFixed(1)} KB</span>
                             <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeImage()">
                             Remove
                             </button>
                         </div>
                     </div>
                 </div>`;
            wrapper.insertAdjacentHTML('beforeend', html);
        };
        reader.readAsDataURL(file);
    });

    function removeImage() {
        const container = document.getElementById('image-preview');
        const fileInput = document.getElementById('file-input');

        if (container) container.remove();
        if (fileInput) fileInput.value = '';
    }
</script>

<style>
    .preview-card {
        background: #f4f6f1;
        border: 1px solid #ddd;
        margin-bottom: 15px;
        padding: 0;
        overflow: hidden;
        border-radius: 5px;
    }

    .file-info {
        font-size: 12px;
    }

    .file-name {
        font-weight: bold;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<?= $this->endSection(); ?>
