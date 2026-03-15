<?php
/**
 * Floating Contact Buttons Component
 * Displays animated floating buttons for Phone, Zalo, and Facebook
 */

// Get contact info from database or use defaults
$phone = $store['phone'] ?? '0452369009';
$zalo = $store['zalo'] ?? '0452369009';
$facebook = $store['facebook'] ?? 'https://facebook.com/pntbeauty';
?>

<!-- Floating Contact Buttons -->
<div class="fixed bottom-8 right-8 z-40 flex flex-col gap-4">
    <!-- Phone Button -->
    <a href="tel:<?php echo $phone; ?>" 
       class="floating-btn group relative flex items-center justify-center w-16 h-16 bg-green-500 hover:bg-green-600 text-white rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 animate-pulse-slow">
        <!-- Pulse Ring -->
        <span class="absolute inset-0 rounded-full bg-green-400 animate-pulse-ring"></span>
        <svg class="w-8 h-8 relative z-10" fill="currentColor" viewBox="0 0 20 20">
            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
        </svg>
        <!-- Tooltip -->
        <span class="absolute right-20 bg-gray-900 text-white text-sm px-4 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
            📞 Call: <?php echo $phone; ?>
        </span>
    </a>

    <!-- Zalo Button -->
    <a href="https://zalo.me/<?php echo $zalo; ?>" 
       target="_blank"
       class="floating-btn group relative flex items-center justify-center w-16 h-16 bg-blue-500 hover:bg-blue-600 text-white rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 animate-pulse-slow"
       style="animation-delay: 0.2s;">
        <!-- Pulse Ring -->
        <span class="absolute inset-0 rounded-full bg-blue-400 animate-pulse-ring" style="animation-delay: 0.2s;"></span>
        <svg class="w-8 h-8 relative z-10" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2C6.477 2 2 6.145 2 11.243c0 2.855 1.371 5.424 3.514 7.217v3.54l3.11-1.555c.83.23 1.71.355 2.626.355 5.523 0 10-4.145 10-9.243S17.523 2 12 2zm.945 12.44l-2.558-2.73-4.995 2.73 5.493-5.83 2.62 2.73 4.933-2.73-5.493 5.83z"/>
        </svg>
        <!-- Tooltip -->
        <span class="absolute right-20 bg-gray-900 text-white text-sm px-4 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
            💬 Chat Zalo
        </span>
    </a>

    <!-- Facebook Button -->
    <a href="<?php echo $facebook; ?>" 
       target="_blank"
       class="floating-btn group relative flex items-center justify-center w-16 h-16 bg-blue-600 hover:bg-blue-700 text-white rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 animate-pulse-slow"
       style="animation-delay: 0.4s;">
        <!-- Pulse Ring -->
        <span class="absolute inset-0 rounded-full bg-blue-500 animate-pulse-ring" style="animation-delay: 0.4s;"></span>
        <svg class="w-8 h-8 relative z-10" fill="currentColor" viewBox="0 0 24 24">
            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
        </svg>
        <!-- Tooltip -->
        <span class="absolute right-20 bg-gray-900 text-white text-sm px-4 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
            👍 Facebook
        </span>
    </a>
</div>

<style>
.floating-btn {
    position: relative;
    z-index: 40;
}

.floating-btn:hover {
    transform: scale(1.1);
}

.floating-btn:active {
    transform: scale(0.95);
}

/* Pulse animation for buttons */
@keyframes pulse-slow {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.7;
    }
}

.animate-pulse-slow {
    animation: pulse-slow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Pulse ring animation */
@keyframes pulse-ring {
    0% {
        transform: scale(1);
        opacity: 1;
    }
    100% {
        transform: scale(1.5);
        opacity: 0;
    }
}

.animate-pulse-ring {
    animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Responsive */
@media (max-width: 768px) {
    .floating-btn {
        width: 56px;
        height: 56px;
    }
    
    .floating-btn svg {
        width: 28px;
        height: 28px;
    }
}
</style>
