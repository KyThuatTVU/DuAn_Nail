<?php
ob_start();
?>

<!-- Admin Header -->
<section class="bg-gradient-to-r from-gray-900 to-gray-800 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold">Admin Dashboard</h1>
        <p class="text-gray-400 mt-2">Manage your salon operations</p>
    </div>
</section>

<!-- Dashboard Content -->
<section class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Stats Cards -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <div class="text-3xl font-bold text-amber-600">24</div>
                <p class="text-gray-600 dark:text-gray-400 mt-2">Today's Bookings</p>
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <div class="text-3xl font-bold text-green-600">A$1,240</div>
                <p class="text-gray-600 dark:text-gray-400 mt-2">Today's Revenue</p>
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <div class="text-3xl font-bold text-blue-600">156</div>
                <p class="text-gray-600 dark:text-gray-400 mt-2">Total Customers</p>
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <div class="text-3xl font-bold text-purple-600">8</div>
                <p class="text-gray-600 dark:text-gray-400 mt-2">Active Services</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="/admin/bookings" class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md hover:shadow-lg transition text-center">
                <div class="text-4xl mb-4">📅</div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Manage Bookings</h3>
                <p class="text-gray-600 dark:text-gray-400">View and manage customer bookings</p>
            </a>

            <a href="/admin/services" class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md hover:shadow-lg transition text-center">
                <div class="text-4xl mb-4">💅</div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Manage Services</h3>
                <p class="text-gray-600 dark:text-gray-400">Add, edit, or remove services</p>
            </a>

            <a href="/DuAnWebDatLichNail/admin/gallery" class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md hover:shadow-lg transition text-center">
                <div class="text-4xl mb-4">🖼️</div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Manage Gallery</h3>
                <p class="text-gray-600 dark:text-gray-400">Upload and manage gallery images</p>
            </a>

            <a href="/DuAnWebDatLichNail/admin/contact-settings" class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md hover:shadow-lg transition text-center">
                <div class="text-4xl mb-4">📞</div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Contact Settings</h3>
                <p class="text-gray-600 dark:text-gray-400">Manage floating buttons (Phone, Zalo, FB)</p>
            </a>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
$title = 'Admin Dashboard - J.Aesthetic';
require_once APP_PATH . '/views/layout.php';
?>
