<?php
require_once 'includes/auth.php';

$success = '';
$error = '';

// --- PAPERS CRUD ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_papers'])) {
    try {
        $pdo->beginTransaction();
        foreach ($_POST['papers'] as $id => $item) {
            $update = $pdo->prepare("UPDATE research_papers SET title=?, publisher=?, year=?, description=?, award_label=?, display_order=? WHERE id=?");
            $update->execute([$item['title'], $item['publisher'], $item['year'], $item['description'], $item['award_label'], $item['display_order'], $id]);
        }
        $pdo->commit();
        $success = "Research papers updated successfully.";
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Error updating papers: " . $e->getMessage();
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_paper'])) {
    $title = $_POST['new_p_title'] ?? '';
    $publisher = $_POST['new_p_publisher'] ?? '';
    $year = $_POST['new_p_year'] ?? '';
    $description = $_POST['new_p_description'] ?? '';
    $award_label = $_POST['new_p_award'] ?? '';
    $display_order = $_POST['new_p_order'] ?? 0;
    if (!empty($title)) {
        $insert = $pdo->prepare("INSERT INTO research_papers (title, publisher, year, description, award_label, display_order) VALUES (?, ?, ?, ?, ?, ?)");
        $insert->execute([$title, $publisher, $year, $description, $award_label, $display_order]);
        $success = "New research paper added.";
    }
}
if (isset($_GET['delete_paper'])) {
    $id = (int)$_GET['delete_paper'];
    $pdo->prepare("DELETE FROM research_papers WHERE id=?")->execute([$id]);
    $success = "Research paper deleted.";
}

// --- PROJECTS CRUD ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_projects'])) {
    try {
        $pdo->beginTransaction();
        foreach ($_POST['projects'] as $id => $item) {
            $update = $pdo->prepare("UPDATE research_projects SET title=?, organisation=?, status=?, description=?, display_order=? WHERE id=?");
            $update->execute([$item['title'], $item['organisation'], $item['status'], $item['description'], $item['display_order'], $id]);
        }
        $pdo->commit();
        $success = "Research projects updated successfully.";
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Error updating projects: " . $e->getMessage();
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_project'])) {
    $title = $_POST['new_pr_title'] ?? '';
    $org = $_POST['new_pr_org'] ?? '';
    $status = $_POST['new_pr_status'] ?? 'Completed';
    $description = $_POST['new_pr_description'] ?? '';
    $display_order = $_POST['new_pr_order'] ?? 0;
    if (!empty($title)) {
        $insert = $pdo->prepare("INSERT INTO research_projects (title, organisation, status, description, display_order) VALUES (?, ?, ?, ?, ?)");
        $insert->execute([$title, $org, $status, $description, $display_order]);
        $success = "New research project added.";
    }
}
if (isset($_GET['delete_project'])) {
    $id = (int)$_GET['delete_project'];
    $pdo->prepare("DELETE FROM research_projects WHERE id=?")->execute([$id]);
    $success = "Research project deleted.";
}

