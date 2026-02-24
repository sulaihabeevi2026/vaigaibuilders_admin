<?php $this->load->view('includes/header');?>
<?php $this->load->view('includes/sidebar');?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">View Blog</h4>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><?= htmlspecialchars($blog['blog_title']) ?></h5>
                <div>
                    <a href="<?= base_url('Blog/edit/'.$blog['id']) ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="<?= base_url('Blog/manage') ?>" class="btn btn-secondary btn-sm">Back to List</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <?php if(!empty($blog['featured_image'])): ?>
                            <img src="<?= $blog['featured_image'] ?>" alt="Blog Image" class="img-fluid rounded mb-3">
                        <?php else: ?>
                            <div class="bg-light text-center py-5 rounded mb-3">No Image Available</div>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <h6>SEO Metadata</h6>
                            <p><strong>Meta Title:</strong> <?= htmlspecialchars($blog['meta_title']) ?></p>
                            <p><strong>Meta Description:</strong> <?= htmlspecialchars($blog['meta_description']) ?></p>
                            <p><strong>Meta Keywords:</strong> <?= htmlspecialchars($blog['meta_keyword']) ?></p>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h6>Blog Content</h6>
                        <div class="blog-content border p-3 rounded">
                            <?= $blog['blog_editor'] ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('includes/footer');?>
