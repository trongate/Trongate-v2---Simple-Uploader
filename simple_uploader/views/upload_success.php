<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="simple_uploader_module/css/simple_uploader.css">
    <title>Upload Complete</title>
</head>
<body>
    <h1>Upload Complete!</h1>

    <?= flashdata() ?>

    <?php if (!empty($filename)): ?>
        <div class="file-info">
            <p><strong>File Name:</strong></p>
            <p class="file-name"><?= out($filename) ?></p>
        </div>

        <p>
            <a href="<?= BASE_URL ?>simple_uploader_module/uploads/<?= $filename ?>" 
               target="_blank" 
               class="button">
                View File
            </a>
            <?= anchor('simple_uploader', 'Upload Another File', ['class' => 'button secondary']) ?>
        </p>
    <?php else: ?>
        <div class="alert">
            <p>No file information available.</p>
            <p><?= anchor('simple_uploader', 'Upload a File', ['class' => 'button']) ?></p>
        </div>
    <?php endif; ?>
</body>
</html>