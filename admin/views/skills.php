<form method="POST">
    <div class="form-section">
        <h3><i class="fas fa-star"></i> Skills</h3>
        <p>Add your skills with proficiency percentage (0-100%)</p>
        
        <div id="skills-container">
            <?php if (!empty($skills)): ?>
                <?php foreach ($skills as $index => $skill): ?>
                <div class="array-item">
                    <div class="item-number"><?php echo $index + 1; ?></div>
                    <div class="item-header">
                        <h4>Skill #<?php echo $index + 1; ?></h4>
                        <?php if (count($skills) > 1): ?>
                        <button type="submit" name="remove_skill" value="<?php echo $index; ?>" 
                                class="remove-btn" title="Remove this skill">
                            <i class="fas fa-times"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Skill Name *</label>
                            <input type="text" name="skill_name[]" 
                                   class="form-control" required
                                   value="<?php echo htmlspecialchars($skill['name']); ?>"
                                   placeholder="e.g., HTML5, React, Photoshop">
                        </div>
                        
                        <div class="form-group">
                            <label>Proficiency (0-100%) *</label>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <input type="range" name="skill_percentage[]" 
                                       class="form-control" min="0" max="100" required
                                       value="<?php echo htmlspecialchars($skill['percentage']); ?>"
                                       style="flex: 1;"
                                       oninput="this.nextElementSibling.value = this.value + '%'">
                                <span style="min-width: 50px; font-weight: bold; color: #3498db;">
                                    <?php echo $skill['percentage']; ?>%
                                </span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 12px; color: #6c757d; margin-top: 5px;">
                                <span>Beginner</span>
                                <span>Intermediate</span>
                                <span>Expert</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Category</label>
                            <select name="skill_category[]" class="form-control">
                                <?php foreach ($skillCategories as $value => $label): ?>
                                <option value="<?php echo $value; ?>" 
                                    <?php echo ($skill['category'] ?? 'technical') == $value ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Color</label>
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <input type="color" name="skill_color[]" 
                                       value="<?php echo htmlspecialchars($skill['color'] ?? '#3498db'); ?>"
                                       style="width: 60px; height: 40px; cursor: pointer;">
                                <input type="text" name="skill_color[]" 
                                       class="form-control"
                                       value="<?php echo htmlspecialchars($skill['color'] ?? '#3498db'); ?>"
                                       placeholder="#3498db"
                                       style="flex: 1;">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Icon Class *</label>
                            <div class="icon-selector">
                                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                                    <input type="text" name="skill_icon[]" 
                                           class="form-control" required
                                           value="<?php echo htmlspecialchars($skill['icon']); ?>"
                                           placeholder="e.g., fab fa-html5">
                                    <div class="icon-preview">
                                        <i class="<?php echo htmlspecialchars($skill['icon']); ?>"></i>
                                    </div>
                                </div>
                                <div class="icon-suggestions">
                                    <small style="display: block; margin-bottom: 5px; color: #6c757d;">
                                        Quick pick:
                                    </small>
                                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                        <?php foreach ($iconSuggestions as $icon): ?>
                                        <button type="button" class="icon-btn 
                                            <?php echo $icon == $skill['icon'] ? 'active' : ''; ?>"
                                            data-icon="<?php echo $icon; ?>"
                                            onclick="selectIcon(this, <?php echo $index; ?>)">
                                            <i class="<?php echo $icon; ?>"></i>
                                        </button>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <small style="color: #6c757d; display: block; margin-top: 5px;">
                                    Use FontAwesome classes. Prefix with "fab" for brands, "fas" for solid.
                                </small>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="skill_description[]" 
                                      class="form-control" rows="2"
                                      placeholder="Short description of this skill"><?php 
                                echo htmlspecialchars($skill['description'] ?? ''); 
                            ?></textarea>
                        </div>
                    </div>
                    
                    <!-- Skill Preview -->
                    <div class="skill-preview" style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                        <h5 style="margin-bottom: 10px; color: #495057;">Preview:</h5>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 50px; height: 50px; background: <?php echo $skill['color'] ?? '#3498db'; ?>; 
                                      border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                                <i class="<?php echo htmlspecialchars($skill['icon']); ?>"></i>
                            </div>
                            <div style="flex: 1;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                    <strong><?php echo htmlspecialchars($skill['name']); ?></strong>
                                    <span><?php echo $skill['percentage']; ?>%</span>
                                </div>
                                <div style="height: 8px; background: #e9ecef; border-radius: 4px; overflow: hidden;">
                                    <div style="height: 100%; width: <?php echo $skill['percentage']; ?>%; 
                                          background: <?php echo $skill['color'] ?? '#3498db'; ?>;"></div>
                                </div>
                                <?php if (!empty($skill['description'])): ?>
                                <p style="margin-top: 8px; font-size: 0.9rem; color: #6c757d;">
                                    <?php echo htmlspecialchars($skill['description']); ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default empty skill row -->
                <div class="array-item">
                    <div class="item-number">1</div>
                    <div class="item-header">
                        <h4>Skill #1</h4>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Skill Name *</label>
                            <input type="text" name="skill_name[]" 
                                   class="form-control" required
                                   placeholder="e.g., HTML5, React, Photoshop">
                        </div>
                        
                        <div class="form-group">
                            <label>Proficiency (0-100%) *</label>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <input type="range" name="skill_percentage[]" 
                                       class="form-control" min="0" max="100" required
                                       value="85"
                                       style="flex: 1;"
                                       oninput="this.nextElementSibling.value = this.value + '%'">
                                <span style="min-width: 50px; font-weight: bold; color: #3498db;">85%</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- ... rest of default skill fields ... -->
                </div>
            <?php endif; ?>
        </div>
        
        <div class="action-buttons">
            <button type="submit" name="add_skill" value="1" class="btn btn-info">
                <i class="fas fa-plus"></i> Add Another Skill
            </button>
            <button type="submit" name="skills_info" value="1" class="btn btn-primary">
                <i class="fas fa-save"></i> Save All Skills
            </button>
        </div>
    </div>
    
    <div class="action-buttons">
        <a href="?tab=social" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back: Social Links
        </a>
        <a href="?tab=projects" class="btn btn-secondary">
            <i class="fas fa-arrow-right"></i> Next: Projects
        </a>
    </div>
