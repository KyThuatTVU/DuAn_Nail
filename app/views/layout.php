<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Pntbeauty - Premium Nail Salon'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <style>
        * {
            font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
        }
    </style>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 transition-colors duration-300">
    <?php require_once APP_PATH . '/components/Header.php'; ?>
    
    <main>
        <?php echo $content; ?>
    </main>
    
    <?php require_once APP_PATH . '/components/Footer.php'; ?>
    <?php require_once APP_PATH . '/components/FloatingButtons.php'; ?>
</body>
</html>
