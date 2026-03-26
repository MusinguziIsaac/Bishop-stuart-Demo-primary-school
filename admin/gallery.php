<?php
$adminPageTitle = 'Photo Gallery';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/admin_header.php';

$db    = new DatabaseClient(true);
$flash = '';
$flashType = 'success';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id  = sanitize($_POST['gallery_id'] ?? '');
    if ($id) {
        $res  = $db->delete('gallery', 'id=eq.' . urlencode($id));
        $flash = in_array($res['status'], [200,204]) ? 'Image deleted successfully.' : 'Delete failed.';
        $flashType = in_array($res['status'], [200,204]) ? 'success' : 'error';
    }
}

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'upload') {
    $title    = sanitize($_POST['title']    ?? '');
    $category = sanitize($_POST['category'] ?? 'general');
    $desc     = sanitize($_POST['description'] ?? '');

    if (!$title) {
        $flash = 'Title is required.'; $flashType = 'error';
    } elseif (empty($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $flash = 'Please select an image to upload.'; $flashType = 'error';
    } else {
        $validation = validateUpload($_FILES['image'], ALLOWED_IMAGE_TYPES);
        if (!$validation['valid']) {
            $flash = $validation['error']; $flashType = 'error';
        } else {
            $fileName  = generateFileName($_FILES['image']['name']);
            $localPath = __DIR__ . '/../uploads/gallery/' . $fileName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $localPath)) {
                $storageRes = $db->uploadFile('gallery', $fileName, $localPath, $validation['mime']);
                $imageUrl   = $storageRes['url'] ?? '/uploads/gallery/' . $fileName;
                if (!isset($storageRes['url'])) unlink($localPath); // keep only if local fallback

                $insertRes = $db->insert('gallery', [
                    'title'       => $title,
                    'category'    => $category,
                    'description' => $desc,
                    'image_url'   => $imageUrl,
                    'uploaded_by' => $_SESSION['user_id'] ?? null,
                ]);
                $flash = in_array($insertRes['status'], [200,201]) ? 'Image uploaded successfully!' : 'Upload succeeded but database save failed.';
                $flashType = in_array($insertRes['status'], [200,201]) ? 'success' : 'error';
            } else {
                $flash = 'Failed to save the uploaded file.'; $flashType = 'error';
            }
        }
    }
}

$filterCat = sanitize($_GET['cat'] ?? 'all');
$catFilter = $filterCat !== 'all' ? 'category=eq.' . urlencode($filterCat) . '&' : '';
$result = $db->select('gallery', '*', $catFilter . 'order=created_at.desc');
$images = $result['data'] ?? [];
?>

<div class="admin-content">
    <?php if ($flash): ?>
        <div class="admin-alert admin-alert-<?= $flashType ?>"><i class="fas fa-<?= $flashType === 'success' ? 'check' : 'times' ?>-circle"></i> <?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start;">
        <!-- Gallery Grid -->
        <div>
            <!-- Category filter -->
            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px;">
                <?php foreach (['all'=>'All','sports'=>'Sports','academics'=>'Academics','events'=>'Events','graduation'=>'Graduation','general'=>'General'] as $k=>$l): ?>
                    <a href="?cat=<?= $k ?>" style="padding:7px 16px;border-radius:6px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?= $filterCat===$k ? 'var(--admin-sidebar)' : 'var(--admin-white)' ?>;color:<?= $filterCat===$k ? '#fff' : 'var(--admin-text-muted)' ?>;border:1px solid var(--admin-border);"><?= $l ?></a>
                <?php endforeach; ?>
            </div>

            <?php if (empty($images)): ?>
                <div style="text-align:center;padding:60px;background:var(--admin-white);border-radius:12px;border:2px dashed var(--admin-border);">
                    <i class="fas fa-images" style="font-size:3rem;color:var(--admin-border);margin-bottom:14px;"></i>
                    <p style="color:var(--admin-text-muted);">No images uploaded yet. Use the form on the right to add photos.</p>
                </div>
            <?php else: ?>
                <div class="admin-gallery-grid">
                    <?php foreach ($images as $img): ?>
                        <div class="admin-gallery-item">
                            <img src="<?= htmlspecialchars($img['image_url']) ?>" alt="<?= htmlspecialchars($img['title']) ?>" loading="lazy">
                            <div class="admin-gallery-overlay">
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this image permanently?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="gallery_id" value="<?= $img['id'] ?>">
                                    <button type="submit" class="btn-action btn-delete" style="font-size:.75rem;"><i class="fas fa-trash"></i> Delete</button>
                                </form>
                            </div>
                            <div style="padding:8px 10px;background:var(--admin-white);border-top:1px solid var(--admin-border);">
                                <div style="font-size:.78rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($img['title']) ?></div>
                                <div style="font-size:.7rem;color:var(--admin-text-muted);"><?= ucfirst($img['category']) ?> · <?= date('d M Y', strtotime($img['created_at'])) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Upload Form -->
        <div class="admin-form-card" style="position:sticky;top:80px;">
            <h3 style="font-weight:700;margin-bottom:20px;"><i class="fas fa-upload" style="color:var(--admin-accent)"></i> Upload New Image</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="upload">
                <div class="admin-form-group">
                    <label>Image Title *</label>
                    <input type="text" name="title" placeholder="e.g. Sports Day 2026" required>
                </div>
                <div class="admin-form-group">
                    <label>Category *</label>
                    <select name="category">
                        <option value="general">General</option>
                        <option value="sports">Sports</option>
                        <option value="academics">Academics</option>
                        <option value="events">Events</option>
                        <option value="graduation">Graduation</option>
                    </select>
                </div>
                <div class="admin-form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="Optional description..."></textarea>
                </div>
                <div class="admin-form-group">
                    <label>Select Image * (max 5MB)</label>
                    <div style="border:2px dashed var(--admin-border);border-radius:8px;padding:20px;text-align:center;cursor:pointer;" onclick="document.getElementById('galleryFile').click()">
                        <i class="fas fa-image" style="font-size:1.8rem;color:var(--admin-border);margin-bottom:8px;"></i>
                        <p style="font-size:.82rem;color:var(--admin-text-muted);">Click to select image</p>
                        <div id="fileNameDisplay" style="font-size:.78rem;color:var(--admin-sidebar);font-weight:600;margin-top:6px;"></div>
                        <input type="file" id="galleryFile" name="image" accept="image/*" style="display:none" required
                               onchange="document.getElementById('fileNameDisplay').textContent = this.files[0]?.name || ''">
                    </div>
                </div>
                <button type="submit" class="btn-admin btn-admin-primary" style="width:100%;justify-content:center;">
                    <i class="fas fa-cloud-upload-alt"></i> Upload Image
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
