<?php
ob_start();
?>

<!-- Upload Button -->
<div class="flex justify-end mb-6">
    <button onclick="openAddGalleryModal()" class="px-6 py-3 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white rounded-lg font-semibold shadow-lg hover:shadow-xl transition transform hover:scale-105">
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
                        <button onclick='openEditGalleryModal(<?php echo json_encode($image); ?>)' class="flex-1 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                            <i class="fas fa-edit mr-1"></i>Sửa
                        </button>
                        <button onclick="deleteGallery(<?php echo $image['image_id']; ?>)" class="flex-1 px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition">
                            <i class="fas fa-trash mr-1"></i>Xóa
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modal Thêm/Sửa Ảnh -->
<div id="galleryModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 id="modalTitle" class="text-2xl font-bold text-gray-900 dark:text-white">Thêm ảnh mới</h3>
        </div>
        <form id="galleryForm" class="p-6 space-y-4">
            <input type="hidden" id="image_id" name="image_id">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Hình ảnh</label>
                <input type="file" id="image_file" name="image_file" accept="image/*" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
                <input type="hidden" id="image_url" name="image_url">
                <div id="image_preview" class="mt-3 hidden">
                    <img src="" alt="Preview" class="w-full h-48 object-cover rounded-lg border-2 border-gray-300">
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Chọn ảnh JPG, PNG hoặc WEBP (tối đa 5MB)</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tiêu đề</label>
                <input type="text" id="image_title" name="image_title" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Mô tả</label>
                <textarea id="description" name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Thứ tự hiển thị</label>
                <input type="number" id="display_order" name="display_order" value="0" min="0" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white">
            </div>
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-semibold transition">
                    <i class="fas fa-save mr-2"></i>Lưu
                </button>
                <button type="button" onclick="closeGalleryModal()" class="flex-1 px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition">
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

function openAddGalleryModal() {
    document.getElementById('modalTitle').textContent = 'Thêm ảnh mới';
    document.getElementById('galleryForm').reset();
    document.getElementById('image_id').value = '';
    document.getElementById('image_preview').classList.add('hidden');
    document.getElementById('galleryModal').classList.remove('hidden');
}

function openEditGalleryModal(image) {
    document.getElementById('modalTitle').textContent = 'Sửa ảnh';
    document.getElementById('image_id').value = image.image_id;
    document.getElementById('image_url').value = image.image_url;
    document.getElementById('image_title').value = image.image_title;
    document.getElementById('description').value = image.description;
    document.getElementById('display_order').value = image.display_order;
    
    // Show existing image preview
    if (image.image_url) {
        const preview = document.getElementById('image_preview');
        preview.querySelector('img').src = image.image_url;
        preview.classList.remove('hidden');
    }
    
    document.getElementById('galleryModal').classList.remove('hidden');
}

function closeGalleryModal() {
    document.getElementById('galleryModal').classList.add('hidden');
}

document.getElementById('galleryForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const imageId = formData.get('image_id');
    const url = imageId ? '/DuAnWebDatLichNail/admin/update-gallery' : '/DuAnWebDatLichNail/admin/create-gallery';
    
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

async function deleteGallery(imageId) {
    if (!confirm('Bạn có chắc chắn muốn xóa ảnh này?')) return;
    
    const formData = new FormData();
    formData.append('image_id', imageId);
    
    try {
        const response = await fetch('/DuAnWebDatLichNail/admin/delete-gallery', {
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
$title = 'Quản lý thư viện ảnh - J.Aesthetic Admin';
$pageTitle = 'Quản lý thư viện ảnh';
require_once APP_PATH . '/views/admin/admin_layout.php';
?>
