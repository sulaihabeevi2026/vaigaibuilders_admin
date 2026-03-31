<?php $this->load->view('includes/header');?>
<?php $this->load->view('includes/sidebar');?>

<style>
    .custom-dropdown-container {
        position: relative;
    }
    .custom-dropdown-list {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1000;
        background: white;
        border: 1px solid #d9dee3;
        border-radius: 0.375rem;
        max-height: 300px;
        overflow-y: auto;
        display: none;
        box-shadow: 0 0.5rem 1.5rem rgba(161, 172, 184, 0.45);
    }
    .custom-dropdown-item {
        padding: 0.75rem 1rem;
        cursor: pointer;
        transition: all 0.2s;
        border-bottom: 1px solid #f5f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .custom-dropdown-item:last-child {
        border-bottom: none;
    }
    .custom-dropdown-item:hover {
        background-color: #f5f5f9;
    }
    .custom-dropdown-item.selected {
        background-color: #e7e7ff;
        border-left: 4px solid #696cff;
    }
    .dropdown-thumb {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 6px;
        margin-right: 12px;
        border: 1px solid #eee;
    }
    .selection-badge {
        background: #696cff;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 10px;
    }
    .selected .selection-badge {
        display: flex;
    }
    .selected-count-tag {
        font-size: 0.8rem;
        padding: 2px 8px;
        background: #696cff;
        color: white;
        border-radius: 12px;
        margin-left: 8px;
    }
    .preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
        gap: 10px;
        padding-top: 10px;
    }
    .preview-item {
        position: relative;
        aspect-ratio: 1;
    }
    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .remove-selected {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #ff3e1d;
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 10px;
    }
