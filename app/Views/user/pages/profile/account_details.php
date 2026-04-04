<?= $this->extend('user/base'); ?>
<?= $this->section('user_content'); ?>
<main class="main">
    <div class="page-header text-center" style="background-image: url('assets/images/page-header-bg.jpg')">
        <div class="container">
            <h1 class="page-title">Checkout<span>Shop</span></h1>
        </div><!-- End .container -->
    </div><!-- End .page-header -->
    <nav aria-label="breadcrumb" class="breadcrumb-nav">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Shop</a></li>
                <li class="breadcrumb-item active" aria-current="page">Checkout</li>
            </ol>
        </div><!-- End .container -->
    </nav><!-- End .breadcrumb-nav -->

    <div class="page-content">
        <div class="checkout">
            <div class="container">
                <div class="checkout-discount">
                </div><!-- End .checkout-discount -->
                <form action="<?= site_url('user/update_profile') ?> " method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row">
                        <div class="col-lg-9">
                            <h2 class="checkout-title">Profile Account</h2><!-- End .checkout-title -->
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>First Name *</label>
                                    <input type="text" class="form-control" name="first_name" value="<?= old('first_name', $user['first_name'] ?? '') ?>" required>
                                </div><!-- End .col-sm-6 -->

                                <div class="col-sm-6">
                                    <label>Last Name *</label>
                                    <input type="text" class="form-control" name="last_name" value="<?= old('last_name', $user['last_name'] ?? '') ?>" required>
                                </div><!-- End .col-sm-6 -->
                            </div><!-- End .row -->

                            <label>Date of Birth</label>
                            <input type="date" class="form-control" name="date_of_birth" value="<?= old('date_of_birth', $user['date_of_birth'] ?? '') ?>">

                            <!-- <label>Country *</label>
                            <input type="text" class="form-control" name="state"  required> -->

                            <label>Street address *</label>
                            <input type="text" class="form-control" name="street" placeholder="House number and Street name" required value="<?= old('street', $user['street'] ?? '') ?>">
                            <!-- <input type="text" class="form-control" name="street"  placeholder="Appartments, suite, unit etc ..." required> -->

                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Town / City *</label>
                                    <input type="text" class="form-control" name="city" required value="<?= old('city', $user['city'] ?? '') ?>">
                                </div><!-- End .col-sm-6 -->

                                <div class="col-sm-6">
                                    <label>State / County *</label>
                                    <input type="text" class="form-control" name="state" required value="<?= old('state', $user['state'] ?? '') ?>">
                                </div><!-- End .col-sm-6 -->
                            </div><!-- End .row -->

                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Postcode / ZIP *</label>
                                    <input type="text" class="form-control" name="postal_code" required value="<?= old('postal_code', $user['postal_code'] ?? '') ?>">
                                </div><!-- End .col-sm-6 -->

                                <div class="col-sm-6">
                                    <label>Phone *</label>
                                    <input type="tel" class="form-control" name="phone_number" required value="<?= old('phone_number', $user['phone_number'] ?? '') ?>">
                                </div><!-- End .col-sm-6 -->
                            </div><!-- End .row -->

                            <!-- <label>Email address *</label>
                            <input type="email" class="form-control" required> -->

                            <!-- <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="checkout-create-acc">
                                <label class="custom-control-label" for="checkout-create-acc">Create an account?</label>
                            </div> -->
                            <!-- End .custom-checkbox -->

                            <!-- <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="checkout-diff-address">
                                <label class="custom-control-label" for="checkout-diff-address">Ship to a different address?</label>
                            </div> -->
                            <!-- End .custom-checkbox -->

                            <!-- <label>Order notes (optional)</label>
                            <textarea class="form-control" cols="30" rows="4" placeholder="Notes about your order, e.g. special notes for delivery"></textarea> -->
                            <div class="col-lg-3">
                                <div class="summary profile-preview-panel">
                                    <h3 class="summary-title text-center">Profile Picture</h3>
                                    <div class="profile-picture-container text-center">

                                        <input type="file" name="profile_picture" id="profile_picture_input"
                                         style="display: none;">

                                        <div class="profile-circle">
                                            <img src="<?= base_url('img/user/profile/' . ($user['profile_picture'] ?? 'default.jpg')) ?>"
                                                alt="User Profile" id="profile-img-preview">

                                            <a href="javascript:void(0);" class="edit-profile-overlay"
                                                onclick="document.getElementById('profile_picture_input').click();">
                                                <i class="fas fa-pencil-alt"></i>
                                                <span>Insert Picture</span>
                                            </a>
                                        </div>

                                        <small id="file-name-help" class="form-text text-muted mt-1"></small>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" name="submit" class="btn btn-outline-primary-2 btn-order btn-block">
                                <span class="btn-text">Update Profile</span>
                                <span class="btn-hover-text">Confirm</span>
                            </button>
                        </div><!-- End .col-lg-9 -->

                    </div><!-- End .row -->
                </form>
            </div><!-- End .container -->
        </div><!-- End .checkout -->
    </div><!-- End .page-content -->
</main><!-- End .main -->
<?= $this->endSection(); ?>