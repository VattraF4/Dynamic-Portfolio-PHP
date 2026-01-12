<?php
require_once(__DIR__.'/../../models/Person.php');
$personObj = new Person();
$person = $personObj->get('personal');

$current_tab = isset($_GET['tab']) ? $_GET['tab'] : 'personal';
// Check if person data is available
if (!isset($person) || empty($person)) {
    echo '<div class="alert alert-warning">No personal data found.</div>';
    return;
}
?>

    <!-- Personal Info Tab -->
            <?php if ($current_tab === 'personal'): ?>
            <form method="POST"enctype="multipart/form-data">
                <div class="form-section">
                    <h3><i class="fas fa-user"></i> Personal Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text" id="first_name" name="first_name" 
                                   class="form-control" required 
                                   value="<?php echo htmlspecialchars($personal['first_name'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" id="last_name" name="last_name" 
                                   class="form-control" required
                                   value="<?php echo htmlspecialchars($personal['last_name'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" 
                                   class="form-control" required
                                   value="<?php echo htmlspecialchars($personal['email'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="title">Professional Title</label>
                            <input type="text" id="title" name="title" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($personal['title'] ?? ''); ?>"
                                   placeholder="e.g., Web Developer">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Numbers (one per line)</label>
                        <textarea id="phone" name="phone" class="form-control" rows="3"><?php 
                            if (isset($personal['phone']) && is_array($personal['phone'])) {
                                echo htmlspecialchars(implode("\n", $personal['phone']));
                            } elseif (isset($personal['phone'])) {
                                echo htmlspecialchars($personal['phone']);
                            }
                        ?></textarea>
                        <small style="color: #6c757d;">Enter each phone number on a new line</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" 
                               class="form-control"
                               value="<?php echo htmlspecialchars($personal['location'] ?? ''); ?>"
                               placeholder="e.g., Phnom Penh, Cambodia">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Professional Description</label>
                        <textarea id="description" name="description" 
                                  class="form-control" rows="4"
                                  placeholder="Write a short description about yourself"><?php 
                            echo htmlspecialchars($personal['description'] ?? ''); 
                        ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Availability Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="Available" <?php echo (($personal['status'] ?? '') == 'Available') ? 'selected' : ''; ?>>Available</option>
                            <option value="Busy" <?php echo (($personal['status'] ?? '') == 'Busy') ? 'selected' : ''; ?>>Busy</option>
                            <option value="Not Available" <?php echo (($personal['status'] ?? '') == 'Not Available') ? 'selected' : ''; ?>>Not Available</option>
                        </select>
                    </div>
                     <!-- Current Image Display -->
    <?php if (!empty($personal['profile_image'])): ?>
    <div style="margin-bottom: 15px;">
        <img src="../<?php echo htmlspecialchars($personal['profile_image']); ?>" 
             alt="Current Profile" 
             style="max-width: 150px; max-height: 150px; border-radius: 10px; border: 2px solid #dee2e6;">
        <div style="margin-top: 5px; font-size: 12px; color: #6c757d;">
            Current: <?php echo basename($personal['profile_image']); ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- File Upload -->
    <div style="display: flex; gap: 10px; align-items: center;">
        <input type="file" name="profile_image_upload" 
               id="profile_image_upload" 
               accept=".jpg,.jpeg,.png,.gif,.webp"
               style="flex-grow: 1;">
        <button type="button" onclick="document.getElementById('profile_image_upload').value='';" 
                class="btn" style="background: #6c757d; padding: 8px 12px;">
            Clear
        </button>
    </div>
    
    <!-- URL Input (alternative) -->
    <div style="margin-top: 10px;">
        <label style="font-size: 14px;">Or enter image URL:</label>
        <input type="text" name="profile_image" 
               class="form-control" 
               value="<?php echo htmlspecialchars($personal['profile_image'] ?? 'assets/images/profile.jpg'); ?>"
               placeholder="e.g., assets/images/profile.jpg OR upload above">
    </div>
    
    <small style="color: #6c757d; display: block; margin-top: 5px;">
        Upload JPG, PNG, GIF, or WebP (max 5MB) or enter URL
    </small>
