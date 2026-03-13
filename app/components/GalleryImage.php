<?php
/**
 * Gallery Image Component
 * @param array $image - Image data
 */
?>
<div class="relative overflow-hidden rounded-lg shadow-lg hover:shadow-2xl transition-all duration-300 group cursor-pointer">
    <img src="<?php echo htmlspecialchars($image['image_url']); ?>" 
         alt="<?php echo htmlspecialchars($image['image_title']); ?>"
         class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300">
    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all duration-300 flex items-end">
        <div class="w-full p-4 bg-gradient-to-t from-black to-transparent text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <h3 class="font-bold"><?php echo htmlspecialchars($image['image_title']); ?></h3>
            <p class="text-sm text-gray-300"><?php echo htmlspecialchars($image['description']); ?></p>
        </div>
    </div>
</div>
