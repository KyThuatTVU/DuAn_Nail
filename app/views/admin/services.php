<?php
ob_start();
?>

<!-- Admin Header -->
<section class="bg-gradient-to-r from-gray-900 to-gray-800 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-bold">Manage Services</h1>
            <p class="text-gray-400 mt-2">Add, edit, or remove services</p>
        </div>
        <button class="px-6 py-2 bg-amber-600 hover:bg-amber-700 rounded-lg font-semibold transition">
            + Add Service
        </button>
    </div>
</section>

<!-- Services Grid -->
<section class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($services as $service): ?>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white"><?php echo htmlspecialchars($service['service_name']); ?></h3>
                        <div class="flex gap-2">
                            <button class="text-blue-600 hover:text-blue-800 dark:text-blue-400 text-sm font-semibold">Edit</button>
                            <button class="text-red-600 hover:text-red-800 dark:text-red-400 text-sm font-semibold">Delete</button>
                        </div>
                    </div>
                    
                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-4"><?php echo htmlspecialchars($service['description']); ?></p>
                    
                    <div class="flex justify-between items-center pt-4 border-t border-gray-200 dark:border-gray-700">
                        <div>
                            <div class="text-2xl font-bold text-amber-600">A$<?php echo number_format($service['price'], 2); ?></div>
                            <div class="text-xs text-gray-500 dark:text-gray-400"><?php echo $service['duration_minutes']; ?> minutes</div>
                        </div>
                        <span class="px-3 py-1 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded-full text-xs font-semibold">
                            Active
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
$title = 'Manage Services - J.Aesthetic Admin';
require_once APP_PATH . '/views/layout.php';
?>
