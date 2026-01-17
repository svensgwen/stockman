<?php
    session_start();
    session_destroy(); // clears old session redirects
?>
<?php require_once('./config.php'); ?>
<?php redirect('admin/index.php'); ?>