// Fetch Data
$papers = $pdo->query("SELECT * FROM research_papers ORDER BY display_order ASC")->fetchAll();
$projects = $pdo->query("SELECT * FROM research_projects ORDER BY display_order ASC")->fetchAll();

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-7xl mx-auto">
        
        <div class="mb-8 border-b border-white/10 pb-4">
            <h1 class="font-serif text-3xl font-bold text-white">Manage Research</h1>
            <p class="text-muted text-sm mt-1">Update research papers, books, and major projects.</p>
        </div>

        <?php if($success): ?>
            <div class="bg-green-500/10 border border-green-500/50 text-green-500 p-4 rounded-lg mb-6"><?= $success ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-lg mb-6"><?= $error ?></div>
        <?php endif; ?>

        <!-- PROJECTS SECTION -->
        <h2 class="font-serif text-2xl font-bold text-gold-500 mb-4 mt-8 flex justify-between items-center">
            Research Projects
            <button onclick="document.getElementById('addProjForm').classList.toggle('hidden')" class="px-4 py-1.5 bg-navy-800 border border-gold-500 text-gold-500 font-bold text-xs uppercase tracking-widest hover:bg-gold-500 hover:text-background transition-colors rounded">
                + Add Project
            </button>
        </h2>

        <div id="addProjForm" class="bg-card border border-white/5 rounded-xl p-6 mb-6 hidden">
            <h3 class="font-bold text-white mb-4">Add New Project</h3>
            <form method="POST" class="flex flex-col gap-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-1">Title</label>
                        <input type="text" name="new_pr_title" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-1">Organisation</label>
                        <input type="text" name="new_pr_org" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-1">Status</label>
                        <select name="new_pr_status" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500">
                            <option value="Completed">Completed</option>
                            <option value="Ongoing">Ongoing</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-1">Order</label>
                        <input type="number" name="new_pr_order" value="0" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-1">Description</label>
                    <textarea name="new_pr_description" rows="2" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500"></textarea>
                </div>
                <div><button type="submit" name="add_project" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase rounded">Save Project</button></div>
            </form>
        </div>

        <div class="bg-card border border-white/5 rounded-xl overflow-hidden mb-12">
            <form method="POST">
                <div class="overflow-x-auto p-6">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs uppercase tracking-wider text-muted border-b border-white/10">
                                <th class="pb-3">Title</th>
                                <th class="pb-3">Organisation</th>
                                <th class="pb-3">Status</th>
                                <th class="pb-3">Order</th>
                                <th class="pb-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($projects as $item): ?>
                            <tr class="border-b border-white/5">
                                <td class="py-3 pr-2"><input type="text" name="projects[<?= $item['id'] ?>][title]" value="<?= htmlspecialchars($item['title']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-1 text-white"></td>
                                <td class="py-3 pr-2"><input type="text" name="projects[<?= $item['id'] ?>][organisation]" value="<?= htmlspecialchars($item['organisation']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-1 text-white"></td>
                                <td class="py-3 pr-2">
                                    <select name="projects[<?= $item['id'] ?>][status]" class="w-full bg-surface border border-white/10 rounded px-3 py-1 text-white">
                                        <option value="Completed" <?= $item['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                                        <option value="Ongoing" <?= $item['status'] == 'Ongoing' ? 'selected' : '' ?>>Ongoing</option>
                                    </select>
                                </td>
                                <td class="py-3 pr-2 w-24"><input type="number" name="projects[<?= $item['id'] ?>][display_order]" value="<?= htmlspecialchars($item['display_order']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-1 text-white"></td>
                                <td class="py-3 text-right"><a href="?delete_project=<?= $item['id'] ?>" class="text-red-400 hover:text-red-300 text-xs font-bold uppercase"><i class="fas fa-trash"></i></a></td>
                            </tr>
                            <input type="hidden" name="projects[<?= $item['id'] ?>][description]" value="<?= htmlspecialchars($item['description']) ?>">
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-white/5 bg-navy-900/50 text-right">
                    <button type="submit" name="update_projects" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest rounded hover:bg-gold-400">Update Projects</button>
                </div>
            </form>
        </div>


        <!-- PAPERS SECTION -->
        <h2 class="font-serif text-2xl font-bold text-gold-500 mb-4 flex justify-between items-center">
            Research Papers & Books
            <button onclick="document.getElementById('addPaperForm').classList.toggle('hidden')" class="px-4 py-1.5 bg-navy-800 border border-gold-500 text-gold-500 font-bold text-xs uppercase tracking-widest hover:bg-gold-500 hover:text-background transition-colors rounded">
                + Add Paper
            </button>
        </h2>

        <div id="addPaperForm" class="bg-card border border-white/5 rounded-xl p-6 mb-6 hidden">
            <h3 class="font-bold text-white mb-4">Add New Paper</h3>
            <form method="POST" class="flex flex-col gap-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-1">Title</label>
                        <input type="text" name="new_p_title" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-1">Year</label>
                        <input type="text" name="new_p_year" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-1">Publisher / Journal</label>
                        <input type="text" name="new_p_publisher" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-1">Award Label (Optional)</label>
                        <input type="text" name="new_p_award" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500">
                    </div>
                </div>
                <div><button type="submit" name="add_paper" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase rounded">Save Paper</button></div>
            </form>
        </div>

        <div class="bg-card border border-white/5 rounded-xl overflow-hidden mb-12">
            <form method="POST">
                <div class="overflow-x-auto p-6">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs uppercase tracking-wider text-muted border-b border-white/10">
                                <th class="pb-3 w-1/3">Title</th>
                                <th class="pb-3">Publisher</th>
                                <th class="pb-3">Year</th>
                                <th class="pb-3">Award</th>
                                <th class="pb-3">Order</th>
                                <th class="pb-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($papers as $item): ?>
                            <tr class="border-b border-white/5">
                                <td class="py-3 pr-2"><input type="text" name="papers[<?= $item['id'] ?>][title]" value="<?= htmlspecialchars($item['title']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-1 text-white"></td>
                                <td class="py-3 pr-2"><input type="text" name="papers[<?= $item['id'] ?>][publisher]" value="<?= htmlspecialchars($item['publisher']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-1 text-white"></td>
                                <td class="py-3 pr-2 w-24"><input type="text" name="papers[<?= $item['id'] ?>][year]" value="<?= htmlspecialchars($item['year']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-1 text-white"></td>
                                <td class="py-3 pr-2"><input type="text" name="papers[<?= $item['id'] ?>][award_label]" value="<?= htmlspecialchars($item['award_label']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-1 text-white"></td>
                                <td class="py-3 pr-2 w-20"><input type="number" name="papers[<?= $item['id'] ?>][display_order]" value="<?= htmlspecialchars($item['display_order']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-1 text-white"></td>
                                <td class="py-3 text-right"><a href="?delete_paper=<?= $item['id'] ?>" class="text-red-400 hover:text-red-300 text-xs font-bold uppercase"><i class="fas fa-trash"></i></a></td>
                            </tr>
                            <input type="hidden" name="papers[<?= $item['id'] ?>][description]" value="<?= htmlspecialchars($item['description']) ?>">
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-white/5 bg-navy-900/50 text-right">
                    <button type="submit" name="update_papers" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest rounded hover:bg-gold-400">Update Papers</button>
                </div>
            </form>
        </div>

    </div>
</main>
</div>
</body>
</html>
