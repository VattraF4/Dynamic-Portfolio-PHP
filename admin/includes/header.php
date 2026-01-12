<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Admin Panel</title>
    <link rel="stylesheet" href="<?php echo adminUrl('css/admin.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1><i class="fas fa-cogs"></i> Portfolio Admin Panel</h1>
            <p>Edit your portfolio information easily</p>
        </div>
        
        <?php if (isset($message) && $message): ?>
            <?php echo $message; ?>
        <?php endif; ?>
        
        <div class="admin-nav">
            <a href="?tab=personal" class="nav-link <?php echo getCurrentTab() === 'personal' ? 'active' : ''; ?>">
                <i class="fas fa-user"></i> Personal Info
            </a>
            <a href="?tab=social" class="nav-link <?php echo getCurrentTab() === 'social' ? 'active' : ''; ?>">
                <i class="fas fa-share-alt"></i> Social Links
            </a>
            <a href="?tab=skills" class="nav-link <?php echo getCurrentTab() === 'skills' ? 'active' : ''; ?>">
                <i class="fas fa-star"></i> Skills
            </a>
            <a href="?tab=projects" class="nav-link <?php echo getCurrentTab() === 'projects' ? 'active' : ''; ?>">
                <i class="fas fa-briefcase"></i> Projects
            </a>
            <a href="?tab=preview" class="nav-link <?php echo getCurrentTab() === 'preview' ? 'active' : ''; ?>">
                <i class="fas fa-eye"></i> Preview
            </a>
            <a href="../index.php" target="_blank" class="nav-link">
                <i class="fas fa-external-link-alt"></i> View Site
            </a>
            <a href="?action=logout" class="nav-link" style="margin-left: auto;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
        
        <!-- <div class="tab-content"></div> -->