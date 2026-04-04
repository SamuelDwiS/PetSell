<?= $this->extend('user/base'); ?>
<?= $this->section('user_content'); ?>

<main class="main">
    <div class="page-content">
        <div class="container">
            <h2 class="mt-3">Edit Animal Listing</h2>
            <hr>
            <?php if (session()->get('errors')): ?>
                <div class="alert alert-danger text-white">
                    <?php foreach (session()->get('errors') as $error): ?>
                        <p><?= $error ?></p>
                    <?php endforeach ?>
                </div>
            <?php endif; ?>
            <?php if (session()->get('error')): ?>
                <div class="alert alert-danger text-white">
                    <p><?= session()->get('error') ?></p>
                </div>
            <?php endif; ?>
            <?php if (session()->get('message')): ?>
                <div class="alert alert-success text-white">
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
                                <input type="text" name="title" class="form-control" required placeholder="Contoh: Kucing Persia Peaknose" value="<?= esc($listing['title']) ?>">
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

                        <!-- Animal Details Section -->
                        <div class="bg-light p-4 rounded mb-3">
                            <h4 class="text-primary"><i class="fas fa-paw"></i> Animal Details</h4>
                            <div class="row">
                                <div class="col-sm-4">
                                    <label>Breed (Ras) *</label>
                                    <input type="text" name="breed" class="form-control" required value="<?= esc($animalDetail['breed']) ?>">
                                </div>
                                <div class="col-sm-4">
                                    <label>Age *</label>
                                    <input type="text" name="age" class="form-control" required placeholder="e.g. 2 Months" value="<?= esc($animalDetail['age']) ?>">
                                </div>
                                <div class="col-sm-4">
                                    <label>Gender *</label>
                                    <select name="gender" class="form-control" required>
                                        <option value="Male" <?= $animalDetail['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                                        <option value="Female" <?= $animalDetail['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Vaccination Status *</label>
                                    <select name="vaccination_status" class="form-control" required>
                                        <option value="Vaccinated" <?= $animalDetail['vaccination_status'] == 'Vaccinated' ? 'selected' : '' ?>>Vaccinated</option>
                                        <option value="Not Vaccinated" <?= $animalDetail['vaccination_status'] == 'Not Vaccinated' ? 'selected' : '' ?>>Not Vaccinated</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label>Weight (Kg)</label>
                                    <input type="text" name="weight_animal" class="form-control" value="<?= esc($animalDetail['weight']) ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Color</label>
                                    <input type="text" name="color" class="form-control" value="<?= esc($animalDetail['color']) ?>">
                                </div>
                            </div>

                            <!-- Image Upload Section -->
                            <div class="upload-container p-4 border rounded mt-3" style="border-style: dashed !important;">
                                <button type="button" class="btn btn-primary text-white mb-3" onclick="document.getElementById('file-input').click()">
                                    <i class="fas fa-upload"></i> Change Animal Photo (Optional)
                                </button>

                                <input type="file" id="file-input" name="image" style="display:none" accept="image/*">

                                <div class="preview-wrapper row">
                                    <?php if(isset($image) && $image['image_path']): ?>
                                        <div class="col-sm-6" id="image-preview-existing">
                                            <div class="preview-card">
                                                <img src="<?= base_url('upload/user/listing/animal/' . $image['image_path']) ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 5px;">
                                                <div class="file-info p-2">
                                                    <span class="file-name">Current Image</span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-xl btn-block">
                            Update Animal Listing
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