<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Codeigniter 4 File Upload - positronx.io</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style>
        .container {
            max-width: 500px;
        }
    </style>
</head>
<body>
<?php
foreach ($errors as $error): ?>
    <li><?= esc($error) ?></li>
<?php
endforeach ?>
<div class="container mt-5">
    <form method="post" action="<?php
    echo site_url('FileUpload/upload'); ?>" enctype="multipart/form-data">
        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>"/>
        <div class="form-group">
            <label>Avatar</label>
            <input type="file" name="userfile" class="form-control">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-danger">Upload</button>
        </div>
    </form>
</div>
</body>
</html>
