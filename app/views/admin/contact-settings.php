<?php
ob_start();
?>

<div class="min-h-screen bg-gray-100 dark:bg-gray-900 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Contact Settings</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Manage floating contact buttons (Phone, Zalo, Facebook)</p>
        </div>

        <!-- Success Message -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                <span class="block sm:inline"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
            </div>
        <?php endif; ?>

        <!-- Contact Settings Form -->
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">
            <form method="POST" action="/DuAnWebDatLichNail/admin/contact-settings/update" class="p-6 space-y-6">
                
                <!-- Phone Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        <svg class="inline w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                        </svg>
                        Phone Number
                    </label>
                    <input type="text" 
                           name="phone" 
                           value="<?php echo htmlspecialchars($store['phone'] ?? '0452369009'); ?>"
                           class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                           placeholder="0452369009"
                           required>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Phone number for call button (format: 0XXXXXXXXX)</p>
                </div>

                <!-- Zalo Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        <svg class="inline w-5 h-5 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.477 2 2 6.145 2 11.243c0 2.855 1.371 5.424 3.514 7.217v3.54l3.11-1.555c.83.23 1.71.355 2.626.355 5.523 0 10-4.145 10-9.243S17.523 2 12 2zm.945 12.44l-2.558-2.73-4.995 2.73 5.493-5.83 2.62 2.73 4.933-2.73-5.493 5.83z"/>
                        </svg>
                        Zalo Number
                    </label>
                    <input type="text" 
                           name="zalo" 
                           value="<?php echo htmlspecialchars($store['zalo'] ?? '0452369009'); ?>"
                           class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                           placeholder="0452369009"
                           required>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Zalo number for chat button (format: 0XXXXXXXXX)</p>
                </div>

                <!-- Facebook URL -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        <svg class="inline w-5 h-5 mr-2 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        Facebook Page URL
                    </label>
                    <input type="url" 
                           name="facebook" 
                           value="<?php echo htmlspecialchars($store['facebook'] ?? 'https://facebook.com/pntbeauty'); ?>"
                           class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                           placeholder="https://facebook.com/yourpage"
                           required>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Full Facebook page URL</p>
                </div>

                <!-- Preview Section -->
                <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Preview</h3>
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-6 relative h-64">
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Floating buttons will appear in the bottom-right corner:</p>
                        <div class="absolute bottom-6 right-6 flex flex-col gap-3">
                            <div class="flex items-center justify-center w-14 h-14 bg-green-500 text-white rounded-full shadow-lg">
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                            </div>
                            <div class="flex items-center justify-center w-14 h-14 bg-blue-500 text-white rounded-full shadow-lg">
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.477 2 2 6.145 2 11.243c0 2.855 1.371 5.424 3.514 7.217v3.54l3.11-1.555c.83.23 1.71.355 2.626.355 5.523 0 10-4.145 10-9.243S17.523 2 12 2zm.945 12.44l-2.558-2.73-4.995 2.73 5.493-5.83 2.62 2.73 4.933-2.73-5.493 5.83z"/>
                                </svg>
                            </div>
                            <div class="flex items-center justify-center w-14 h-14 bg-blue-600 text-white rounded-full shadow-lg">
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="/DuAnWebDatLichNail/admin/dashboard" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition">
                        ← Back to Dashboard
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-lg font-semibold hover:shadow-lg transition transform hover:scale-105">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Contact Settings - Admin';
require_once APP_PATH . '/views/layout.php';
?>
