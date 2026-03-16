<?php
/**
 * Service Card Component
 * @param array $service - Service data
 */
?>
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
    <!-- Service Image -->
    <div class="relative h-48 bg-gradient-to-br from-amber-100 to-amber-200 dark:from-amber-900 dark:to-amber-800 overflow-hidden">
        <?php if (!empty($service['image_url'])): ?>
            <img src="<?php echo htmlspecialchars($service['image_url']); ?>" 
                 alt="<?php echo htmlspecialchars($service['service_name']); ?>"
                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
        <?php else: ?>
            <div class="w-full h-full flex items-center justify-center">
                <span class="text-6xl">💅</span>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="p-6">
        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2"><?php echo htmlspecialchars($service['service_name']); ?></h3>
        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 line-clamp-2"><?php echo htmlspecialchars($service['description']); ?></p>
        <div class="flex justify-between items-center">
            <span class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                A$<?php echo number_format($service['price'], 2); ?>
            </span>
            <span class="text-sm text-gray-500 dark:text-gray-400"><?php echo $service['duration_minutes']; ?> mins</span>
        </div>
    </div>
</div>
