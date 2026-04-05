<!DOCTYPE html>
<html>
<head>
    <title>Upload LHKPN ke Nextcloud</title>
</head>
<body>
    <h2>Upload File LHKPN</h2>
    <form action="<?php echo base_url('lhkpn/upload'); ?>" method="post" enctype="multipart/form-data">
        <input type="file" name="file" required>
        <button type="submit">Upload ke Nextcloud</button>
    </form>
</body>
</html>
