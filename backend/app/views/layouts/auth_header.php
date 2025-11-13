<?php
/**
 * Auth Layout Header
 *
 * Simplified header for authentication pages
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title ?? 'Login - ' . (defined('APP_NAME') ? APP_NAME : 'School Management System')); ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo defined('ASSETS_PATH') ? ASSETS_PATH : '/assets'; ?>/css/custom/main.css" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo defined('ASSETS_PATH') ? ASSETS_PATH : '/assets'; ?>/images/favicon.ico">
</head>
<body class="bg-light">