</form>

<script>
function selectIcon(button, index) {
    const icon = button.getAttribute('data-icon');
    const iconInputs = document.querySelectorAll('input[name="skill_icon[]"]');
    const previews = document.querySelectorAll('.icon-preview i');
    
    if (iconInputs[index] && previews[index]) {
        iconInputs[index].value = icon;
        previews[index].className = icon;
    }
    
    // Update active state
    document.querySelectorAll('.icon-btn').forEach(btn => btn.classList.remove('active'));
    button.classList.add('active');
}

// Update preview when inputs change
document.addEventListener('input', function(e) {
    if (e.target.name === 'skill_name[]' || e.target.name === 'skill_percentage[]' || 
        e.target.name === 'skill_color[]' || e.target.name === 'skill_icon[]') {
        updateSkillPreview(e.target);
    }
});

function updateSkillPreview(input) {
    // Find the parent array-item
    const arrayItem = input.closest('.array-item');
    if (!arrayItem) return;
    
    // Get all values from this skill form
    const name = arrayItem.querySelector('input[name="skill_name[]"]')?.value || '';
    const percentage = arrayItem.querySelector('input[name="skill_percentage[]"]')?.value || 0;
    const color = arrayItem.querySelector('input[name="skill_color[]"]')?.value || '#3498db';
    const icon = arrayItem.querySelector('input[name="skill_icon[]"]')?.value || 'fas fa-code';
    
    // Update preview
    const preview = arrayItem.querySelector('.skill-preview');
    if (preview) {
        preview.querySelector('strong').textContent = name;
        preview.querySelector('.icon-preview i').className = icon;
        preview.querySelector('.icon-preview').style.background = color;
        preview.querySelector('span').textContent = percentage + '%';
        preview.querySelector('.skill-bar-fill').style.width = percentage + '%';
        preview.querySelector('.skill-bar-fill').style.background = color;
    }
}
</script>