<?php
require_once 'includes/db.php';

// Fetch Gallery Images
$stmtGallery = $pdo->query("SELECT * FROM gallery ORDER BY display_order ASC");
$gallery = $stmtGallery->fetchAll();

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="pt-32 pb-16 bg-surface border-b border-white/5">
    <div class="max-w-7xl mx-auto px-6 text-center" data-aos="fade-up">
        <span class="text-gold-500 font-sans tracking-[0.2em] uppercase text-xs font-semibold">Moments</span>
        <h1 class="font-serif text-4xl md:text-6xl font-bold text-white mt-4 mb-4">Photo Gallery</h1>
        <div class="flex items-center justify-center space-x-2 text-sm text-muted">
            <a href="index.php" class="hover:text-gold-500 transition-colors">Home</a>
            <span>/</span>
            <span class="text-white">Gallery</span>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-24 bg-background">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if(empty($gallery)): ?>
                <div class="col-span-3 text-center text-muted py-12">No images in the gallery yet.</div>
            <?php endif; ?>
            
            <?php foreach($gallery as $index => $item): 
                $imgPath = htmlspecialchars(strpos($item['image_path'], 'http') === 0 ? $item['image_path'] : $item['image_path']);
            ?>
            <div class="group relative overflow-hidden rounded-xl h-64 border border-white/5" data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 50 ?>">
                <div class="absolute inset-0 bg-navy-900/40 group-hover:bg-transparent transition-all duration-500 z-10 flex flex-col justify-end p-4 opacity-0 group-hover:opacity-100 bg-gradient-to-t from-background to-transparent">
                    <?php if(!empty($item['caption'])): ?>
                    <span class="text-white font-bold text-sm z-20"><?= htmlspecialchars($item['caption']) ?></span>
                    <?php endif; ?>
                </div>
                <img src="<?= $imgPath ?>" alt="<?= htmlspecialchars($item['caption']) ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
