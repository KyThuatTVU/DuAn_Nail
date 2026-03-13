<?php
ob_start();
?>

<!-- Admin Header -->
<section class="bg-gradient-to-r from-gray-900 to-gray-800 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold">Manage Bookings</h1>
        <p class="text-gray-400 mt-2">View and manage all customer bookings</p>
    </div>
</section>

<!-- Bookings Table -->
<section class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Customer</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Service</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Date</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Time</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Price</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <?php foreach ($bookings as $booking): ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                    <div class="font-semibold"><?php echo htmlspecialchars($booking['name']); ?></div>
                                    <div class="text-gray-600 dark:text-gray-400"><?php echo htmlspecialchars($booking['phone']); ?></div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white"><?php echo htmlspecialchars($booking['service_name']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white"><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white"><?php echo $booking['booking_time']; ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white font-semibold">A$<?php echo number_format($booking['price'], 2); ?></td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?php 
                                        echo $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 
                                             ($booking['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' : 
                                              'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200');
                                    ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <button class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-semibold">Edit</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
$title = 'Manage Bookings - J.Aesthetic Admin';
require_once APP_PATH . '/views/layout.php';
?>
