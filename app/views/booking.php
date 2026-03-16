<?php
ob_start();
?>

<!-- Booking Section -->
<section class="min-h-screen bg-gradient-to-br from-pink-50 via-white to-pink-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold bg-gradient-to-r from-pink-500 to-pink-600 bg-clip-text text-transparent mb-2">
                Book Now
            </h1>
        </div>

        <!-- Booking Form -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-8 md:p-10">
            <form id="appointmentForm">
                
                <!-- Two Column Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    
                    <!-- Left Column -->
                    <div class="space-y-8">
                        
                        <!-- Step 1: Phone Number -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-500 to-pink-600 flex items-center justify-center text-white font-bold text-lg">
                                    1
                                </div>
                                <label class="text-lg font-bold text-gray-900 dark:text-white">
                                    Phone Number
                                </label>
                            </div>
                            <input type="tel" name="phone" required placeholder="Enter phone number"
                                   class="w-full px-5 py-4 border-2 border-gray-200 dark:border-gray-600 rounded-2xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 dark:bg-gray-700 dark:text-white text-lg transition-all">
                        </div>

                        <!-- Step 2: Name -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-500 to-pink-600 flex items-center justify-center text-white font-bold text-lg">
                                    2
                                </div>
                                <label class="text-lg font-bold text-gray-900 dark:text-white">
                                    Full Name
                                </label>
                            </div>
                            <input type="text" name="name" required placeholder="Your name"
                                   class="w-full px-5 py-4 border-2 border-gray-200 dark:border-gray-600 rounded-2xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 dark:bg-gray-700 dark:text-white text-lg transition-all">
                        </div>

                        <!-- Step 3: Shop Selection -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-500 to-pink-600 flex items-center justify-center text-white font-bold text-lg">
                                    3
                                </div>
                                <label class="text-lg font-bold text-gray-900 dark:text-white">
                                    Select Shop
                                </label>
                            </div>
                            <select name="shop_id" required
                                    class="w-full px-5 py-4 border-2 border-gray-200 dark:border-gray-600 rounded-2xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 dark:bg-gray-700 dark:text-white text-lg transition-all">
                                <option value="">Choose a shop</option>
                                <?php foreach ($shops as $shop): ?>
                                <option value="<?php echo $shop['shop_id']; ?>">
                                    <?php echo htmlspecialchars($shop['shop_name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Step 4: Date Selection -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-500 to-pink-600 flex items-center justify-center text-white font-bold text-lg">
                                    4
                                </div>
                                <label class="text-lg font-bold text-gray-900 dark:text-white">
                                    Select Date
                                </label>
                            </div>
                            <div id="dateGrid" class="grid grid-cols-4 gap-3">
                                <!-- Dates will be generated by JavaScript -->
                            </div>
                            <input type="hidden" name="booking_date" id="selectedDate" required>
                        </div>

                    </div>

                    <!-- Right Column -->
                    <div class="space-y-8">
                        
                        <!-- Step 5: Time Selection -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-500 to-pink-600 flex items-center justify-center text-white font-bold text-lg">
                                    5
                                </div>
                                <label class="text-lg font-bold text-gray-900 dark:text-white">
                                    Select Time (09:00 - 21:00)
                                </label>
                            </div>
                            <div id="timeGrid" class="grid grid-cols-4 gap-2">
                                <!-- Times will be generated by JavaScript -->
                            </div>
                            <input type="hidden" name="booking_time" id="selectedTime" required>
                        </div>

                        <!-- Step 6: Service Selection -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-500 to-pink-600 flex items-center justify-center text-white font-bold text-lg">
                                    6
                                </div>
                                <label class="text-lg font-bold text-gray-900 dark:text-white">
                                    Select Service
                                </label>
                            </div>
                            <select name="service_id" required
                                    class="w-full px-5 py-4 border-2 border-gray-200 dark:border-gray-600 rounded-2xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 dark:bg-gray-700 dark:text-white text-lg transition-all">
                                <option value="">Choose a service</option>
                                <?php foreach ($services as $service): ?>
                                <option value="<?php echo $service['service_id']; ?>" 
                                        data-duration="<?php echo $service['duration_minutes']; ?>">
                                    <?php echo htmlspecialchars($service['service_name']); ?> - 
                                    A$<?php echo number_format($service['price'], 2); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Step 7: Notes -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-500 to-pink-600 flex items-center justify-center text-white font-bold text-lg">
                                    ✏️
                                </div>
                                <label class="text-lg font-bold text-gray-900 dark:text-white">
                                    Special Requests (Optional)
                                </label>
                            </div>
                            <textarea name="notes" rows="4" placeholder="E.g: Gel manicure, Gel pedicure..."
                                      class="w-full px-5 py-4 border-2 border-gray-200 dark:border-gray-600 rounded-2xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 dark:bg-gray-700 dark:text-white text-lg transition-all resize-none"></textarea>
                        </div>

                    </div>
                </div>

                <!-- Submit Button (Full Width) -->
                <div class="mt-8">
                    <button type="submit"
                            class="w-full py-5 bg-gradient-to-r from-pink-500 to-pink-600 text-white rounded-2xl font-bold text-xl hover:shadow-2xl hover:scale-[1.02] transition-all duration-300">
                        Book Now
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
// Generate dates (next 7 days + "More" button)
function generateDates() {
    const dateGrid = document.getElementById('dateGrid');
    const today = new Date();
    
    for (let i = 0; i < 7; i++) {
        const date = new Date(today);
        date.setDate(today.getDate() + i);
        
        const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        const dayName = dayNames[date.getDay()];
        const dateStr = date.getDate().toString().padStart(2, '0') + '/' + 
                       (date.getMonth() + 1).toString().padStart(2, '0');
        const fullDate = date.toISOString().split('T')[0];
        
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'date-btn p-4 rounded-2xl border-2 border-pink-200 bg-pink-50 hover:bg-pink-100 dark:bg-pink-900/20 dark:border-pink-800 dark:hover:bg-pink-900/40 transition-all text-center';
        btn.innerHTML = `
            <div class="text-sm font-bold text-pink-600 dark:text-pink-400">${dayName}</div>
            <div class="text-lg font-bold text-gray-900 dark:text-white mt-1">${dateStr}</div>
        `;
        btn.dataset.date = fullDate;
        btn.onclick = () => selectDate(btn, fullDate);
        dateGrid.appendChild(btn);
    }
    
    // Add "More" button
    const moreBtn = document.createElement('button');
    moreBtn.type = 'button';
    moreBtn.className = 'p-4 rounded-2xl border-2 border-dashed border-pink-300 hover:border-pink-500 hover:bg-pink-50 dark:border-pink-700 dark:hover:bg-pink-900/20 transition-all flex items-center justify-center';
    moreBtn.innerHTML = `
        <div class="text-center">
            <div class="text-3xl text-pink-500">+</div>
            <div class="text-sm font-bold text-pink-600 dark:text-pink-400 mt-1">More</div>
        </div>
    `;
    moreBtn.onclick = () => {
        const input = document.createElement('input');
        input.type = 'date';
        input.min = new Date().toISOString().split('T')[0];
        input.onchange = (e) => {
            document.getElementById('selectedDate').value = e.target.value;
            document.querySelectorAll('.date-btn').forEach(b => b.classList.remove('!bg-pink-500', '!text-white', '!border-pink-500'));
        };
        input.click();
    };
    dateGrid.appendChild(moreBtn);
}

// Generate time slots (09:00 - 21:00)
function generateTimes() {
    const timeGrid = document.getElementById('timeGrid');
    const times = [];
    
    for (let hour = 9; hour <= 21; hour++) {
        times.push(`${hour.toString().padStart(2, '0')}:00`);
    }
    
    times.forEach(time => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'time-btn px-4 py-3 rounded-xl border-2 border-gray-200 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:hover:bg-gray-600 transition-all text-center font-semibold text-gray-700 dark:text-gray-300';
        btn.textContent = time;
        btn.dataset.time = time;
        btn.onclick = () => selectTime(btn, time);
        timeGrid.appendChild(btn);
    });
}

// Select date
function selectDate(btn, date) {
    document.getElementById('selectedDate').value = date;
    document.querySelectorAll('.date-btn').forEach(b => {
        b.classList.remove('!bg-pink-500', '!border-pink-500');
        b.querySelectorAll('div').forEach(d => d.classList.remove('!text-white'));
    });
    btn.classList.add('!bg-pink-500', '!border-pink-500');
    btn.querySelectorAll('div').forEach(d => d.classList.add('!text-white'));
}

// Select time
function selectTime(btn, time) {
    document.getElementById('selectedTime').value = time;
    document.querySelectorAll('.time-btn').forEach(b => {
        b.classList.remove('!bg-pink-500', '!text-white', '!border-pink-500');
    });
    btn.classList.add('!bg-pink-500', '!text-white', '!border-pink-500');
}

// Initialize
generateDates();
generateTimes();

// Form submission
document.getElementById('appointmentForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const serviceSelect = this.querySelector('[name="service_id"]');
    const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
    
    // Validate required fields
    if (!formData.get('booking_date')) {
        alert('Please select a date!');
        return;
    }
    if (!formData.get('booking_time')) {
        alert('Please select a time!');
        return;
    }
    
    const data = {
        shop_id: formData.get('shop_id'),
        name: formData.get('name'),
        phone: formData.get('phone'),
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
            alert('✅ Booking successful! We will contact you soon.');
            this.reset();
            document.querySelectorAll('.date-btn, .time-btn').forEach(b => {
                b.classList.remove('!bg-pink-500', '!text-white', '!border-pink-500');
            });
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            alert('❌ Booking failed: ' + (result.error || 'Unknown error'));
        }
    } catch (error) {
        alert('❌ Error: ' + error.message);
    }
});
</script>

<?php
$content = ob_get_clean();
$title = 'Book Appointment - Professional Nail Salons';
require_once APP_PATH . '/views/layout.php';
?>
