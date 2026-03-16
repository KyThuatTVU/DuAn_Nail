<?php
ob_start();
?>

<!-- Upload Button -->
<div class="flex justify-end mb-6">
    <button class="px-6 py-3 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white rounded-lg font-semibold shadow-lg hover:shadow-xl transition transform hover:scale-105">
        <i class="fas fa-cloud-upload-alt mr-2"></i>Tải ảnh lên
    </button>
</div>

<!-- Gallery Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    <?php if (empty($gallery)): ?>
        <div class="col-span-full bg-white dark:bg-gray-800 rounded-xl shadow-md p-12 text-center">
            <i class="fas fa-images text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400 text-lg">Chưa có hình ảnh nào</p>
        </div>
    <?php else: ?>
        <?php foreach ($gallery as $image): ?>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 group">
                <div class="relative h-56 bg-gray-200 dark:bg-gray-700 overflow-hidden">
                    <img src="<?php echo htmlspecialchars($image['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($image['image_title']); ?>"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all duration-300 flex items-center justify-center">
                        <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <button class="p-3 bg-white rounded-full text-gray-800 hover:bg-amber-500 hover:text-white transition mx-1">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="p-4">
                    <h3 class="font-bold text-gray-900 dark:text-white mb-2 truncate">
                        <?php echo htmlspecialchars($image['image_title']); ?>
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">
                        <?php echo htmlspecialchars($image['description']); ?>
                    </p>
                    
                    <div class="flex gap-2">
                        <button class="flex-1 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                            <i class="fas fa-edit mr-1"></i>Sửa
                        </button>
                        <button class="flex-1 px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition">
                            <i class="fas fa-trash mr-1"></i>Xóa
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
$title = 'Quản lý thư viện ảnh - J.Aesthetic Admin';
$pageTitle = 'Quản lý thư viện ảnh';
require_once APP_PATH . '/views/admin/admin_layout.php';
?>
