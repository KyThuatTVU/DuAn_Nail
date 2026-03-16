<?php
ob_start();

// Lấy thống kê từ database
$bookingModel = new \Models\Booking();
$serviceModel = new \Models\Service();
$shopModel = new \Models\Shop();

// Lấy danh sách shops
$shops = $shopModel->getAll();

// Thống kê hôm nay
$today = date('Y-m-d');
$todayBookings = $bookingModel->getBookingsByDate($today);
$todayRevenue = 0;
foreach ($todayBookings as $booking) {
    if ($booking['status'] === 'completed') {
        $todayRevenue += $booking['price'];
    }
}

// Thống kê theo shop
$shopStats = [];
foreach ($shops as $shop) {
    $shopBookings = array_filter($todayBookings, fn($b) => $b['shop_id'] == $shop['shop_id']);
    $shopRevenue = 0;
    foreach ($shopBookings as $booking) {
        if ($booking['status'] === 'completed') {
            $shopRevenue += $booking['price'];
        }
    }
    $shopStats[] = [
        'shop_name' => $shop['shop_name'],
        'bookings' => count($shopBookings),
        'revenue' => $shopRevenue
    ];
}

// Thống kê tổng quan
$allBookings = $bookingModel->getAll(1);
$totalCustomers = count(array_unique(array_column($allBookings, 'customer_id')));
$activeServices = count($serviceModel->getAll(1));

// Đếm booking theo trạng thái
$pendingCount = count(array_filter($allBookings, fn($b) => $b['status'] === 'pending'));
$confirmedCount = count(array_filter($allBookings, fn($b) => $b['status'] === 'confirmed'));
$completedCount = count(array_filter($allBookings, fn($b) => $b['status'] === 'completed'));

// Booking gần đây
$recentBookings = array_slice($allBookings, 0, 5);
?>

<!-- Welcome Section -->
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">
        Xin chào, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Admin'); ?>! 👋
    </h2>
    <p class="text-gray-600 dark:text-gray-400">Đây là tổng quan hoạt động của salon hôm nay</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Today's Bookings -->
    <div class="relative bg-gradient-to-br from-blue-400 via-blue-500 to-blue-600 rounded-2xl shadow-xl p-6 text-white overflow-hidden transform hover:scale-105 transition-all duration-300">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-10 rounded-full -ml-12 -mb-12"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-white bg-opacity-20 backdrop-blur-sm rounded-xl shadow-lg">
                    <i class="fas fa-calendar-day text-2xl"></i>
                </div>
                <span class="text-xs bg-white bg-opacity-20 backdrop-blur-sm px-3 py-1.5 rounded-full font-medium">Hôm nay</span>
            </div>
            <div class="text-4xl font-bold mb-1 drop-shadow-lg"><?php echo count($todayBookings); ?></div>
            <p class="text-blue-50 font-medium">Lịch hẹn hôm nay</p>
        </div>
    </div>

    <!-- Today's Revenue -->
    <div class="relative bg-gradient-to-br from-emerald-400 via-emerald-500 to-emerald-600 rounded-2xl shadow-xl p-6 text-white overflow-hidden transform hover:scale-105 transition-all duration-300">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-10 rounded-full -ml-12 -mb-12"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-white bg-opacity-20 backdrop-blur-sm rounded-xl shadow-lg">
                    <i class="fas fa-dollar-sign text-2xl"></i>
                </div>
                <span class="text-xs bg-white bg-opacity-20 backdrop-blur-sm px-3 py-1.5 rounded-full font-medium">Hôm nay</span>
            </div>
            <div class="text-4xl font-bold mb-1 drop-shadow-lg">A$<?php echo number_format($todayRevenue, 0); ?></div>
            <p class="text-emerald-50 font-medium">Doanh thu hôm nay</p>
        </div>
    </div>

    <!-- Total Customers -->
    <div class="relative bg-gradient-to-br from-violet-400 via-violet-500 to-violet-600 rounded-2xl shadow-xl p-6 text-white overflow-hidden transform hover:scale-105 transition-all duration-300">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-10 rounded-full -ml-12 -mb-12"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-white bg-opacity-20 backdrop-blur-sm rounded-xl shadow-lg">
                    <i class="fas fa-users text-2xl"></i>
                </div>
                <span class="text-xs bg-white bg-opacity-20 backdrop-blur-sm px-3 py-1.5 rounded-full font-medium">Tổng</span>
            </div>
            <div class="text-4xl font-bold mb-1 drop-shadow-lg"><?php echo $totalCustomers; ?></div>
            <p class="text-violet-50 font-medium">Tổng khách hàng</p>
        </div>
    </div>

    <!-- Active Services -->
    <div class="relative bg-gradient-to-br from-orange-400 via-orange-500 to-orange-600 rounded-2xl shadow-xl p-6 text-white overflow-hidden transform hover:scale-105 transition-all duration-300">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-10 rounded-full -ml-12 -mb-12"></div>
        <div class="relative z-10">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-white bg-opacity-20 backdrop-blur-sm rounded-xl shadow-lg">
                <i class="fas fa-hand-sparkles text-2xl"></i>
            </div>
            <span class="text-xs bg-white bg-opacity-20 backdrop-blur-sm px-3 py-1.5 rounded-full font-medium">Hoạt động</span>
        </div>
        <div class="text-4xl font-bold mb-1 drop-shadow-lg"><?php echo $activeServices; ?></div>
        <p class="text-orange-50 font-medium">Dịch vụ đang có</p>
        </div>
    </div>
</div>

