<?php
ob_start();
?>

<!-- Add Service Button -->
<div class="flex justify-end mb-6">
    <button class="px-6 py-3 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white rounded-lg font-semibold shadow-lg hover:shadow-xl transition transform hover:scale-105">
        <i class="fas fa-plus mr-2"></i>Thêm dịch vụ mới
    </button>
</div>

<!-- Services Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if (empty($services)): ?>
        <div class="col-span-full bg-white dark:bg-gray-800 rounded-xl shadow-md p-12 text-center">
            <i class="fas fa-hand-sparkles text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400 text-lg">Chưa có dịch vụ nào</p>
        </div>
    <?php else: ?>
        <?php foreach ($services as $service): ?>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 group-hover:text-amber-600 transition">
                                <?php echo htmlspecialchars($service['service_name']); ?>
                            </h3>
                            <span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 rounded-full text-xs font-semibold">
                                <i class="fas fa-check-circle mr-1"></i>Đang hoạt động
                            </span>
                        </div>
                    </div>
                    
                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-6 line-clamp-3">
                        <?php echo htmlspecialchars($service['description']); ?>
                    </p>
                    
                    <div class="flex items-center justify-between mb-6 p-4 bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 rounded-lg">
                        <div>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Giá dịch vụ</p>
                            <p class="text-3xl font-bold text-amber-600">A$<?php echo number_format($service['price'], 0); ?></p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Thời gian</p>
                            <p class="text-2xl font-bold text-gray-700 dark:text-gray-300">
                                <?php echo $service['duration_minutes']; ?><span class="text-sm"> phút</span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex gap-2">
                        <button class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition transform hover:scale-105">
                            <i class="fas fa-edit mr-2"></i>Sửa
                        </button>
                        <button class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition transform hover:scale-105">
                            <i class="fas fa-trash mr-2"></i>Xóa
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
$title = 'Quản lý dịch vụ - J.Aesthetic Admin';
$pageTitle = 'Quản lý dịch vụ';
require_once APP_PATH . '/views/admin/admin_layout.php';
?>
