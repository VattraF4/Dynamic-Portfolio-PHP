// Tab Navigation
document.addEventListener('DOMContentLoaded', function() {
    // Confirm before removing items
    const removeButtons = document.querySelectorAll('.remove-btn');
    removeButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to remove this item?')) {
                e.preventDefault();
            }
        });
    });
    
    // File input preview
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const previewId = this.getAttribute('data-preview');
            if (previewId && this.files && this.files[0]) {
                const preview = document.getElementById(previewId);
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
    
    // Dynamic form handling for skills/projects
    document.querySelectorAll('.add-item-btn').forEach(button => {
        button.addEventListener('click', function() {
            const container = document.getElementById(this.getAttribute('data-container'));
            const template = document.getElementById(this.getAttribute('data-template'));
            
            if (container && template) {
                const clone = template.content.cloneNode(true);
                const index = container.children.length;
                
                // Update indices in cloned template
                clone.querySelectorAll('[name]').forEach(input => {
                    const name = input.getAttribute('name');
                    if (name.includes('[]')) {
                        input.setAttribute('name', name.replace('[]', '[' + index + ']'));
                    }
                });
                
                container.appendChild(clone);
            }
        });
    });
    
    // Auto-resize textareas
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
        
        // Trigger once on load
        textarea.dispatchEvent(new Event('input'));
    });
    
    // Confirm before reset
    const resetButtons = document.querySelectorAll('[name="reset_data"]');
    resetButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('WARNING: This will reset ALL data to defaults. Are you sure?')) {
                e.preventDefault();
            }
        });
    });
    
    // Add confirmation to logout
    const logoutLinks = document.querySelectorAll('a[href*="logout"]');
    logoutLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to logout?')) {
                e.preventDefault();
            }
        });
    });
});