</div>
                </div>
                
                <div class="action-buttons">
                    <button type="submit" name="personal_info" value="1" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Personal Information
                    </button>
                    <a href="?tab=social" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> Next: Social Links
                    </a>
                </div>
            </form>
            <?php endif; ?>
            
            <!-- Social Links Tab -->
            <?php if ($current_tab === 'social'): ?>
            <form method="POST">
                <div class="form-section">
                    <h3><i class="fas fa-share-alt"></i> Social Media Links</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="github">
                                <i class="fab fa-github"></i> GitHub URL
                            </label>
                            <input type="url" id="github" name="github" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($social['github'] ?? ''); ?>"
                                   placeholder="https://github.com/yourusername">
                        </div>
                        
                        <div class="form-group">
                            <label for="linkedin">
                                <i class="fab fa-linkedin"></i> LinkedIn URL
                            </label>
                            <input type="url" id="linkedin" name="linkedin" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($social['linkedin'] ?? ''); ?>"
                                   placeholder="https://linkedin.com/in/yourusername">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="twitter">
                                <i class="fab fa-twitter"></i> Twitter URL
                            </label>
                            <input type="url" id="twitter" name="twitter" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($social['twitter'] ?? ''); ?>"
                                   placeholder="https://twitter.com/yourusername">
                        </div>
                        
                        <div class="form-group">
                            <label for="instagram">
                                <i class="fab fa-instagram"></i> Instagram URL
                            </label>
                            <input type="url" id="instagram" name="instagram" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($social['instagram'] ?? ''); ?>"
                                   placeholder="https://instagram.com/yourusername">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="facebook">
                            <i class="fab fa-facebook"></i> Facebook URL
                        </label>
                        <input type="url" id="facebook" name="facebook" 
                               class="form-control"
                               value="<?php echo htmlspecialchars($social['facebook'] ?? ''); ?>"
                               placeholder="https://facebook.com/yourusername">
                    </div>
                </div>
                
                <div class="action-buttons">
                    <button type="submit" name="social_info" value="1" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Social Links
                    </button>
                    <a href="?tab=personal" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back: Personal Info
                    </a>
                    <a href="?tab=skills" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> Next: Skills
                    </a>
                </div>
            </form>
            <?php endif; ?>
            
            <!-- Skills Tab - FIXED VERSION -->
            <?php if ($current_tab === 'skills'): ?>
            <form method="POST">
                <div class="form-section">
                    <h3><i class="fas fa-star"></i> Skills</h3>
                    <p>Add your technical skills with proficiency percentage (0-100%)</p>
                    
                    <div id="skills-container">
                        <?php if (!empty($skills)): ?>
                            <?php foreach ($skills as $index => $skill): ?>
                            <div class="array-item">
                                <div class="skill-row-number"><?php echo $index + 1; ?></div>
                                <div class="array-item-header">
                                    <h4>Skill #<?php echo $index + 1; ?></h4>
                                    <?php if (count($skills) > 1): ?>
                                    <button type="submit" name="remove_skill" value="<?php echo $index; ?>" 
                                            class="remove-btn" title="Remove this skill"
                                            onclick="return confirm('Remove this skill?')">
                                        <i class="fas fa-times"></i> Remove
                                    </button>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Skill Name *</label>
                                        <input type="text" name="skill_name[]" 
                                               class="form-control" required
                                               value="<?php echo htmlspecialchars($skill['name']); ?>"
                                               placeholder="e.g., HTML5">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Percentage (0-100) *</label>
                                        <input type="number" name="skill_percentage[]" 
                                               class="form-control" min="0" max="100" required
                                               value="<?php echo htmlspecialchars($skill['percentage']); ?>">
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>FontAwesome Icon Class *</label>
                                        <input type="text" name="skill_icon[]" 
                                               class="form-control" required
                                               value="<?php echo htmlspecialchars($skill['icon']); ?>"
                                               placeholder="e.g., fab fa-html5">
                                        <small style="color: #6c757d;">Example: fab fa-html5, fab fa-js, fas fa-code</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Description</label>
                                        <input type="text" name="skill_description[]" 
                                               class="form-control"
                                               value="<?php echo htmlspecialchars($skill['description'] ?? ''); ?>"
                                               placeholder="Short description">
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Default empty skill row -->
                            <div class="array-item">
                                <div class="skill-row-number">1</div>
                                <div class="array-item-header">
                                    <h4>Skill #1</h4>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Skill Name *</label>
                                        <input type="text" name="skill_name[]" 
                                               class="form-control" required
                                               placeholder="e.g., HTML5">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Percentage (0-100) *</label>
                                        <input type="number" name="skill_percentage[]" 
                                               class="form-control" min="0" max="100" required
                                               value="85">
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>FontAwesome Icon Class *</label>
                                        <input type="text" name="skill_icon[]" 
                                               class="form-control" required
                                               value="fab fa-html5"
                                               placeholder="e.g., fab fa-html5">
                                        <small style="color: #6c757d;">Example: fab fa-html5, fab fa-js, fas fa-code</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Description</label>
                                        <input type="text" name="skill_description[]" 
                                               class="form-control"
                                               placeholder="Short description">
                                    </div>
                                </div>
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
            <?php endif; ?>
            
            <!-- Projects Tab - FIXED VERSION -->
            <?php if ($current_tab === 'projects'): ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-section">
                    <h3><i class="fas fa-briefcase"></i> Projects</h3>
                    <p>Showcase your best work</p>
                    
                    <div id="projects-container">
                        <?php if (!empty($projects)): ?>
                            <?php foreach ($projects as $index => $project): ?>
                            <div class="array-item">
                                <div class="skill-row-number"><?php echo $index + 1; ?></div>
                                <div class="array-item-header">
                                    <h4>Project #<?php echo $index + 1; ?></h4>
                                    <?php if (count($projects) > 1): ?>
                                    <button type="submit" name="remove_project" value="<?php echo $index; ?>" 
                                            class="remove-btn" title="Remove this project"
                                            onclick="return confirm('Remove this project?')">
                                        <i class="fas fa-times"></i> Remove
                                    </button>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Project Title *</label>
                                        <input type="text" name="project_title[]" 
                                               class="form-control" required
                                               value="<?php echo htmlspecialchars($project['title']); ?>"
                                               placeholder="e.g., E-Commerce Website">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select name="project_category[]" class="form-control">
                                            <option value="web" <?php echo ($project['category'] == 'web') ? 'selected' : ''; ?>>Web Design</option>
                                            <option value="app" <?php echo ($project['category'] == 'app') ? 'selected' : ''; ?>>Web App</option>
                                            <option value="ui" <?php echo ($project['category'] == 'ui') ? 'selected' : ''; ?>>UI/UX</option>
                                            <option value="mobile" <?php echo ($project['category'] == 'mobile') ? 'selected' : ''; ?>>Mobile App</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="project_description[]" 
                                              class="form-control" rows="3"
                                              placeholder="Describe your project"><?php 
                                        echo htmlspecialchars($project['description']); 
                                    ?></textarea>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Technologies/Tags (comma separated)</label>
                                        <input type="text" name="project_tags[]" 
                                               class="form-control"
                                               value="<?php echo htmlspecialchars(is_array($project['tags']) ? implode(', ', $project['tags']) : ($project['tags'] ?? '')); ?>"
                                               placeholder="e.g., HTML, CSS, JavaScript">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Project URL</label>
                                        <input type="url" name="project_link[]" 
                                               class="form-control"
                                               value="<?php echo htmlspecialchars($project['link'] ?? ''); ?>"
                                               placeholder="https://example.com">
                                    </div>                                    
                                </div>
                                 <!-- Current Image Display -->
                                <?php if (!empty($project['image'])): ?>
                                <div style="margin-bottom: 15px;">
                                    <img src="../<?php echo htmlspecialchars($project['image']); ?>" 
                                        alt="Current Project Image" 
                                        style="max-width: 200px; max-height: 150px; border-radius: 5px; border: 1px solid #dee2e6;">
                                    <div style="margin-top: 5px; font-size: 12px; color: #6c757d;">
                                        Current: <?php echo basename($project['image']); ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                                   <!-- File Upload -->
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <input type="file" name="project_image_upload[]" 
                                        accept=".jpg,.jpeg,.png,.gif,.webp"
                                        style="flex-grow: 1;">
                                    <button type="button" onclick="this.previousElementSibling.value='';" 
                                            class="btn" style="background: #6c757d; padding: 8px 12px;">
                                        Clear
                                    </button>
                                </div>
    
                                
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Default empty project row -->
                            <div class="array-item">
                                <div class="skill-row-number">1</div>
                                <div class="array-item-header">
                                    <h4>Project #1</h4>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Project Title *</label>
                                        <input type="text" name="project_title[]" 
                                               class="form-control" required
                                               placeholder="e.g., E-Commerce Website">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select name="project_category[]" class="form-control">
                                            <option value="web">Web Design</option>
                                            <option value="app">Web App</option>
                                            <option value="ui">UI/UX</option>
                                            <option value="mobile">Mobile App</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="project_description[]" 
                                              class="form-control" rows="3"
                                              placeholder="Describe your project"></textarea>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Technologies/Tags (comma separated)</label>
                                        <input type="text" name="project_tags[]" 
                                               class="form-control"
                                               placeholder="e.g., HTML, CSS, JavaScript">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Project URL</label>
                                        <input type="url" name="project_link[]" 
                                               class="form-control"
                                               placeholder="https://example.com">
                                    </div>
                                   
                                </div>
                                 <!-- Image Upload -->
                                    <!-- <div class="form-group">
                                        <label>Upload Image</label>
                                        <input type="file" name="project_image_upload" 
                                            class="form-control" 
                                            accept=".jpg,.jpeg,.png,.gif">
                                        <small style="color: #6c757d;">Max size: 5MB | Formats: JPG, PNG, GIF</small>
                                    </div> -->
                            </div>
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
                
                <div class="action-buttons">
                    <a href="?tab=skills" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back: Skills
                    </a>
                    <a href="?tab=preview" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> Next: Preview
                    </a>
                </div>
            </form>

            <?php endif; ?>
            
            <!-- Preview Tab -->
            <?php if ($current_tab === 'preview'): ?>
            <div class="form-section">
                <h3><i class="fas fa-eye"></i> Data Preview</h3>
                <p>Your portfolio data is stored in <code>data/person.json</code></p>
                
                <div class="preview-box">
                    <h4>Current JSON Data:</h4>
                    <pre><?php echo htmlspecialchars(json_encode($person->getAllData(), JSON_PRETTY_PRINT)); ?></pre>
                </div>
                
                <div class="action-buttons">
                    <a href="index.php" target="_blank" class="btn btn-primary">
                        <i class="fas fa-external-link-alt"></i> View Portfolio
                    </a>
                    <a href="?tab=projects" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back: Projects
                    </a>
                    <a href="?tab=personal" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Go to Start
                    </a>
                </div>
                
                <div class="action-buttons" style="margin-top: 20px;">
                    <form method="POST" onsubmit="return confirm('Are you sure you want to reset ALL data? This cannot be undone!');">
                        <button type="submit" name="reset_data" value="1" class="btn btn-danger">
                            <i class="fas fa-redo"></i> Reset All Data to Defaults
                        </button>
                    </form>
                </div>
                
                <div class="preview-box" style="margin-top: 30px;">
                    <h4>Quick Links:</h4>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                        <a href="?tab=personal" class="btn" style="background: #3498db; color: white;">Personal Info</a>
                        <a href="?tab=social" class="btn" style="background: #2ecc71; color: white;">Social Links</a>
                        <a href="?tab=skills" class="btn" style="background: #f39c12; color: white;">Skills</a>
                        <a href="?tab=projects" class="btn" style="background: #9b59b6; color: white;">Projects</a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div style="padding: 20px; text-align: center; color: #6c757d; border-top: 1px solid #dee2e6;">
            <p>Portfolio Admin Panel &copy; <?php echo date('Y'); ?></p>
            <p>Data stored in: <?php echo realpath('data/person.json') ?: 'data/person.json'; ?></p>
            <p><a href="?debug=1" style="color: #3498db;">Debug Mode</a></p>
        </div>
    </div>
    
    <!-- Simple PHP Debug Info -->
    <?php if (isset($_GET['debug'])): ?>
    <div style="background: #f8f9fa; padding: 20px; margin: 20px auto; max-width: 1200px; border-radius: 5px;">
        <h3>PHP Debug Info:</h3>
        <pre>POST Data: <?php print_r($_POST); ?></pre>
        <pre>GET Data: <?php print_r($_GET); ?></pre>
        <pre>Current Tab: <?php echo $current_tab; ?></pre>
        <pre>Skills Count: <?php echo count($skills); ?></pre>
        <pre>Projects Count: <?php echo count($projects); ?></pre>
        <pre>JSON File Exists: <?php echo file_exists('data/person.json') ? 'Yes' : 'No'; ?></pre>
    </div>
    <?php endif; ?>
