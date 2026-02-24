<?php $this->load->view('includes/header');?>
<?php $this->load->view('includes/sidebar');?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
       

        <div class="card">
            <h5 class="card-header d-flex justify-content-between align-items-center">
                Image List
                <a href="<?= base_url('Gallery/index') ?>" class="btn btn-primary btn-sm">
                    <i class="bx bx-plus me-1"></i>Add New Image
                </a>
            </h5>

            
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Image</th>
                            <th>Path / URL</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php if(!empty($images)): ?>
                            <?php foreach($images as $key => $image): ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>
                                    <td>
                                        <img src="<?= $image['image_path'] ?>" alt="Gallery Image" class="rounded" width="80" height="60" style="object-fit:cover;">
                                    </td>
                                    <td>
                                        <small class="text-muted" style="word-break:break-all;"><?= $image['image_path'] ?></small>
                                    </td>
                                    <td>
                                        <!-- Copy URL Button -->
                                        <button type="button"
                                            class="btn btn-info btn-sm me-1 copy-url-btn"
                                            data-url="<?= $image['image_path'] ?>"
                                            title="Copy URL">
                                            <i class="bx bx-copy me-1"></i>Copy URL
                                        </button>

                                        <!-- Edit Button -->
                                        <button type="button"
                                            class="btn btn-warning btn-sm me-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal<?= $image['id'] ?>"
                                            title="Edit Image">
                                            <i class="bx bx-edit me-1"></i>Edit
                                        </button>

                                        <!-- Delete Button -->
                                        <a href="<?= site_url('Gallery/delete/'.$image['id']) ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this image?');"
                                            title="Delete">
                                            <i class="bx bx-trash me-1"></i>Delete
                                        </a>
                                    </td>
                                </tr>

                                <!-- Edit Modal for this image -->
                                <div class="modal fade" id="editModal<?= $image['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $image['id'] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editModalLabel<?= $image['id'] ?>">Replace Image</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" action="<?= site_url('Gallery/update/'.$image['id']) ?>" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    <div class="text-center mb-3">
                                                        <img src="<?= $image['image_path'] ?>" alt="Current Image" class="img-thumbnail" style="max-height:180px; object-fit:cover;">
                                                        <p class="text-muted mt-2 mb-0" style="font-size:12px;">Current Image</p>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="form-label" for="new_image_<?= $image['id'] ?>"><b>Choose New Image:</b></label>
                                                        <input type="file" name="image_path" id="new_image_<?= $image['id'] ?>" class="form-control" accept="image/*" required>
                                                        <small class="text-muted">Allowed: gif, jpg, jpeg, png, webp. Max: 5MB.</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-warning"><i class="bx bx-save me-1"></i>Update Image</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Edit Modal -->

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">No images found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Toast notification for Copy URL -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="copyToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bx bx-check-circle me-1"></i> URL copied to clipboard!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
    // Copy URL to clipboard
    document.querySelectorAll('.copy-url-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var url = this.getAttribute('data-url');
            navigator.clipboard.writeText(url).then(function() {
                var toastEl = document.getElementById('copyToast');
                var toast = new bootstrap.Toast(toastEl, { delay: 2500 });
                toast.show();
            }).catch(function() {
                // Fallback for older browsers
                var tempInput = document.createElement('input');
                tempInput.value = url;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand('copy');
                document.body.removeChild(tempInput);
                var toastEl = document.getElementById('copyToast');
                var toast = new bootstrap.Toast(toastEl, { delay: 2500 });
                toast.show();
            });
        });
    });
</script>

<?php $this->load->view('includes/footer');?>
