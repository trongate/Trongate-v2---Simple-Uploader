<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="simple_uploader_module/css/simple_uploader.css">
    <title>Upload Form</title>
</head>
<body>
    <h1>Upload Form</h1>
    
    <?= validation_errors() ?>

    <div class="info">
        <p><strong>Allowed file types:</strong> TXT, MD, CSV, LOG</p>
        <p><strong>Maximum file size:</strong> 500 KB</p>
        <p><strong>Note:</strong> For image uploads, use the <code>image</code> module instead.</p>
    </div>

    <?php
    echo form_open_upload('simple_uploader/submit_upload');
    echo form_label('Select File:', ['for' => 'userfile']);

    $select_attr = [
        'id' => 'userfile',
        'size' => '20',
        'accept' => '.txt,.md,.csv,.log'
    ];

    echo form_file_select('userfile', $select_attr);
    echo form_submit('submit', 'Upload File');
    echo form_close();
    ?>
</body>
</html>