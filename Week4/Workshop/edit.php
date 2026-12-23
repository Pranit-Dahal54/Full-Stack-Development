<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, title, category_id FROM courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$title = $record['title'];
$category_id = $record['category_id'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category_id = $_POST['category_id'] ?? '';

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required.';
    }
    if (!in_array($category_id, ['1', '2'], true)) {
        $errors[] = 'Please select a valid category.';
    }
        if ($category_id === '') {
    $errors[] = 'Please select a category.';
    }
}
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            // Add the prepared INSERT or UPDATE from Step 3.
            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET title = :title,
                     image = COALESCE(:image, image),
                     category_id= :category_id
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'title' => $title,
                'image' => $imageFile, // NULL keeps the current image
                'category_id'=> $category_id,
                'id' => $id,
            ]);
    if ($imageFile !== null && !empty($record['MainImage'])) {
                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['MainImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            header('Location: index.php');
            exit;
        }} 
        catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }

}
?>

<?php if ($errors): ?>
    <ul class="errors">
    <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label for="title">Title</label>
    <input type="text" id="title" name="title"
           value="<?= htmlspecialchars($title) ?>">

    <label>Category:</label>
    <select name="category_id">
        <option value="1" <?= 'category_id' == 1 ? 'selected' : '' ?>>
            Technology
        </option>
        <option value="2" <?= 'category_id' == 2 ? 'selected' : '' ?>>
            Design
        </option>
    </select>

    <button type="submit">Save changes</button>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

</form>

