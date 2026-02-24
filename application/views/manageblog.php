<?php $this->load->view('includes/header');?>
<?php $this->load->view('includes/sidebar');?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">Manage Blogs</h4>

        <div class="card">
            <h5 class="card-header d-flex justify-content-between align-items-center">
                Blog List
                <a href="<?= base_url('Blog/index') ?>" class="btn btn-primary btn-sm">Add New Blog</a>
            </h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Featured Image</th>
                            <th>Title</th>
                            <th>Meta Title</th>
                            <th>Meta Description</th>
                            <th>Meta Keyword</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php if(!empty($blogs)): ?>
                            <?php foreach($blogs as $key => $blog): ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>
                                    <td>
                                        <?php if(!empty($blog['featured_image'])): 
                                            $img_src = $blog['featured_image'];
                                            if (!filter_var($img_src, FILTER_VALIDATE_URL)) {
                                                $img_src = base_url('uploads/blog_images/'.$img_src);
                                            }
                                        ?>
                                            <img src="<?= $img_src ?>" alt="Blog Image" class="rounded" width="50">
                                        <?php else: ?>
                                            <span class="badge bg-label-secondary">No Image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?= character_limiter($blog['blog_title'], 20) ?></strong></td>
                                    <td><?= !empty($blog['meta_title']) ? htmlspecialchars($blog['meta_title']) : '<span class="badge bg-label-warning text-dark">Empty</span>' ?></td>
                                    <td><?= !empty($blog['meta_description']) ? htmlspecialchars($blog['meta_description']) : '<span class="badge bg-label-warning text-dark">Empty</span>' ?></td>
                                    <td><?= !empty($blog['meta_keyword']) ? htmlspecialchars($blog['meta_keyword']) : '<span class="badge bg-label-warning text-dark">Empty</span>' ?></td>
                                    <td>
                                           
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="<?= site_url('Blog/edit/'.$blog['id']) ?>">
                                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                                </a>
                                                <a class="dropdown-item" href="<?= site_url('Blog/delete/'.$blog['id']) ?>" onclick="return confirm('Are you sure you want to delete this blog?');">
                                                    <i class="bx bx-trash me-1"></i> Delete
                                                </a>
                                                <a class="dropdown-item" href="<?= site_url('Blog/view/'.$blog['id']) ?>">
                                                    <i class="bx bx-show me-1"></i> View
                                                </a>
                                            </div>
                                        </div>
                                  


                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No blogs found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- ✅ Success Modal -->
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

<?php $this->load->view('includes/footer');?>
