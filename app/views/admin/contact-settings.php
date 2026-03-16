<?php
ob_start();
?>

<!-- Success/Error Messages -->
<?php if (isset($_SESSION['success'])): ?>
    <div class="mb-6 bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-400 px-6 py-4 rounded-xl flex items-center">
        <i class="fas fa-check-circle text-2xl mr-3"></i>
        <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="mb-6 bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-400 px-6 py-4 rounded-xl flex items-center">
        <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
        <span><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></span>
    </div>
<?php endif; ?>

<!-- Contact Settings Form -->
<div class="bg-white dark:bg-gray-800 shadow-xl rounded-xl overflow-hidden">
    <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-6 py-4">
        <h2 class="text-xl font-bold text-white flex items-center">
            <i class="fas fa-cog mr-3"></i>Cài đặt liên hệ
        </h2>
        <p class="text-amber-100 text-sm mt-1">Quản lý các nút liên hệ nổi (Điện thoại, Zalo, Facebook)</p>
    </div>
    
    <form method="POST" action="/DuAnWebDatLichNail/admin/contact-settings/update" class="p-8 space-y-8">
                
        <!-- Phone Number -->
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-xl p-6">
            <label class="block text-lg font-semibold text-gray-800 dark:text-white mb-3">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-phone text-white"></i>
                    </div>
                    <span>Số điện thoại</span>
                </div>
            </label>
            <input type="text" 
                   name="phone" 
                   value="<?php echo htmlspecialchars($store['phone'] ?? '0452369009'); ?>"
                   class="w-full px-5 py-4 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-white text-lg transition"
                   placeholder="0452369009"
                   required>
            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400 flex items-center">
                <i class="fas fa-info-circle mr-2"></i>
                Số điện thoại cho nút gọi (định dạng: 0XXXXXXXXX)
            </p>
        </div>

        <!-- Zalo Number -->
        <div class="bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 rounded-xl p-6">
            <label class="block text-lg font-semibold text-gray-800 dark:text-white mb-3">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-comment-dots text-white"></i>
                    </div>
                    <span>Số Zalo</span>
                </div>
            </label>
            <input type="text" 
                   name="zalo" 
                   value="<?php echo htmlspecialchars($store['zalo'] ?? '0452369009'); ?>"
                   class="w-full px-5 py-4 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-lg transition"
                   placeholder="0452369009"
                   required>
            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400 flex items-center">
                <i class="fas fa-info-circle mr-2"></i>
                Số Zalo cho nút chat (định dạng: 0XXXXXXXXX)
            </p>
        </div>

        <!-- Facebook URL -->
        <div class="bg-gradient-to-r from-indigo-50 to-blue-50 dark:from-indigo-900/20 dark:to-blue-900/20 rounded-xl p-6">
            <label class="block text-lg font-semibold text-gray-800 dark:text-white mb-3">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                        <i class="fab fa-facebook-f text-white"></i>
                    </div>
                    <span>Facebook Page URL</span>
                </div>
            </label>
            <input type="url" 
                   name="facebook" 
                   value="<?php echo htmlspecialchars($store['facebook'] ?? 'https://facebook.com/pntbeauty'); ?>"
                   class="w-full px-5 py-4 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 dark:bg-gray-700 dark:text-white text-lg transition"
                   placeholder="https://facebook.com/yourpage"
                   required>
            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400 flex items-center">
                <i class="fas fa-info-circle mr-2"></i>
                URL đầy đủ của trang Facebook
            </p>
        </div>

        <!-- Preview Section -->
        <div class="border-t-2 border-gray-200 dark:border-gray-700 pt-8">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-eye text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Xem trước</h3>
            </div>
            
            <div class="bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-900 dark:to-gray-800 rounded-xl p-8 relative" style="min-height: 320px;">
                <div class="absolute top-6 left-6">
                    <p class="text-sm text-gray-700 dark:text-gray-300 font-medium mb-2">
                        <i class="fas fa-info-circle mr-2 text-amber-500"></i>
                        Các nút nổi sẽ xuất hiện ở góc dưới bên phải:
                    </p>
                </div>
                
                <div class="absolute bottom-8 right-8 flex flex-col gap-4">
                    <!-- Phone Button -->
                    <div class="group relative">
                        <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 text-white rounded-full shadow-2xl hover:scale-110 transition-transform duration-300 cursor-pointer animate-bounce">
                            <i class="fas fa-phone text-2xl"></i>
                        </div>
                        <div class="absolute right-20 top-1/2 -translate-y-1/2 bg-gray-800 text-white px-4 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                            Gọi điện
                        </div>
                    </div>
                    
                    <!-- Zalo Button -->
                    <div class="group relative">
                        <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 text-white rounded-full shadow-2xl hover:scale-110 transition-transform duration-300 cursor-pointer" style="animation: bounce 2s infinite 0.2s;">
                            <i class="fas fa-comment-dots text-2xl"></i>
                        </div>
                        <div class="absolute right-20 top-1/2 -translate-y-1/2 bg-gray-800 text-white px-4 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                            Chat Zalo
                        </div>
                    </div>
                    
                    <!-- Facebook Button -->
                    <div class="group relative">
                        <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-800 text-white rounded-full shadow-2xl hover:scale-110 transition-transform duration-300 cursor-pointer" style="animation: bounce 2s infinite 0.4s;">
                            <i class="fab fa-facebook-f text-2xl"></i>
                        </div>
                        <div class="absolute right-20 top-1/2 -translate-y-1/2 bg-gray-800 text-white px-4 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                            Facebook
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-between pt-8 border-t-2 border-gray-200 dark:border-gray-700">
            <a href="/DuAnWebDatLichNail/admin/dashboard" class="flex items-center text-gray-600 dark:text-gray-400 hover:text-amber-600 dark:hover:text-amber-400 transition font-medium">
                <i class="fas fa-arrow-left mr-2"></i>
                Quay lại Dashboard
            </a>
            <button type="submit" 
                    class="px-8 py-4 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white rounded-xl font-bold shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center">
                <i class="fas fa-save mr-2"></i>
                Lưu thay đổi
            </button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
$title = 'Cài đặt liên hệ - J.Aesthetic Admin';
$pageTitle = 'Cài đặt liên hệ';
require_once APP_PATH . '/views/admin/admin_layout.php';
?>