</style>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Dashboard /</span> 
            <?= isset($selected_category) ? 'Edit Complete Mapping' : 'Complete Project Mapping' ?>
        </h4>

        <form action="<?= site_url('Completedproject/save_mapping') ?>" method="POST">
            <div class="row">
                <!-- Step 1: Select Category -->
                <div class="col-md-5">
                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">1. Choose Category</h5>
                            <i class="bx bx-category-alt fs-4 text-primary"></i>
                        </div>
                        <div class="card-body">
                            <div class="custom-dropdown-container">
                                <label class="form-label fw-bold">Project / Image Title:</label>
                                <input type="text" id="categoryInput" class="form-control form-control-lg" 
                                       placeholder="Select one project..." readonly 
                                       value="<?= isset($selected_category) ? htmlspecialchars($selected_category->image_title) : '' ?>"
                                       style="cursor: <?= isset($selected_category) ? 'not-allowed' : 'pointer' ?>; background: #fff;"
                                       <?= isset($selected_category) ? 'disabled' : '' ?>>
                                <input type="hidden" name="category_id" id="categoryId" 
                                       value="<?= isset($selected_category) ? $selected_category->id : '' ?>" required>
                                
                                <?php if(!isset($selected_category)): ?>
                                <div class="custom-dropdown-list shadow" id="categoryList">
                                    <?php if(!empty($categories)): ?>
                                        <?php foreach($categories as $cat): ?>
                                            <div class="custom-dropdown-item cat-item" data-id="<?= $cat->id ?>" data-name="<?= htmlspecialchars($cat->image_title) ?>">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-3">
                                                       <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-folder"></i></span>
                                                    </div>
                                                    <span><?= $cat->image_title ?></span>
                                                </div>
                                                <i class="bx bx-chevron-right text-muted"></i>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="p-3 text-muted text-center">No categories found.</div>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Select Multiple Images -->
                <div class="col-md-7">
                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">2. Select Multiple Images <span id="selectedCount" class="badge bg-secondary ms-2 d-none">0</span></h5>
                            <i class="bx bx-images fs-4 text-primary"></i>
                        </div>
                        <div class="card-body">
                            <div class="custom-dropdown-container">
                                <label class="form-label fw-bold">Select from Website Image Gallery:</label>
                                <div id="imageInputPlaceholder" class="form-control form-control-lg d-flex align-items-center justify-content-between" style="cursor: pointer; background: #fff; min-height: 50px;">
                                    <span class="text-muted" id="imgPlaceholderText">Click to select multiple images...</span>
                                    <div id="miniThumbs" class="d-flex gap-1 overflow-hidden"></div>
                                </div>

                                <div class="custom-dropdown-list shadow" id="imageList" style="width: 100%;">
                                    <div class="p-2 border-bottom d-flex justify-content-between align-items-center bg-light sticky-top">
                                        <small class="text-muted fw-bold">GALLERY IMAGES</small>
                                        <button type="button" class="btn btn-xs btn-outline-danger" id="clearImages">Clear All</button>
                                    </div>
                                    <?php if(!empty($images)): ?>
                                        <?php 
                                        $selected_ids = isset($selected_images) ? $selected_images : [];
                                        foreach($images as $img): 
                                            $is_selected = in_array($img['id'], $selected_ids);
                                        ?>
                                            <div class="custom-dropdown-item img-item <?= $is_selected ? 'selected' : '' ?>" 
                                                 data-id="<?= $img['id'] ?>" 
                                                 data-url="<?= $img['image_path'] ?>">
                                                <div class="d-flex align-items-center">
                                                    <img src="<?= $img['image_path'] ?>" class="dropdown-thumb" alt="Item">
                                                    <span class="text-dark">Image ID: <?= $img['id'] ?></span>
                                                </div>
                                                <div class="selection-badge"><i class="bx bx-check"></i></div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="p-4 text-muted text-center">No gallery images found.</div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Image ID inputs will be appended here -->
                            <div id="hiddenImageInputs"></div>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Confirmation & Submit -->
                <div class="col-12">
                    <div class="card bg-label-primary shadow-none border-dashed">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="mb-1 text-primary">Final Summary</h6>
                                <p class="mb-0" id="summaryText">Please select a category and at least one image.</p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="<?= site_url('Completedproject/manage_mapping') ?>" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                                    <i class="bx bx-save me-1"></i> <?= isset($selected_category) ? 'Update Mapping' : 'Save Mapping' ?>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Full Preview Grid -->
                    <div id="fullPreview" class="mt-4 d-none">
                        <h6 class="fw-bold mb-3">Selected Images Preview:</h6>
                        <div class="preview-grid" id="previewGrid"></div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- jQuery & Logic -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            let selectedImages = new Map(); // Store id -> url

            // Initialize if editing
            $('.img-item.selected').each(function() {
                selectedImages.set($(this).data('id'), $(this).data('url'));
            });
            if(selectedImages.size > 0) updateImageDisplay();

            // --- Category Logic (Single Selection) ---
            $('#categoryInput').on('click', function(e) {
                if($(this).is(':disabled')) return;
                e.stopPropagation();
                $('.custom-dropdown-list').not('#categoryList').hide();
                $('#categoryList').slideToggle(200);
            });

            $('.cat-item').on('click', function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                
                $('#categoryId').val(id);
                $('#categoryInput').val(name);
                $('#categoryList').hide();
                validateForm();
            });

            // --- Image Logic (Multiple Selection) ---
            $('#imageInputPlaceholder').on('click', function(e) {
                e.stopPropagation();
                $('.custom-dropdown-list').not('#imageList').hide();
                $('#imageList').slideToggle(200);
            });

            $('.img-item').on('click', function(e) {
                e.stopPropagation();
                const id = $(this).data('id');
                const url = $(this).data('url');

                if($(this).hasClass('selected')) {
                    $(this).removeClass('selected');
                    selectedImages.delete(id);
                } else {
                    $(this).addClass('selected');
                    selectedImages.set(id, url);
                }
                
                updateImageDisplay();
            });

            $('#clearImages').on('click', function(e) {
                e.stopPropagation();
                $('.img-item').removeClass('selected');
                selectedImages.clear();
                updateImageDisplay();
            });

            function updateImageDisplay() {
                const count = selectedImages.size;
                $('#selectedCount').text(count).toggleClass('d-none', count === 0);
                
                if(count > 0) {
                    $('#imgPlaceholderText').addClass('d-none');
                    $('#fullPreview').removeClass('d-none');
                } else {
                    $('#imgPlaceholderText').removeClass('d-none');
                    $('#fullPreview').addClass('d-none');
                }

                // Update Grid & Inputs
                let gridHtml = '';
                let miniHtml = '';
                let inputHtml = '';
                
                selectedImages.forEach((url, id) => {
                    gridHtml += `
                        <div class="preview-item">
                            <img src="${url}">
                            <div class="remove-selected" onclick="removeImage(${id})"><i class="bx bx-x"></i></div>
                        </div>`;
                    
                    miniHtml += `<img src="${url}" class="rounded" style="width:30px; height:30px; object-fit:cover; border:1px solid #eee;">`;
                    inputHtml += `<input type="hidden" name="image_ids[]" value="${id}">`;
                });

                $('#previewGrid').html(gridHtml);
                $('#miniThumbs').html(miniHtml);
                $('#hiddenImageInputs').html(inputHtml);
                
                validateForm();
            }

            // Expose remove function to window for the onclick handler
            window.removeImage = function(id) {
                $(`.img-item[data-id="${id}"]`).removeClass('selected');
                selectedImages.delete(id);
                updateImageDisplay();
            };

            function validateForm() {
                const catSet = $('#categoryId').val() !== '';
                const imgsSet = selectedImages.size > 0;
                const catName = $('#categoryInput').val() || '...';
                
                if(catSet && imgsSet) {
                    $('#summaryText').html(`Mapping <span class="fw-bold text-primary">${selectedImages.size} images</span> to <span class="fw-bold text-primary">${catName}</span>`);
                    $('#submitBtn').prop('disabled', false);
                } else {
                    $('#summaryText').text('Please select a category and at least one image.');
                    $('#submitBtn').prop('disabled', true);
                }
            }

            // Global click to close
            $(document).on('click', function() {
                $('.custom-dropdown-list').hide();
            });
        });
    </script>

    <?php $this->load->view('includes/footer');?>
</div>
