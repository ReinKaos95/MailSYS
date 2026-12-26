<?php require_once ROOT_PATH . 'App/Config/define.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MailSYS - <?php echo Title; ?></title>
    <!-- CSS Corporativo -->
    <link rel="stylesheet" href="public/css/style.css">

    <!-- Aplicar tema antes de renderizar el body -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('mailsys_theme') || 'auto';
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const resolved = (savedTheme === 'auto') ? (prefersDark ? 'dark' : 'light') : savedTheme;
            document.documentElement.setAttribute('data-theme', resolved);
        })();
    </script>
</head>
<body>
    <script src="Public/js/theme.js?v=3"></script>