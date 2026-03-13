<?php
/**
 * Button Component
 * @param string $text - Button text
 * @param string $href - Link URL (optional)
 * @param string $type - Button type: primary, secondary, outline
 * @param string $size - Button size: sm, md, lg
 * @param array $attributes - Additional HTML attributes
 */
$type = $type ?? 'primary';
$size = $size ?? 'md';
$href = $href ?? '#';
$attributes = $attributes ?? [];

$baseClasses = 'font-semibold rounded-lg transition-all duration-300 inline-block';

$typeClasses = [
    'primary' => 'bg-gradient-to-r from-amber-400 to-amber-600 text-white hover:shadow-lg hover:scale-105',
    'secondary' => 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white hover:bg-gray-300 dark:hover:bg-gray-600',
    'outline' => 'border-2 border-amber-600 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-gray-800'
];

$sizeClasses = [
    'sm' => 'px-4 py-2 text-sm',
    'md' => 'px-6 py-3 text-base',
    'lg' => 'px-8 py-4 text-lg'
];

$classes = "$baseClasses {$typeClasses[$type]} {$sizeClasses[$size]}";
$attrString = '';
foreach ($attributes as $key => $value) {
    $attrString .= " $key=\"$value\"";
}
?>
<a href="<?php echo htmlspecialchars($href); ?>" class="<?php echo $classes; ?>"<?php echo $attrString; ?>>
    <?php echo htmlspecialchars($text); ?>
</a>
