<?php
ob_start();
?>

<!-- Page Header -->
<section class="relative overflow-hidden" style="height: 400px;">
    <div class="absolute inset-0">
        <img src="/DuAnWebDatLichNail/app/components/img/banner.png" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 h-full flex items-center justify-center">
        <div class="text-center">
            <h1 class="text-6xl md:text-7xl font-bold text-white mb-4 drop-shadow-lg">Book Appointment</h1>
            <p class="text-2xl text-white drop-shadow-md">Choose your preferred location</p>
        </div>
    </div>
</section>

<!-- Shop Selection -->
<section class="py-20 bg-[#ebe5d9] dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-12 text-gray-900 dark:text-white">Select Your Shop</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <?php foreach ($shops as $shop): ?>
            <div class="shop-card bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer border-4 border-transparent hover:border-amber-500" 
                 data-shop-id="<?php echo $shop['shop_id']; ?>"
                 data-shop-name="<?php echo htmlspecialchars($shop['shop_name']); ?>">
                <div class="p-8">
                    <div class="text-4xl mb-4 text-center">📍</div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white text-center">
                        <?php echo htmlspecialchars($shop['shop_name']); ?>
                    </h3>
                    <p class="text-gray-700 dark:text-gray-300 mb-4 text-center leading-relaxed">
                        <?php echo htmlspecialchars($shop['address']); ?>
                    </p>
                    <div class="text-center">
                        <button class="select-shop-btn px-6 py-3 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-full font-bold hover:shadow-lg transition">
                            Select This Shop
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Booking Form (Hidden initially) -->
        <div id="bookingForm" class="hidden max-w-3xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-2xl p-8">
            <div class="mb-6 text-center">
                <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Book Your Appointment</h3>
                <p class="text-lg text-gray-600 dark:text-gray-400">
                    Selected Shop: <span id="selectedShopName" class="font-bold text-amber-600"></span>
                </p>
            </div>

            <form id="appointmentForm" class="space-y-6">
                <input type="hidden" id="shopId" name="shop_id">

                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Full Name *
                    </label>
                    <input type="text" name="name" required
                           class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Phone Number *
                    </label>
                    <input type="tel" name="phone" required
                           class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email (Optional)
                    </label>
                    <input type="email" name="email"
                           class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Service -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Service *
                    </label>
                    <select name="service_id" required
                            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                        <option value="">Select a service</option>
                        <?php foreach ($services as $service): ?>
                        <option value="<?php echo $service['service_id']; ?>" 
                                data-duration="<?php echo $service['duration_minutes']; ?>">
                            <?php echo htmlspecialchars($service['service_name']); ?> - 
                            A$<?php echo number_format($service['price'], 2); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Date *
                    </label>
                    <input type="date" name="booking_date" required
                           min="<?php echo date('Y-m-d'); ?>"
                           class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Time -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Time *
                    </label>
                    <input type="time" name="booking_time" required
                           class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Notes (Optional)
                    </label>
                    <textarea name="notes" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent dark:bg-gray-700 dark:text-white"></textarea>
                </div>

                <!-- Buttons -->
                <div class="flex gap-4">
                    <button type="button" id="backBtn"
                            class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 dark:text-gray-300 rounded-lg font-bold hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                        Back to Shops
                    </button>
                    <button type="submit"
                            class="flex-1 px-6 py-3 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-lg font-bold hover:shadow-lg transition">
                        Confirm Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
// Shop selection
document.querySelectorAll('.shop-card').forEach(card => {
    card.addEventListener('click', function() {
        const shopId = this.dataset.shopId;
        const shopName = this.dataset.shopName;
        
        document.getElementById('shopId').value = shopId;
        document.getElementById('selectedShopName').textContent = shopName;
        
        // Hide shop selection, show form
        document.querySelector('.grid').classList.add('hidden');
        document.getElementById('bookingForm').classList.remove('hidden');
        
        // Scroll to form
        document.getElementById('bookingForm').scrollIntoView({ behavior: 'smooth' });
    });
});

// Back button
document.getElementById('backBtn').addEventListener('click', function() {
    document.querySelector('.grid').classList.remove('hidden');
    document.getElementById('bookingForm').classList.add('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
});

// Form submission
document.getElementById('appointmentForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const serviceSelect = this.querySelector('[name="service_id"]');
    const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
    
    const data = {
        shop_id: formData.get('shop_id'),
        name: formData.get('name'),
        phone: formData.get('phone'),
        email: formData.get('email'),
        service_id: formData.get('service_id'),
        booking_date: formData.get('booking_date'),
        booking_time: formData.get('booking_time'),
        duration_minutes: selectedOption.dataset.duration,
        notes: formData.get('notes')
    };
    
    try {
        const response = await fetch('/DuAnWebDatLichNail/booking/create', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Booking successful! We will contact you soon.');
            this.reset();
            document.querySelector('.grid').classList.remove('hidden');
            document.getElementById('bookingForm').classList.add('hidden');
        } else {
            alert('Booking failed: ' + (result.error || 'Unknown error'));
        }
    } catch (error) {
        alert('Error: ' + error.message);
    }
});
</script>

<?php
$content = ob_get_clean();
$title = 'Book Appointment - Professional Nail Salons';
require_once APP_PATH . '/views/layout.php';
?>
