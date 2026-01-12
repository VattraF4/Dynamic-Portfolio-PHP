<form method="POST">
    <div class="form-section">
        <h3><i class="fas fa-share-alt"></i> Social Media Links</h3>
        <p>Add links to your social media profiles</p>
        
        <div class="form-grid">
            <!-- Row 1: GitHub & LinkedIn -->
            <div class="form-row">
                <div class="form-group">
                    <label for="github">
                        <i class="fab fa-github"></i> GitHub URL
                    </label>
                    <div class="input-group">
                        <span class="input-icon">
                            <i class="fab fa-github"></i>
                        </span>
                        <input type="url" id="github" name="github" 
                               class="form-control with-icon"
                               value="<?php echo htmlspecialchars($social['github'] ?? ''); ?>"
                               placeholder="https://github.com/username">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="linkedin">
                        <i class="fab fa-linkedin"></i> LinkedIn URL
                    </label>
                    <div class="input-group">
                        <span class="input-icon">
                            <i class="fab fa-linkedin"></i>
                        </span>
                        <input type="url" id="linkedin" name="linkedin" 
                               class="form-control with-icon"
                               value="<?php echo htmlspecialchars($social['linkedin'] ?? ''); ?>"
                               placeholder="https://linkedin.com/in/username">
                    </div>
                </div>
            </div>
            
            <!-- Row 2: Twitter & Instagram -->
            <div class="form-row">
                <div class="form-group">
                    <label for="twitter">
                        <i class="fab fa-twitter"></i> Twitter URL
                    </label>
                    <div class="input-group">
                        <span class="input-icon">
                            <i class="fab fa-twitter"></i>
                        </span>
                        <input type="url" id="twitter" name="twitter" 
                               class="form-control with-icon"
                               value="<?php echo htmlspecialchars($social['twitter'] ?? ''); ?>"
                               placeholder="https://twitter.com/username">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="instagram">
                        <i class="fab fa-instagram"></i> Instagram URL
                    </label>
                    <div class="input-group">
                        <span class="input-icon">
                            <i class="fab fa-instagram"></i>
                        </span>
                        <input type="url" id="instagram" name="instagram" 
                               class="form-control with-icon"
                               value="<?php echo htmlspecialchars($social['instagram'] ?? ''); ?>"
                               placeholder="https://instagram.com/username">
                    </div>
                </div>
            </div>
            
            <!-- Row 3: Facebook & YouTube -->
            <div class="form-row">
                <div class="form-group">
                    <label for="facebook">
                        <i class="fab fa-facebook"></i> Facebook URL
                    </label>
                    <div class="input-group">
                        <span class="input-icon">
                            <i class="fab fa-facebook"></i>
                        </span>
                        <input type="url" id="facebook" name="facebook" 
                               class="form-control with-icon"
                               value="<?php echo htmlspecialchars($social['facebook'] ?? ''); ?>"
                               placeholder="https://facebook.com/username">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="youtube">
                        <i class="fab fa-youtube"></i> YouTube URL
                    </label>
                    <div class="input-group">
                        <span class="input-icon">
                            <i class="fab fa-youtube"></i>
                        </span>
                        <input type="url" id="youtube" name="youtube" 
                               class="form-control with-icon"
                               value="<?php echo htmlspecialchars($social['youtube'] ?? ''); ?>"
                               placeholder="https://youtube.com/c/username">
                    </div>
                </div>
            </div>
            
            <!-- Additional Social Platforms -->
            <div class="form-section" style="background: #f0f7ff; margin-top: 20px;">
                <h4><i class="fas fa-plus-circle"></i> Additional Platforms</h4>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="dribbble">
                            <i class="fab fa-dribbble"></i> Dribbble
                        </label>
                        <input type="url" id="dribbble" name="dribbble" 
                               class="form-control"
                               value="<?php echo htmlspecialchars($social['dribbble'] ?? ''); ?>"
                               placeholder="https://dribbble.com/username">
                    </div>
                    
                    <div class="form-group">
                        <label for="behance">
                            <i class="fab fa-behance"></i> Behance
                        </label>
                        <input type="url" id="behance" name="behance" 
                               class="form-control"
                               value="<?php echo htmlspecialchars($social['behance'] ?? ''); ?>"
                               placeholder="https://behance.net/username">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="codepen">
                            <i class="fab fa-codepen"></i> CodePen
                        </label>
                        <input type="url" id="codepen" name="codepen" 
                               class="form-control"
                               value="<?php echo htmlspecialchars($social['codepen'] ?? ''); ?>"
                               placeholder="https://codepen.io/username">
                    </div>
                    
                    <div class="form-group">
                        <label for="gitlab">
                            <i class="fab fa-gitlab"></i> GitLab
                        </label>
                        <input type="url" id="gitlab" name="gitlab" 
                               class="form-control"
                               value="<?php echo htmlspecialchars($social['gitlab'] ?? ''); ?>"
                               placeholder="https://gitlab.com/username">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="stackoverflow">
                            <i class="fab fa-stack-overflow"></i> Stack Overflow
                        </label>
                        <input type="url" id="stackoverflow" name="stackoverflow" 
                               class="form-control"
                               value="<?php echo htmlspecialchars($social['stackoverflow'] ?? ''); ?>"
                               placeholder="https://stackoverflow.com/users/username">
                    </div>
                    
                    <div class="form-group">
                        <label for="medium">
                            <i class="fab fa-medium"></i> Medium
                        </label>
                        <input type="url" id="medium" name="medium" 
                               class="form-control"
                               value="<?php echo htmlspecialchars($social['medium'] ?? ''); ?>"
                               placeholder="https://medium.com/@username">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="whatsapp">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </label>
                        <input type="text" id="whatsapp" name="whatsapp" 
                               class="form-control"
                               value="<?php echo htmlspecialchars($social['whatsapp'] ?? ''); ?>"
                               placeholder="+1234567890">
                    </div>
                    
                    <div class="form-group">
                        <label for="telegram">
                            <i class="fab fa-telegram"></i> Telegram
                        </label>
                        <input type="text" id="telegram" name="telegram" 
                               class="form-control"
                               value="<?php echo htmlspecialchars($social['telegram'] ?? ''); ?>"
                               placeholder="@username">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="skype">
                        <i class="fab fa-skype"></i> Skype
                    </label>
                    <input type="text" id="skype" name="skype" 
                           class="form-control"
                           value="<?php echo htmlspecialchars($social['skype'] ?? ''); ?>"
                           placeholder="live:username">
                </div>
            </div>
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