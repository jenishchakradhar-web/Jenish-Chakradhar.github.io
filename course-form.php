<?php
// Shared form for add.php and edit.php.
// Expects: $errors, $title, $description, $category, $buttonText
// Optional: $currentImage (edit page only)
?>
<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="150"
         value="<?= htmlspecialchars($title) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="3"
            maxlength="500"><?= htmlspecialchars($description) ?></textarea>

  <label for="category">Category</label>
  <select id="category" name="category">
    <option value="">Choose a category</option>
    <?php foreach (courseCategories() as $option): ?>
      <option value="<?= htmlspecialchars($option) ?>"
        <?= $category === $option ? 'selected' : '' ?>>
        <?= htmlspecialchars($option) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <?php if (!empty($currentImage)): ?>
    <p>Current image:</p>
    <img class="current-image" src="uploads/<?= rawurlencode($currentImage) ?>" alt="">
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file"
         accept="image/jpeg,image/png,image/webp">

  <button type="submit"><?= htmlspecialchars($buttonText) ?></button>
  <a href="index.php">Cancel</a>
</form>
