<?php
/**
 * Alert Component
 * @param string $message - Alert message
 * @param string $type - Alert type: success, error, warning, info
 * @param bool $dismissible - Show close button
 */
$type = $type ?? 'info';
$dismissible = $dismissible ?? true;

$typeClasses = [
    'success' => 'bg-green-50 dark:bg-green-900 border-green-200 dark:border-green-700 text-green-800 dark:text-green-200',
    'error' => 'bg-red-50 dark:bg-red-900 border-red-200 dark:border-red-700 text-red-800 dark:text-red-200',
    'warning' => 'bg-yellow-50 dark:bg-yellow-900 border-yellow-200 dark:border-yellow-700 text-yellow-800 dark:text-yellow-200',
    'info' => 'bg-blue-50 dark:bg-blue-900 border-blue-200 dark:border-blue-700 text-blue-800 dark:text-blue-200'
];

$icons = [
    'success' => '✓',
    'error' => '✕',
    'warning' => '⚠',
    'info' => 'ℹ'
];
?>
<div class="alert border-l-4 p-4 rounded-r-lg <?php echo $typeClasses[$type]; ?>" role="alert">
    <div class="flex items-start">
        <span class="text-xl mr-3"><?php echo $icons[$type]; ?></span>
        <div class="flex-1">
            <p><?php echo htmlspecialchars($message); ?></p>
        </div>
        <?php if ($dismissible): ?>
            <button class="ml-4 text-lg opacity-70 hover:opacity-100 transition" onclick="this.parentElement.parentElement.remove()">×</button>
        <?php endif; ?>
    </div>
</div>
