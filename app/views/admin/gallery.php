<?php
ob_start();
?>

<!-- Admin Header -->
<section class="bg-gradient-to-r from-gray-900 to-gray-800 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-bold">Manage Gallery</h1>
            <p class="text-gray-400 mt-2">Upload and manage gallery images</p>
        </div>
        <button class="px-6 py-2 bg-amber-600 hover:bg-amber-700 rounded-lg font-semibold transition">
            + Upload Image
        </button>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($gallery as $image): ?>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    <div class="relative h-48 bg-gray-200 dark:bg-gray-700 overflow-hidden">
                        <img src="<?php echo htmlspecialchars($image['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($image['image_title']); ?>"
                             class="w-full h-full object-cover">
                    </div>
                    
                    <div class="p-4">
                        <h3 class="font-bold text-gray-900 dark:text-white mb-2"><?php echo htmlspecialchars($image['image_title']); ?></h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4"><?php echo htmlspecialchars($image['description']); ?></p>
                        
                        <div class="flex gap-2">
                            <button class="flex-1 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded transition">
                                Edit
                            </button>
                            <button class="flex-1 px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded transition">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
$title = 'Manage Gallery - J.Aesthetic Admin';
require_once APP_PATH . '/views/layout.php';
?>
