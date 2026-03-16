<?php
ob_start();
?>

<!-- Filter & Search -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tìm kiếm</label>
            <input type="text" placeholder="Tên, SĐT..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Shop</label>
            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
                <option value="">Tất cả shop</option>
                <?php if (!empty($shops)): ?>
                    <?php foreach ($shops as $shop): ?>
                        <option value="<?php echo $shop['shop_id']; ?>"><?php echo htmlspecialchars($shop['shop_name']); ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Trạng thái</label>
            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
                <option value="">Tất cả</option>
                <option value="pending">Chờ xác nhận</option>
                <option value="confirmed">Đã xác nhận</option>
                <option value="completed">Hoàn thành</option>
                <option value="cancelled">Đã hủy</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Từ ngày</label>
            <input type="date" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Đến ngày</label>
            <input type="date" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
        </div>
    </div>
</div>

<!-- Bookings Table -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Khách hàng</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Shop</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Dịch vụ</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Ngày</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Giờ</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Giá</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <?php if (empty($bookings)): ?>
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            <i class="fas fa-calendar-times text-4xl mb-3 opacity-50"></i>
                            <p>Chưa có lịch hẹn nào</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($bookings as $booking): ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-600 rounded-full flex items-center justify-center text-white font-bold">
                                        <?php echo strtoupper(substr($booking['name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900 dark:text-white"><?php echo htmlspecialchars($booking['name']); ?></div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400">
                                            <i class="fas fa-phone text-xs mr-1"></i><?php echo htmlspecialchars($booking['phone']); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    <i class="fas fa-store text-amber-500 mr-1"></i>
                                    <?php echo htmlspecialchars($booking['shop_name'] ?? 'Chưa chọn'); ?>
                                </div>
                                <?php if (!empty($booking['shop_address'])): ?>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    <?php echo htmlspecialchars($booking['shop_address']); ?>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white"><?php echo htmlspecialchars($booking['service_name']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                <i class="far fa-calendar mr-1 text-gray-400"></i>
                                <?php echo date('d/m/Y', strtotime($booking['booking_date'])); ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                <i class="far fa-clock mr-1 text-gray-400"></i>
                                <?php echo date('H:i', strtotime($booking['booking_time'])); ?>
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-green-600 dark:text-green-400">
                                A$<?php echo number_format($booking['price'], 0); ?>
                            </td>
                            <td class="px-6 py-4">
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
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $statusColors[$booking['status']]; ?>">
                                    <?php echo $statusLabels[$booking['status']]; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <button onclick='openEditBookingModal(<?php echo json_encode($booking); ?>)' class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition" title="Chỉnh sửa">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="updateBookingStatus(<?php echo $booking['booking_id']; ?>, 'confirmed')" class="p-2 text-green-600 hover:bg-green-50 dark:hover:bg-green-900/30 rounded-lg transition" title="Xác nhận">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button onclick="updateBookingStatus(<?php echo $booking['booking_id']; ?>, 'cancelled')" class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition" title="Hủy">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Sửa Lịch Hẹn -->
<div id="bookingModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Sửa lịch hẹn</h3>
        </div>
        <form id="bookingForm" class="p-6 space-y-4">
            <input type="hidden" id="booking_id" name="booking_id">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Shop <span class="text-red-500">*</span></label>
                <select id="shop_id" name="shop_id" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
                    <option value="">-- Chọn shop --</option>
                    <?php if (!empty($shops)): ?>
                        <?php foreach ($shops as $shop): ?>
                            <option value="<?php echo $shop['shop_id']; ?>"><?php echo htmlspecialchars($shop['shop_name']); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ngày</label>
                <input type="date" id="booking_date" name="booking_date" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Giờ</label>
                <input type="time" id="booking_time" name="booking_time" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ghi chú</label>
                <textarea id="notes" name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white"></textarea>
            </div>
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-semibold transition">
                    <i class="fas fa-save mr-2"></i>Lưu
                </button>
                <button type="button" onclick="closeBookingModal()" class="flex-1 px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition">
                    <i class="fas fa-times mr-2"></i>Hủy
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditBookingModal(booking) {
    document.getElementById('booking_id').value = booking.booking_id;
    document.getElementById('shop_id').value = booking.shop_id || '';
    document.getElementById('booking_date').value = booking.booking_date;
    document.getElementById('booking_time').value = booking.booking_time;
    document.getElementById('notes').value = booking.notes || '';
    document.getElementById('bookingModal').classList.remove('hidden');
}

function closeBookingModal() {
    document.getElementById('bookingModal').classList.add('hidden');
}

document.getElementById('bookingForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    try {
        const response = await fetch('/DuAnWebDatLichNail/admin/update-booking', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            location.reload();
        } else {
            alert(result.message);
        }
    } catch (error) {
        alert('Có lỗi xảy ra: ' + error.message);
    }
});

async function updateBookingStatus(bookingId, status) {
    const statusText = {
        'confirmed': 'xác nhận',
        'cancelled': 'hủy',
        'completed': 'hoàn thành'
    };
    
    if (!confirm(`Bạn có chắc chắn muốn ${statusText[status]} lịch hẹn này?`)) return;
    
    const formData = new FormData();
    formData.append('booking_id', bookingId);
    formData.append('status', status);
    
    try {
        const response = await fetch('/DuAnWebDatLichNail/admin/update-booking-status', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            location.reload();
        } else {
            alert(result.message);
        }
    } catch (error) {
        alert('Có lỗi xảy ra: ' + error.message);
    }
}
</script>

<?php
$content = ob_get_clean();
$title = 'Quản lý đặt lịch - J.Aesthetic Admin';
$pageTitle = 'Quản lý đặt lịch';
require_once APP_PATH . '/views/admin/admin_layout.php';
?>
