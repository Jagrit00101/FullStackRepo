<?php
// Shared by add.php and edit.php. $id is null when adding.
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$errors = [];
$title = $record['Title'] ?? '';
$description = $record['Description'] ?? '';
$level = $record['Level'] ?? 'Beginner';
$weeks = $record['LengthWeeks'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $weeks = trim($_POST['weeks'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required (maximum 100 characters).';
    }
    if ($description === '' || mb_strlen($description) > 255) {
        $errors[] = 'Description is required (maximum 255 characters).';
    }
    if (!in_array($level, $levels, true)) {
        $errors[] = 'Choose a level.';
    }
    if (filter_var($weeks, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]) === false) {
        $errors[] = 'Weeks must be a whole number from 1 to 52.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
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
        $data = [
            'title' => $title,
            'description' => $description,
            'level' => $level,
            'weeks' => (int) $weeks,
            'image' => $imageFile,
        ];
        try {
            if ($id === null) {
                // Image and AltText are the Week 3 columns for web links
                $stmt = $pdo->prepare(
                    "INSERT INTO Course (Title, Description, Image, AltText, Level, LengthWeeks, MainImage)
                     VALUES (:title, :description, '', '', :level, :weeks, :image)"
                );
                $stmt->execute($data);
            } else {
                $stmt = $pdo->prepare(
                    'UPDATE Course SET Title = :title, Description = :description, Level = :level,
                     LengthWeeks = :weeks, MainImage = COALESCE(:image, MainImage)
                     WHERE CourseID = :id'
                );
                $stmt->execute($data + ['id' => $id]);

                if ($imageFile !== null && !empty($record['MainImage'])) {
                    $oldPath = __DIR__ . '/uploads/' . basename($record['MainImage']);
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

require __DIR__ . '/header.php';
?>
<main class="narrow">
  <h2><?= $id === null ? 'Add Course' : 'Edit Course' ?></h2>

  <?php if ($errors): ?>
    <ul class="errors">
      <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <form class="form" method="post" enctype="multipart/form-data">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>

    <label for="level">Level</label>
    <select id="level" name="level">
      <?php foreach ($levels as $option): ?>
        <option <?= $level === $option ? 'selected' : '' ?>><?= $option ?></option>
      <?php endforeach; ?>
    </select>

    <label for="weeks">Length in weeks</label>
    <input type="number" id="weeks" name="weeks" value="<?= htmlspecialchars((string) $weeks) ?>">

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

    <button type="submit"><?= $id === null ? 'Add' : 'Save changes' ?></button>
    <a href="index.php">Cancel</a>
  </form>
</main>
</body>
</html>
