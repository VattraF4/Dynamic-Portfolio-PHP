<div class="form-section">
    <h3><i class="fas fa-eye"></i> Data Preview</h3>
    <p>Your portfolio data is stored in JSON format</p>
    
    <div class="preview-box">
        <h4>Current JSON Data:</h4>
        <pre><?php 
            $allData = $person->getAllData();
            echo htmlspecialchars(json_encode($allData, JSON_PRETTY_PRINT)); 
        ?></pre>
    </div>
    
    <div class="preview-box" style="margin-top: 20px;">
        <h4>Data Summary:</h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
            <div class="summary-card" style="background: linear-gradient(135deg, #3498db, #2980b9);">
                <i class="fas fa-user" style="font-size: 2rem; margin-bottom: 10px;"></i>
                <h5>Personal Info</h5>
                <p><?php echo !empty($allData['personal']['first_name']) ? '✓ Complete' : '✗ Empty'; ?></p>
            </div>
            
            <div class="summary-card" style="background: linear-gradient(135deg, #2ecc71, #27ae60);">
                <i class="fas fa-share-alt" style="font-size: 2rem; margin-bottom: 10px;"></i>
                <h5>Social Links</h5>
                <p><?php echo !empty($allData['social']) ? count(array_filter($allData['social'])) . ' links' : 'No links'; ?></p>
            </div>
            
            <div class="summary-card" style="background: linear-gradient(135deg, #f39c12, #d68910);">
                <i class="fas fa-star" style="font-size: 2rem; margin-bottom: 10px;"></i>
                <h5>Skills</h5>
                <p><?php echo !empty($allData['skills']) ? count($allData['skills']) . ' skills' : 'No skills'; ?></p>
            </div>
            
            <div class="summary-card" style="background: linear-gradient(135deg, #9b59b6, #8e44ad);">
                <i class="fas fa-briefcase" style="font-size: 2rem; margin-bottom: 10px;"></i>
                <h5>Projects</h5>
                <p><?php echo !empty($allData['projects']) ? count($allData['projects']) . ' projects' : 'No projects'; ?></p>
            </div>
        </div>
    </div>
    
    <div class="action-buttons">
        <a href="../../index.php" target="_blank" class="btn btn-primary">
            <i class="fas fa-external-link-alt"></i> View Live Portfolio
        </a>
        <a href="?tab=projects" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back: Projects
        </a>
        <a href="?tab=personal" class="btn btn-secondary">
            <i class="fas fa-home"></i> Go to Start
        </a>
    </div>
    
    <div class="action-buttons" style="margin-top: 20px;">
        <form method="POST" onsubmit="return confirm('WARNING: This will delete ALL your data and reset to defaults! Are you sure?');">
            <button type="submit" name="reset_data" value="1" class="btn btn-danger">
                <i class="fas fa-redo"></i> Reset All Data to Defaults
            </button>
        </form>
        
        <a href="?action=export" class="btn btn-info">
            <i class="fas fa-download"></i> Export JSON
        </a>
        
        <button type="button" class="btn btn-outline" onclick="toggleJsonView()">
            <i class="fas fa-code"></i> Toggle JSON View
        </button>
    </div>
    
    <div class="preview-box" style="margin-top: 30px;">
        <h4>Quick Navigation:</h4>
        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
            <a href="?tab=personal" class="btn" style="background: #3498db; color: white;">
                <i class="fas fa-user"></i> Personal
            </a>
            <a href="?tab=social" class="btn" style="background: #2ecc71; color: white;">
                <i class="fas fa-share-alt"></i> Social
            </a>
            <a href="?tab=skills" class="btn" style="background: #f39c12; color: white;">
                <i class="fas fa-star"></i> Skills
            </a>
            <a href="?tab=projects" class="btn" style="background: #9b59b6; color: white;">
                <i class="fas fa-briefcase"></i> Projects
            </a>
        </div>
    </div>
</div>

<script>
function toggleJsonView() {
    const pre = document.querySelector('pre');
    if (pre.style.display === 'none') {
        pre.style.display = 'block';
    } else {
        pre.style.display = 'none';
    }
}
</script>