<?php
ob_start();
?>

<!-- Add Service Button -->
<div class="flex justify-end mb-6">
    <button onclick="openAddServiceModal()" class="px-6 py-3 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white rounded-lg font-semibold shadow-lg hover:shadow-xl transition transform hover:scale-105">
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
                <!-- Service Image -->
                <div class="relative h-48 bg-gradient-to-br from-amber-100 to-orange-100 dark:from-amber-900/30 dark:to-orange-900/30 overflow-hidden">
                    <?php if (!empty($service['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars($service['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($service['service_name']); ?>"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-hand-sparkles text-6xl text-amber-300 dark:text-amber-700"></i>
                        </div>
                    <?php endif; ?>
                    <div class="absolute top-3 right-3">
                        <span class="inline-flex items-center px-3 py-1 bg-green-500 text-white rounded-full text-xs font-semibold shadow-lg">
                            <i class="fas fa-check-circle mr-1"></i>Hoạt động
                        </span>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="mb-4">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 group-hover:text-amber-600 transition">
                            <?php echo htmlspecialchars($service['service_name']); ?>
                        </h3>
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
                        <button onclick='openEditServiceModal(<?php echo json_encode($service); ?>)' class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition transform hover:scale-105">
                            <i class="fas fa-edit mr-2"></i>Sửa
                        </button>
                        <button onclick="deleteService(<?php echo $service['service_id']; ?>)" class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition transform hover:scale-105">
                            <i class="fas fa-trash mr-2"></i>Xóa
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modal Thêm/Sửa Dịch Vụ -->
<div id="serviceModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 id="modalTitle" class="text-2xl font-bold text-gray-900 dark:text-white">Thêm dịch vụ mới</h3>
        </div>
        <form id="serviceForm" class="p-6 space-y-4">
            <input type="hidden" id="service_id" name="service_id">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tên dịch vụ</label>
                <input type="text" id="service_name" name="service_name" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Hình ảnh dịch vụ</label>
                <input type="file" id="image_file" name="image_file" accept="image/*" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
                <input type="hidden" id="image_url" name="image_url">
                <div id="image_preview" class="mt-3 hidden">
                    <img src="" alt="Preview" class="w-32 h-32 object-cover rounded-lg border-2 border-gray-300">
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Chọn ảnh JPG, PNG hoặc WEBP (tối đa 5MB)</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Mô tả</label>
                <textarea id="description" name="description" rows="4" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Giá (A$)</label>
                    <input type="number" id="price" name="price" required min="0" step="0.01" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Thời gian (phút)</label>
                    <input type="number" id="duration_minutes" name="duration_minutes" required min="0" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
                </div>
            </div>
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-semibold transition">
                    <i class="fas fa-save mr-2"></i>Lưu
                </button>
                <button type="button" onclick="closeServiceModal()" class="flex-1 px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition">
                    <i class="fas fa-times mr-2"></i>Hủy
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Preview image when selected
document.getElementById('image_file').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('image_preview');
            preview.querySelector('img').src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
});

function openAddServiceModal() {
    document.getElementById('modalTitle').textContent = 'Thêm dịch vụ mới';
    document.getElementById('serviceForm').reset();
    document.getElementById('service_id').value = '';
    document.getElementById('image_preview').classList.add('hidden');
    document.getElementById('serviceModal').classList.remove('hidden');
}

function openEditServiceModal(service) {
    document.getElementById('modalTitle').textContent = 'Sửa dịch vụ';
    document.getElementById('service_id').value = service.service_id;
    document.getElementById('service_name').value = service.service_name;
    document.getElementById('image_url').value = service.image_url || '';
    document.getElementById('description').value = service.description;
    document.getElementById('price').value = service.price;
    document.getElementById('duration_minutes').value = service.duration_minutes;
    
    // Show existing image preview
    if (service.image_url) {
        const preview = document.getElementById('image_preview');
        preview.querySelector('img').src = service.image_url;
        preview.classList.remove('hidden');
    }
    
    document.getElementById('serviceModal').classList.remove('hidden');
}

function closeServiceModal() {
    document.getElementById('serviceModal').classList.add('hidden');
}

document.getElementById('serviceForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const serviceId = formData.get('service_id');
    const url = serviceId ? '/DuAnWebDatLichNail/admin/update-service' : '/DuAnWebDatLichNail/admin/create-service';
    
    try {
        const response = await fetch(url, {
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

async function deleteService(serviceId) {
    if (!confirm('Bạn có chắc chắn muốn xóa dịch vụ này?')) return;
    
    const formData = new FormData();
    formData.append('service_id', serviceId);
    
    try {
        const response = await fetch('/DuAnWebDatLichNail/admin/delete-service', {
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
$title = 'Quản lý dịch vụ - J.Aesthetic Admin';
$pageTitle = 'Quản lý dịch vụ';
require_once APP_PATH . '/views/admin/admin_layout.php';
?>