</body>

<script>
// Preview uploaded image
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}

// Add new phone number field
function addPhoneNumber() {
    const container = document.getElementById('phoneNumbersContainer');
    const index = container.children.length;
    
    const newGroup = document.createElement('div');
    newGroup.className = 'phone-input-group';
    newGroup.setAttribute('data-index', index);
    
    newGroup.innerHTML = `
        <input type="tel" 
               name="phone[]" 
               placeholder="e.g., 0975361899"
               class="form-control phone-input">
        <button type="button" 
                class="btn-remove-phone"
                onclick="removePhoneNumber(this)">
            Remove
        </button>
    `;
    
    container.appendChild(newGroup);
}

// Remove phone number field
function removePhoneNumber(button) {
    const group = button.closest('.phone-input-group');
    group.remove();
    
    // Update indices
    const container = document.getElementById('phoneNumbersContainer');
    const groups = container.querySelectorAll('.phone-input-group');
    groups.forEach((group, index) => {
        group.setAttribute('data-index', index);
    });
}

// Remove profile image
function removeProfileImage() {
    if (confirm('Are you sure you want to remove the profile image?')) {
        const preview = document.getElementById('profilePreview');
        const defaultImage = '../assets/images/default-avatar.jpg';
        
        preview.src = defaultImage;
        
        // Add hidden field to indicate removal
        const form = document.querySelector('.personal-form');
        let removeField = document.querySelector('input[name="remove_profile_image"]');
        
        if (!removeField) {
            removeField = document.createElement('input');
            removeField.type = 'hidden';
            removeField.name = 'remove_profile_image';
            removeField.value = '1';
            form.appendChild(removeField);
        }
    }
}

