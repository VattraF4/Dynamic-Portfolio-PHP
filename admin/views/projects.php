<form method="POST" enctype="multipart/form-data">
    <div class="form-section">
        <h3><i class="fas fa-briefcase"></i> Projects</h3>
        <p>Showcase your best work</p>
        
        <div id="projects-container">
            <?php if (!empty($projects)): ?>
                <?php foreach ($projects as $index => $project): ?>
                <div class="array-item">
                    <div class="item-number"><?php echo $index + 1; ?></div>
                    <div class="item-header">
                        <h4>Project #<?php echo $index + 1; ?></h4>
                        <?php if (count($projects) > 1): ?>
                        <button type="submit" name="remove_project" value="<?php echo $index; ?>" 
                                class="remove-btn" title="Remove this project">
                            <i class="fas fa-times"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Project form fields here -->
                    <div class="form-group">
                        <label>Project Image</label>
                        
                        <?php if (!empty($project['image'])): ?>
                        <div class="image-preview-container">
                            <img src="../../<?php echo htmlspecialchars($project['image']); ?>" 
                                 class="image-preview" 
                                 alt="Project Image">
                        </div>
                        <?php endif; ?>
                        
                        <div class="file-upload-group">
                            <label class="file-label">
                                <i class="fas fa-upload"></i> Upload Project Image
                                <input type="file" name="project_image_upload[]" 
                                       class="file-input" 
                                       accept=".jpg,.jpeg,.png,.gif,.webp">
                            </label>
                            <small>Max 5MB | JPG, PNG, GIF, WebP</small>
                        </div>
                        
                        <input type="text" name="project_image[]" 
                               class="form-control mt-3"
                               value="<?php echo htmlspecialchars($project['image'] ?? 'assets/images/projects/default.jpg'); ?>"
                               placeholder="Or enter image URL">
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="action-buttons">
            <button type="submit" name="add_project" value="1" class="btn btn-info">
                <i class="fas fa-plus"></i> Add Another Project
            </button>
            <button type="submit" name="projects_info" value="1" class="btn btn-primary">
                <i class="fas fa-save"></i> Save All Projects
            </button>
        </div>
    </div>
</form>