<!-- Booking Status Overview -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 dark:text-gray-400 text-sm mb-1">Chờ xác nhận</p>
                <p class="text-3xl font-bold text-yellow-600"><?php echo $pendingCount; ?></p>
            </div>
            <div class="p-4 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg">
                <i class="fas fa-clock text-3xl text-yellow-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 dark:text-gray-400 text-sm mb-1">Đã xác nhận</p>
                <p class="text-3xl font-bold text-blue-600"><?php echo $confirmedCount; ?></p>
            </div>
            <div class="p-4 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                <i class="fas fa-check-circle text-3xl text-blue-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 dark:text-gray-400 text-sm mb-1">Hoàn thành</p>
                <p class="text-3xl font-bold text-green-600"><?php echo $completedCount; ?></p>
            </div>
            <div class="p-4 bg-green-100 dark:bg-green-900/30 rounded-lg">
                <i class="fas fa-check-double text-3xl text-green-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Shop Statistics -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 mb-8">
    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6">
        <i class="fas fa-store text-amber-500 mr-2"></i>Thống kê theo Shop (Hôm nay)
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($shopStats as $stat): ?>
            <div class="p-5 bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 rounded-xl border-2 border-amber-200 dark:border-amber-800">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <h4 class="font-bold text-gray-800 dark:text-white text-lg mb-1">
                            <?php echo htmlspecialchars($stat['shop_name']); ?>
                        </h4>
                    </div>
                    <div class="p-2 bg-amber-500 rounded-lg">
                        <i class="fas fa-store text-white"></i>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">
                            <i class="fas fa-calendar-check mr-1"></i>Lịch hẹn:
                        </span>
                        <span class="font-bold text-gray-800 dark:text-white"><?php echo $stat['bookings']; ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">
                            <i class="fas fa-dollar-sign mr-1"></i>Doanh thu:
                        </span>
                        <span class="font-bold text-green-600 dark:text-green-400">A$<?php echo number_format($stat['revenue'], 0); ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Recent Bookings & Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Recent Bookings -->
    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white">Lịch hẹn gần đây</h3>
            <a href="/DuAnWebDatLichNail/admin/bookings" class="text-amber-600 hover:text-amber-700 text-sm font-medium">
                Xem tất cả <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="space-y-4">
            <?php if (empty($recentBookings)): ?>
                <p class="text-gray-500 dark:text-gray-400 text-center py-8">Chưa có lịch hẹn nào</p>
            <?php else: ?>
                <?php foreach ($recentBookings as $booking): ?>
                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:shadow-md transition">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-full flex items-center justify-center text-white font-bold">
                                <?php echo strtoupper(substr($booking['name'], 0, 1)); ?>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white"><?php echo htmlspecialchars($booking['name']); ?></p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    <?php echo htmlspecialchars($booking['service_name']); ?>
                                    <?php if (!empty($booking['shop_name'])): ?>
                                        <span class="text-amber-600 dark:text-amber-400">• <?php echo htmlspecialchars($booking['shop_name']); ?></span>
                                    <?php endif; ?>
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-500">
                                    <i class="far fa-calendar mr-1"></i><?php echo date('d/m/Y', strtotime($booking['booking_date'])); ?>
                                    <i class="far fa-clock ml-2 mr-1"></i><?php echo date('H:i', strtotime($booking['booking_time'])); ?>
                                </p>
                            </div>
                        </div>
                        <div>
                            <?php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
                                'confirmed' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
                                'completed' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
                                'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400'
                            ];
                            $statusLabels = [
                                'pending' => 'Chờ xác nhận',
                                'confirmed' => 'Đã xác nhận',
                                'completed' => 'Hoàn thành',
                                'cancelled' => 'Đã hủy'
                            ];
                            ?>
                            <span class="px-3 py-1 rounded-full text-xs font-medium <?php echo $statusColors[$booking['status']]; ?>">
                                <?php echo $statusLabels[$booking['status']]; ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Thao tác nhanh</h3>
        <div class="space-y-3">
            <a href="/DuAnWebDatLichNail/admin/bookings" class="flex items-center space-x-3 p-4 bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 rounded-lg hover:shadow-md transition group">
                <div class="p-3 bg-blue-500 rounded-lg group-hover:scale-110 transition">
                    <i class="fas fa-calendar-check text-white"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800 dark:text-white">Quản lý đặt lịch</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Xem và quản lý lịch hẹn</p>
                </div>
            </a>

            <a href="/DuAnWebDatLichNail/admin/services" class="flex items-center space-x-3 p-4 bg-gradient-to-r from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 rounded-lg hover:shadow-md transition group">
                <div class="p-3 bg-purple-500 rounded-lg group-hover:scale-110 transition">
                    <i class="fas fa-hand-sparkles text-white"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800 dark:text-white">Quản lý dịch vụ</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Thêm, sửa, xóa dịch vụ</p>
                </div>
            </a>

            <a href="/DuAnWebDatLichNail/admin/gallery" class="flex items-center space-x-3 p-4 bg-gradient-to-r from-pink-50 to-pink-100 dark:from-pink-900/20 dark:to-pink-800/20 rounded-lg hover:shadow-md transition group">
                <div class="p-3 bg-pink-500 rounded-lg group-hover:scale-110 transition">
                    <i class="fas fa-images text-white"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800 dark:text-white">Thư viện ảnh</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Quản lý hình ảnh</p>
                </div>
            </a>

            <a href="/DuAnWebDatLichNail/admin/contact-settings" class="flex items-center space-x-3 p-4 bg-gradient-to-r from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-800/20 rounded-lg hover:shadow-md transition group">
                <div class="p-3 bg-amber-500 rounded-lg group-hover:scale-110 transition">
                    <i class="fas fa-cog text-white"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800 dark:text-white">Cài đặt</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Cấu hình liên hệ</p>
                </div>
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Dashboard - J.Aesthetic Admin';
$pageTitle = 'Dashboard';
require_once APP_PATH . '/views/admin/admin_layout.php';
?>
