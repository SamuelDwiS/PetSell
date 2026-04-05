<?= $this->extend('user/base') ?>
<?= $this->section('user_content') ?>

<main class="main">
	<div class="page-header text-center" style="background-image: url('resource/assets/images/page-header-bg.jpg')">
		<div class="container">
			<h1 class="page-title">My Account<span>Shop</span></h1>
		</div><!-- End .container -->
	</div><!-- End .page-header -->
	<nav aria-label="breadcrumb" class="breadcrumb-nav mb-3">
		<div class="container">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="index.html">Home</a></li>
				<!-- <li class="breadcrumb-item"><a href="#">Shop</a></li> -->
				<li class="breadcrumb-item active" aria-current="page">My Account</li>
			</ol>
		</div><!-- End .container -->
	</nav><!-- End .breadcrumb-nav -->

	<div class="page-content">
		<div class="dashboard">
			<div class="container">
				<div class="row">
					<aside class="col-md-4 col-lg-3">
						<ul class="nav nav-dashboard flex-column mb-3 mb-md-0" role="tablist">
							<li class="nav-item">
								<a class="nav-link active" id="tab-dashboard-link" data-toggle="tab" href="#tab-dashboard" role="tab" aria-controls="tab-dashboard" aria-selected="true">Dashboard</a>
							</li>
							<!-- <li class="nav-item">
								        <a class="nav-link" id="tab-orders-link" data-toggle="tab" href="#tab-orders" role="tab" aria-controls="tab-orders" aria-selected="false">Orders</a>
								    </li> -->
							<li class="nav-item">
								<a class="nav-link" id="tab-downloads-link" data-toggle="tab" href="#tab-orders" role="tab" aria-controls="tab-downloads" aria-selected="false">Listings</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="tab-address-link" data-toggle="tab" href="#tab-address" role="tab" aria-controls="tab-address" aria-selected="false">Profile Account</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="tab-account-link" data-toggle="tab" href="#tab-account" role="tab" aria-controls="tab-account" aria-selected="false">Account Details</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="#">Sign Out</a>
							</li>
						</ul>
					</aside><!-- End .col-lg-3 -->

					<div class="col-md-8 col-lg-9">
						<div class="tab-content">
							<div class="tab-pane fade show active" id="tab-dashboard" role="tabpanel" aria-labelledby="tab-dashboard-link">
								<p>Hello <span class="font-weight-normal text-dark">User</span> (not <span class="font-weight-normal text-dark">User</span>? <a href="#">Log out</a>)
									<br>
									From your account dashboard you can view your <a href="#tab-orders" class="tab-trigger-link link-underline">recent orders</a>, manage your <a href="#tab-address" class="tab-trigger-link">shipping and billing addresses</a>, and <a href="#tab-account" class="tab-trigger-link">edit your password and account details</a>.
								</p>
							</div><!-- .End .tab-pane -->

							<div class="tab-pane fade" id="tab-orders" role="tabpanel" aria-labelledby="tab-orders-link">
								<?php if (empty($listings)): ?>
									<p>Anda belum memiliki listing iklan.</p>
									<a href="<?= site_url('user/add_listing') ?>" class="btn btn-outline-primary-2">
										<span>BUAT IKLAN SEKARANG</span><i class="icon-long-arrow-right"></i>
									</a>
								<?php else: ?>
									<div class="table-responsive">
										<table class="table table-wishlist table-mobile">
											<thead>
												<tr>
													<th>Product</th>
													<th>Price</th>
													<th>Type</th>
													<th>Status</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($listings as $item): ?>
													<tr>
														<td class="product-col"  style="width: 40%;" >
															<div class="product">
																<figure class="product-media">
																	<a href="#">
																		<?php
																		// Logika penentuan folder gambar berdasarkan tipe
																		$folder = ($item['listing_type'] === 'animal') ? 'animal' : 'product';
																		// Gunakan gambar default jika file tidak ditemukan
																		$imagePath = base_url("upload/user/listing/{$folder}/" . ($item['image_path'] ?? 'default.jpg'));
																		?>
																		<img src="<?= $imagePath ?>" alt="Product image" style="width: 60px; height: 60px; object-fit: cover;">
																	</a>
																</figure>
																<h3 class="product-title">
																	<a href="#"><?= esc($item['title']) ?></a>
																</h3>
															</div>
														</td>
														<td class="price-col">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
														<td class="stock-col">
															<span class="badge <?= ($item['listing_type'] === 'animal') ? 'badge-info' : 'badge-primary' ?> text-white p-2">
																<?= ucfirst($item['listing_type']) ?>
															</span>
														</td>
														<td class="stock-col">
															<span class="<?= ($item['listing_status'] === 'available') ? 'in-stock' : 'out-of-stock' ?>">
																<?= ucfirst($item['listing_status']) ?>
															</span>
														</td>
														<td class="action-col">
															<div class="dropdown">
																<button class="btn btn-outline-primary-2" id="review-<?= $item['listing_id'] ?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																	Aksi <i class="icon-list-alt"></i>
																</button>
																<div class="dropdown-menu" aria-labelledby="review-<?= $item['listing_id'] ?>">
																	<a class="dropdown-item" href="<?= site_url('user/edit_listing/' . $item['listing_id']) ?>">Edit</a>
																	<div class="dropdown-divider"></div>
																	<a class="dropdown-item text-danger" href="<?= site_url('user/delete_listing/' . $item['listing_id']) ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus iklan ini?')">Hapus</a>
																</div>
															</div>
														</td>
													</tr>
												<?php endforeach; ?>
											</tbody>
										</table>
									</div>
									<a href="<?= site_url('user/add_listing') ?>" class="btn btn-primary mt-2">
										<i class="icon-plus"></i> Tambah Listing Baru
									</a>
								<?php endif; ?>
							</div>


							<div class="tab-pane fade" id="tab-downloads" role="tabpanel" aria-labelledby="tab-downloads-link">
								<p>No downloads available yet.</p>
								<a href="category.html" class="btn btn-outline-primary-2"><span>GO SHOP</span><i class="icon-long-arrow-right"></i></a>
							</div><!-- .End .tab-pane -->

							<div class="tab-pane fade" id="tab-address" role="tabpanel" aria-labelledby="tab-address-link">
								<p>The following addresses will be used on the checkout page by default.</p>

								<div class="row">
									<div class="col-lg-6">
										<div class="card card-dashboard">
											<div class="card-body">
												<h3 class="card-title">Profile Account</h3><!-- End .card-title -->

												<p>
													<?php
														$streetCity = array_filter([$user['street'] ?? '', $user['city'] ?? '']);
														$profileDetails = array_filter([
															trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')),
															$user['date_of_birth'] ?? '',
															implode(', ', $streetCity),
															$user['state'] ?? '',
															$user['phone_number'] ?? '',
															$user['postal_code'] ?? ''
														]);

														if (!empty($profileDetails)) {
															foreach ($profileDetails as $detail) {
																echo esc($detail) . '<br>';
															}
														} else {
															echo 'Belum ada data profil.<br>';
														}
													?>
													<a href="<?= site_url('user/profile_account') ?>">Edit <i class="icon-edit"></i></a>
												</p>
											</div><!-- End .card-body -->
										</div><!-- End .card-dashboard -->
									</div><!-- End .col-lg-6 -->

									<div class="col-lg-6">
										<div class="card card-dashboard">
											<div class="card-body">
												<h3 class="card-title">Shipping Address</h3><!-- End .card-title -->

												<p>You have not set up this type of address yet.<br>
													<a href="#">Edit <i class="icon-edit"></i></a>
												</p>
											</div><!-- End .card-body -->
										</div><!-- End .card-dashboard -->
									</div><!-- End .col-lg-6 -->
								</div><!-- End .row -->
							</div>

							<div class="tab-pane fade" id="tab-account" role="tabpanel" aria-labelledby="tab-account-link">
								<form action="#">
									<div class="row">
										<div class="col-sm-6">
											<label>First Name *</label>
											<input type="text" class="form-control" required>
										</div><!-- End .col-sm-6 -->

										<div class="col-sm-6">
											<label>Last Name *</label>
											<input type="text" class="form-control" required>
										</div><!-- End .col-sm-6 -->
									</div><!-- End .row -->

									<label>Display Name *</label>
									<input type="text" class="form-control" required>
									<small class="form-text">This will be how your name will be displayed in the account section and in reviews</small>

									<label>Email address *</label>
									<input type="email" class="form-control" required>

									<label>Current password (leave blank to leave unchanged)</label>
									<input type="password" class="form-control">

									<label>New password (leave blank to leave unchanged)</label>
									<input type="password" class="form-control">

									<label>Confirm new password</label>
									<input type="password" class="form-control mb-2">

									<button type="submit" class="btn btn-outline-primary-2">
										<span>SAVE CHANGES</span>
										<i class="icon-long-arrow-right"></i>
									</button>
								</form>
							</div><!-- .End .tab-pane -->
						</div>
					</div><!-- End .col-lg-9 -->
				</div><!-- End .row -->
			</div><!-- End .container -->
		</div><!-- End .dashboard -->
	</div><!-- End .page-content -->
</main><!-- End .main -->

<?= $this->endSection() ?>