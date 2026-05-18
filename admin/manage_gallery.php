<?php
require_once 'includes/auth.php';

$success = '';
$error = '';

// Handle Image Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_image'])) {
    $caption = $_POST['caption'] ?? '';
    $display_order = $_POST['display_order'] ?? 0;
    
    // Check if a file was selected
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../assets/images/gallery/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileSize = $_FILES['image']['size'];
        $fileType = $_FILES['image']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        
        $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        
        if (in_array($fileExtension, $allowedExts)) {
            $newFileName = uniqid('img_', true) . '.' . $fileExtension;
            $destPath = $uploadDir . $newFileName;
            
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $dbPath = 'assets/images/gallery/' . $newFileName;
                $insert = $pdo->prepare("INSERT INTO gallery (image_path, caption, display_order) VALUES (?, ?, ?)");
                $insert->execute([$dbPath, $caption, $display_order]);
                $success = "Image uploaded successfully.";
            } else {
                $error = "There was an error moving the uploaded file.";
            }
        } else {
            $error = "Upload failed. Allowed types: " . implode(", ", $allowedExts);
        }
    } elseif (!empty($_POST['image_url'])) {
        // Fallback to URL if provided
        $url = $_POST['image_url'];
        $insert = $pdo->prepare("INSERT INTO gallery (image_path, caption, display_order) VALUES (?, ?, ?)");
        $insert->execute([$url, $caption, $display_order]);
        $success = "Image link added successfully.";
    } else {
        $error = "Please select an image file or provide a URL.";
    }
}

// Handle Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_gallery'])) {
    try {
        $pdo->beginTransaction();
        foreach ($_POST['gallery'] as $id => $item) {
            $update = $pdo->prepare("UPDATE gallery SET caption=?, display_order=? WHERE id=?");
            $update->execute([$item['caption'], $item['display_order'], $id]);
        }
        $pdo->commit();
        $success = "Gallery updated successfully.";
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Error updating gallery: " . $e->getMessage();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Find file to delete
    $stmt = $pdo->prepare("SELECT image_path FROM gallery WHERE id=?");
    $stmt->execute([$id]);
    $img = $stmt->fetch();
    if ($img && strpos($img['image_path'], 'http') !== 0) {
        $file_path = '../' . $img['image_path'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    $delete = $pdo->prepare("DELETE FROM gallery WHERE id=?");
    $delete->execute([$id]);
    $success = "Image deleted.";
}

// Fetch gallery
$stmt = $pdo->query("SELECT * FROM gallery ORDER BY display_order ASC");
$gallery = $stmt->fetchAll();

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex justify-between items-center mb-8 border-b border-white/10 pb-4">
            <div>
                <h1 class="font-serif text-3xl font-bold text-white">Manage Photo Gallery</h1>
                <p class="text-muted text-sm mt-1">Upload and organize images for the gallery page.</p>
            </div>
            <button onclick="document.getElementById('addForm').classList.toggle('hidden')" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                + Add Image
            </button>
        </div>

        <?php if($success): ?>
            <div class="bg-green-500/10 border border-green-500/50 text-green-500 p-4 rounded-lg mb-6"><?= $success ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-lg mb-6"><?= $error ?></div>
        <?php endif; ?>

        <!-- Add New Form -->
        <div id="addForm" class="bg-card border border-white/5 rounded-xl p-6 mb-8 hidden">
            <h3 class="font-serif text-xl font-bold text-white mb-4">Upload New Image</h3>
            <form method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Upload File</label>
                        <input type="file" name="image" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" accept="image/*">
                        <div class="mt-2 text-center text-muted font-bold text-xs">OR</div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mt-2 mb-2">External URL</label>
                        <input type="url" name="image_url" placeholder="https://..." class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500">
                    </div>
                    <div>
                        <div class="mb-4">
                            <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Caption</label>
                            <input type="text" name="caption" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Display Order</label>
                            <input type="number" name="display_order" value="0" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <button type="submit" name="upload_image" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Upload
                    </button>
                </div>
            </form>
        </div>

        <!-- Gallery Grid -->
        <form method="POST">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-6">
                <?php foreach($gallery as $item): ?>
                    <?php 
                        $imgPath = strpos($item['image_path'], 'http') === 0 ? $item['image_path'] : '../' . $item['image_path']; 
                    ?>
                    <div class="bg-card border border-white/5 rounded-xl overflow-hidden group">
                        <div class="h-48 overflow-hidden relative">
                            <img src="<?= htmlspecialchars($imgPath) ?>" alt="Gallery Image" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <a href="?delete=<?= $item['id'] ?>" onclick="return confirm('Delete this image?');" class="absolute top-2 right-2 w-8 h-8 bg-red-500/80 text-white rounded-full flex items-center justify-center hover:bg-red-500 transition-colors shadow-lg">
                                <i class="fas fa-trash text-xs"></i>
                            </a>
                        </div>
                        <div class="p-4">
                            <div class="mb-3">
                                <label class="block text-xs text-muted font-bold mb-1">Caption</label>
                                <input type="text" name="gallery[<?= $item['id'] ?>][caption]" value="<?= htmlspecialchars($item['caption']) ?>" class="w-full bg-surface border border-white/10 rounded px-2 py-1 text-white text-sm focus:outline-none focus:border-gold-500">
                            </div>
                            <div>
                                <label class="block text-xs text-muted font-bold mb-1">Order</label>
                                <input type="number" name="gallery[<?= $item['id'] ?>][display_order]" value="<?= htmlspecialchars($item['display_order']) ?>" class="w-full bg-surface border border-white/10 rounded px-2 py-1 text-white text-sm focus:outline-none focus:border-gold-500" required>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if(!empty($gallery)): ?>
            <div class="bg-card p-6 border border-white/5 rounded-xl text-right">
                <button type="submit" name="update_gallery" class="px-8 py-3 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                    Save Captions & Order
                </button>
            </div>
            <?php else: ?>
                <div class="text-center py-12 text-muted">No images found in the gallery.</div>
            <?php endif; ?>
        </form>

    </div>
</main>
</div>
</body>
</html>
