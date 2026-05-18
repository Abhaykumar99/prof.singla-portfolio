<?php
require_once 'includes/auth.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $admin_id = $_SESSION['admin_id'] ?? 1; // Fallback to 1 if not set

    if (empty($username)) {
        $error = "Username cannot be empty.";
    } elseif (!empty($new_password) && $new_password !== $confirm_password) {
        $error = "New passwords do not match.";
    } else {
        try {
            if (!empty($new_password)) {
                $hash = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE admins SET username=?, password_hash=? WHERE id=?");
                $stmt->execute([$username, $hash, $admin_id]);
                $success = "Username and password updated successfully.";
            } else {
                $stmt = $pdo->prepare("UPDATE admins SET username=? WHERE id=?");
                $stmt->execute([$username, $admin_id]);
                $success = "Username updated successfully.";
            }
        } catch(Exception $e) {
            $error = "Error updating profile: " . $e->getMessage();
        }
    }
}

// Fetch current admin info
$admin_id = $_SESSION['admin_id'] ?? 1;
$stmt = $pdo->prepare("SELECT username FROM admins WHERE id=?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch();

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-xl mx-auto">
        
        <div class="mb-8 border-b border-white/10 pb-4">
            <h1 class="font-serif text-3xl font-bold text-white">Admin Account Settings</h1>
            <p class="text-muted text-sm mt-1">Change your login username and password.</p>
        </div>

        <?php if($success): ?>
            <div class="bg-green-500/10 border border-green-500/50 text-green-500 p-4 rounded-lg mb-6"><?= $success ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-lg mb-6"><?= $error ?></div>
        <?php endif; ?>

        <div class="bg-card border border-white/5 rounded-xl p-6">
            <form method="POST" class="flex flex-col gap-6">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($admin['username'] ?? 'admin') ?>" class="w-full bg-surface border border-white/10 rounded px-4 py-3 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                
                <hr class="border-white/10 my-2">
                
                <div>
                    <p class="text-xs text-muted mb-4">Leave password fields blank if you do not wish to change your password.</p>
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">New Password</label>
                    <input type="password" name="new_password" class="w-full bg-surface border border-white/10 rounded px-4 py-3 text-white focus:outline-none focus:border-gold-500">
                </div>
                
                <div>
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="w-full bg-surface border border-white/10 rounded px-4 py-3 text-white focus:outline-none focus:border-gold-500">
                </div>

                <div class="mt-4">
                    <button type="submit" class="w-full py-3 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Update Account
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>
</div>
</body>
</html>
