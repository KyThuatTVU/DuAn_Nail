<?php
ob_start();
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-amber-50 to-amber-100 dark:from-gray-900 dark:to-gray-800 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">Gallery</h1>
        <p class="text-xl text-gray-700 dark:text-gray-300">Explore our portfolio of beautiful nail designs</p>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($gallery as $image): ?>
                <?php include APP_PATH . '/components/GalleryImage.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-16 bg-gradient-to-r from-amber-400 to-amber-600 dark:from-amber-900 dark:to-amber-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-serif font-bold text-white mb-4">Inspired by Our Work?</h2>
        <p class="text-amber-50 mb-6">Book your appointment and let us create something beautiful for you</p>
        <a href="/booking" class="inline-block px-8 py-3 bg-white text-amber-600 rounded-full font-bold hover:shadow-lg transition">
            Book Now
        </a>
    </div>
</section>

<?php
$content = ob_get_clean();
$title = 'Gallery - J.Aesthetic';
require_once APP_PATH . '/views/layout.php';
?>