// Character counter for description
const descriptionTextarea = document.getElementById('description');
if (descriptionTextarea) {
    const counter = document.createElement('div');
    counter.className = 'char-counter';
    descriptionTextarea.parentNode.appendChild(counter);
    
    function updateCounter() {
        const length = descriptionTextarea.value.length;
        counter.textContent = `${length} characters`;
        counter.className = `char-counter ${length > 500 ? 'char-counter-warning' : ''}`;
    }
    
    descriptionTextarea.addEventListener('input', updateCounter);
    updateCounter();
}
</script>

<style>
.personal-section {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
}

.section-title {
    font-size: 24px;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
}

.section-subtitle {
    color: #666;
    margin-bottom: 30px;
    font-size: 14px;
}

.form-section {
    background: #fff;
    border: 1px solid #e1e1e1;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 25px;
}

.form-section-title {
    font-size: 18px;
    font-weight: 500;
    color: #444;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
}

.profile-image-container {
    display: flex;
    gap: 30px;
    align-items: flex-start;
}

.current-image {
    flex-shrink: 0;
}

.profile-preview {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #f0f0f0;
}

.image-upload-controls {
    flex: 1;
}

.btn-upload {
    display: inline-block;
    padding: 10px 20px;
    background: #4a6cf7;
    color: white;
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-upload:hover {
    background: #3a5ce5;
}

.btn-upload input {
    display: none;
}

.btn-remove-image {
    display: block;
    margin-top: 10px;
    padding: 8px 16px;
    background: #f8f9fa;
    border: 1px solid #dc3545;
    color: #dc3545;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-remove-image:hover {
    background: #dc3545;
    color: white;
}

.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.form-row .form-group {
    flex: 1;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #555;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    transition: border 0.3s;
}

.form-control:focus {
    outline: none;
    border-color: #4a6cf7;
    box-shadow: 0 0 0 2px rgba(74, 108, 247, 0.1);
}

.textarea {
    resize: vertical;
    min-height: 120px;
}

.phone-input-group {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
}

.phone-input-group .phone-input {
    flex: 1;
}

.btn-remove-phone {
    padding: 0 15px;
    background: #f8f9fa;
    border: 1px solid #dc3545;
    color: #dc3545;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-remove-phone:hover {
    background: #dc3545;
    color: white;
}

.btn-add-phone {
    padding: 8px 16px;
    background: #f8f9fa;
    border: 1px solid #4a6cf7;
    color: #4a6cf7;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-add-phone:hover {
    background: #4a6cf7;
    color: white;
}

.help-text {
    margin-top: 5px;
    font-size: 12px;
    color: #888;
}

.form-actions {
    display: flex;
    gap: 15px;
    padding-top: 25px;
    border-top: 1px solid #e1e1e1;
}

.btn-save {
    padding: 12px 30px;
    background: #4a6cf7;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
    transition: background 0.3s;
}

.btn-save:hover {
    background: #3a5ce5;
}

.btn-reset {
    padding: 12px 30px;
    background: #f8f9fa;
    border: 1px solid #ddd;
    color: #666;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-reset:hover {
    background: #e9ecef;
}

.btn-preview {
    padding: 12px 30px;
    background: #28a745;
    color: white;
    border-radius: 4px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s;
}

.btn-preview:hover {
    background: #218838;
    color: white;
}

.char-counter {
    font-size: 12px;
    color: #888;
    text-align: right;
    margin-top: 5px;
}

.char-counter-warning {
    color: #dc3545;
}

/* Responsive Design */
@media (max-width: 768px) {
    .profile-image-container {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    
    .form-row {
        flex-direction: column;
        gap: 15px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn-save, .btn-reset, .btn-preview {
        width: 100%;
    }
}
</style>