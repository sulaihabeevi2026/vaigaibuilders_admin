<?php $this->load->view('includes/header');?>
<?php $this->load->view('includes/sidebar');?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Dashboard /</span> Manage Complete Mappings</h4>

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

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Mapped Projects List (Complete)</h5>
                <a href="<?= base_url('Completedproject/imageblog') ?>" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i> New Mapping
                </a>
            </div>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image Title (Category)</th>
                            <th>Mapped Images</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php if(!empty($mappings)): ?>
                            <?php foreach($mappings as $key => $mapping): ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>
                                    <td><strong><?= htmlspecialchars($mapping['image_title']) ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php 
                                            $imgs = explode(',', $mapping['images']);
                                            $count = count($imgs);
                                            foreach(array_slice($imgs, 0, 4) as $img_path): ?>
                                                <img src="<?= $img_path ?>" class="rounded shadow-sm border" width="45" height="45" style="object-fit:cover;">
                                            <?php endforeach; ?>
                                            <?php if($count > 4): ?>
                                                <span class="badge bg-label-primary">+<?= $count - 4 ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <!-- Edit Action -->
                                            <a href="<?= site_url('Completedproject/edit_mapping/'.$mapping['category_id']) ?>" 
                                               class="btn btn-sm btn-outline-warning" 
                                               title="Edit Mapping">
                                                <i class="bx bx-edit-alt"></i> Edit
                                            </a>

                                            <!-- Delete Action -->
                                            <a href="<?= site_url('Completedproject/delete_mapping/'.$mapping['category_id']) ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Are you sure you want to delete all mappings for this category?');"
                                               title="Delete Mapping">
                                                <i class="bx bx-trash"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">No mappings found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php $this->load->view('includes/footer');?>
</div>
