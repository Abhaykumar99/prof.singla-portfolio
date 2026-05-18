<?php
require_once 'includes/auth.php';

$success = '';
$error = '';

// Handle Mark as Read
if (isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    $update = $pdo->prepare("UPDATE contact_submissions SET is_read = 1 WHERE id=?");
    $update->execute([$id]);
    $success = "Message marked as read.";
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete = $pdo->prepare("DELETE FROM contact_submissions WHERE id=?");
    $delete->execute([$id]);
    $success = "Message deleted.";
}

// Fetch submissions
$stmt = $pdo->query("SELECT * FROM contact_submissions ORDER BY submitted_at DESC");
$messages = $stmt->fetchAll();

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-7xl mx-auto">
        
        <div class="mb-8 border-b border-white/10 pb-4">
            <h1 class="font-serif text-3xl font-bold text-white">Inbox</h1>
            <p class="text-muted text-sm mt-1">Manage messages received from the contact form.</p>
        </div>

        <?php if($success): ?>
            <div class="bg-green-500/10 border border-green-500/50 text-green-500 p-4 rounded-lg mb-6"><?= $success ?></div>
        <?php endif; ?>

        <div class="bg-card border border-white/5 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-navy-800 border-b border-white/10 text-xs uppercase tracking-wider text-muted">
                            <th class="py-4 px-6 font-medium">Date</th>
                            <th class="py-4 px-6 font-medium">Sender</th>
                            <th class="py-4 px-6 font-medium">Subject</th>
                            <th class="py-4 px-6 font-medium">Message</th>
                            <th class="py-4 px-6 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if(empty($messages)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-8">Inbox is empty.</td></tr>
                        <?php endif; ?>
                        
                        <?php foreach($messages as $msg): ?>
                            <tr class="border-b border-white/5 hover:bg-navy-800/50 transition-colors <?= $msg['is_read'] ? 'opacity-70' : 'bg-navy-900/30' ?>">
                                <td class="py-4 px-6 text-muted whitespace-nowrap">
                                    <?= date('M d, Y h:i A', strtotime($msg['submitted_at'])) ?>
                                    <?php if(!$msg['is_read']): ?>
                                        <span class="ml-2 inline-block w-2 h-2 rounded-full bg-gold-500"></span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-white"><?= htmlspecialchars($msg['full_name']) ?></div>
                                    <a href="mailto:<?= htmlspecialchars($msg['email']) ?>" class="text-gold-500 hover:text-gold-400 text-xs"><?= htmlspecialchars($msg['email']) ?></a>
                                </td>
                                <td class="py-4 px-6 text-white font-medium"><?= htmlspecialchars($msg['subject']) ?></td>
                                <td class="py-4 px-6 text-muted" style="max-width: 300px;">
                                    <div class="truncate" title="<?= htmlspecialchars($msg['message']) ?>"><?= htmlspecialchars($msg['message']) ?></div>
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <?php if(!$msg['is_read']): ?>
                                        <a href="?read=<?= $msg['id'] ?>" class="text-xs uppercase tracking-widest text-green-400 hover:text-green-300 font-bold mr-3"><i class="fas fa-check"></i> Mark Read</a>
                                    <?php endif; ?>
                                    <a href="?delete=<?= $msg['id'] ?>" onclick="return confirm('Delete this message completely?');" class="text-xs uppercase tracking-widest text-red-400 hover:text-red-300 font-bold"><i class="fas fa-trash"></i> Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>
</div>
</body>
</html>
