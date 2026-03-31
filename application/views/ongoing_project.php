<?php $this->load->view('includes/header');?>
<?php $this->load->view('includes/sidebar');?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
       

        <div class="row">
            <div class="col-xxl">
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Add New Image</h5>
                    </div>
                    <div class="card-body">
                        <!-- Session messages -->
                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger text-center">
                                <?= $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="<?php echo site_url('Ongoingproject/save'); ?>" enctype="multipart/form-data" multiple>
                            
                            <div class="form-group mb-3">
                                <label class="form-label" for="gallery_image"><b>Choose Image:</b></label>
                                <input type="file" name="image_path" id="gallery_image" class="form-control" required>
                                <small class="text-muted">Allowed types: gif, jpg, jpeg, png, webp. Max size: 5MB.</small>
                            </div>

                            <div class="row justify-content-start mt-4">
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="modal fade" id="SuccessModal" tabindex="-1" aria-labelledby="SuccessModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="SuccessModalLabel">Success</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex justify-content-center align-items-center gap-2 text-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="green" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03a.75.75 0 0 0 1.07 0l3.992-3.993a.75.75 0 1 0-1.06-1.06L7.5 9.44 5.525 7.465a.75.75 0 1 0-1.06 1.06l2.505 2.505z"/>
                        </svg>
                        <span style="color: green;"> <?= $this->session->flashdata('success'); ?></span>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var SuccessModal = new bootstrap.Modal(document.getElementById('SuccessModal'));
                SuccessModal.show();
            });
        </script>
    <?php endif; ?>

    <!-- / Content -->
    <?php $this->load->view('includes/footer');?>
</div>
