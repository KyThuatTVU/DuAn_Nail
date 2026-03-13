<?php
ob_start();
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-amber-50 to-amber-100 dark:from-gray-900 dark:to-gray-800 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">Book Your Appointment</h1>
        <p class="text-xl text-gray-700 dark:text-gray-300">Reserve your spot at J.Aesthetic</p>
    </div>
</section>

<!-- Booking Form -->
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div id="alertContainer"></div>

        <form id="bookingForm" class="bg-gray-50 dark:bg-gray-800 p-8 rounded-lg shadow-md">
            <!-- Personal Information -->
            <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Your Information</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Full Name *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Phone Number *</label>
                    <input type="tel" name="phone" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Email Address</label>
                <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <!-- Service Selection -->
            <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Select Service</h2>
            
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Service *</label>
                <select name="service_id" id="serviceSelect" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Choose a service...</option>
                    <?php foreach ($services as $service): ?>
                        <option value="<?php echo $service['service_id']; ?>" data-duration="<?php echo $service['duration_minutes']; ?>">
                            <?php echo htmlspecialchars($service['service_name']); ?> - A$<?php echo number_format($service['price'], 2); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Date & Time -->
            <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Choose Date & Time</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Date *</label>
                    <input type="date" name="booking_date" id="bookingDate" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Time *</label>
                    <select name="booking_time" id="timeSelect" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                        <option value="">Select a time...</option>
                    </select>
                </div>
            </div>

            <!-- Notes -->
            <div class="mb-8">
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Additional Notes</label>
                <textarea name="notes" rows="4" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>
            </div>

            <!-- Submit -->
            <button type="submit" class="w-full px-8 py-3 bg-gradient-to-r from-amber-400 to-amber-600 text-white rounded-lg font-bold hover:shadow-lg transition">
                Confirm Booking
            </button>
        </form>
    </div>
</section>

<script>
const bookingForm = document.getElementById('bookingForm');
const serviceSelect = document.getElementById('serviceSelect');
const bookingDate = document.getElementById('bookingDate');
const timeSelect = document.getElementById('timeSelect');
const alertContainer = document.getElementById('alertContainer');

// Set minimum date to today
const today = new Date().toISOString().split('T')[0];
bookingDate.setAttribute('min', today);

// Load available times when date changes
bookingDate.addEventListener('change', loadAvailableTimes);
serviceSelect.addEventListener('change', updateDuration);

async function loadAvailableTimes() {
    const date = bookingDate.value;
    if (!date) return;

    try {
        const response = await fetch(`/api/available-times?date=${date}`);
        const data = await response.json();
        
        timeSelect.innerHTML = '<option value="">Select a time...</option>';
        data.times.forEach(time => {
            const option = document.createElement('option');
            option.value = time;
            option.textContent = time;
            timeSelect.appendChild(option);
        });
    } catch (error) {
        showAlert('Error loading available times', 'error');
    }
}

function updateDuration() {
    const selected = serviceSelect.options[serviceSelect.selectedIndex];
    const duration = selected.getAttribute('data-duration');
    // Store duration for later use if needed
}

bookingForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = {
        name: bookingForm.name.value,
        phone: bookingForm.phone.value,
        email: bookingForm.email.value,
        service_id: parseInt(bookingForm.service_id.value),
        booking_date: bookingForm.booking_date.value,
        booking_time: bookingForm.booking_time.value,
        duration_minutes: parseInt(serviceSelect.options[serviceSelect.selectedIndex].getAttribute('data-duration')),
        notes: bookingForm.notes.value
    };

    try {
        const response = await fetch('/booking/create', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        const result = await response.json();

        if (result.success) {
            showAlert('Booking confirmed! We will contact you shortly.', 'success');
            bookingForm.reset();
            timeSelect.innerHTML = '<option value="">Select a time...</option>';
        } else {
            showAlert(result.error || 'Booking failed', 'error');
        }
    } catch (error) {
        showAlert('An error occurred. Please try again.', 'error');
    }
});

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `p-4 rounded-lg mb-6 ${
        type === 'success' 
            ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 border border-green-300 dark:border-green-700'
            : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 border border-red-300 dark:border-red-700'
    }`;
    alertDiv.textContent = message;
    alertContainer.innerHTML = '';
    alertContainer.appendChild(alertDiv);
    
    if (type === 'success') {
        setTimeout(() => alertDiv.remove(), 5000);
    }
}
</script>

<?php
$content = ob_get_clean();
$title = 'Book Appointment - J.Aesthetic';
require_once APP_PATH . '/views/layout.php';
?>
