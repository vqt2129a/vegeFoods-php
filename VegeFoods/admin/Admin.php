<?php ob_start(); ?>
<h1> Admin Page</h1>
<?php
$content = ob_get_clean();
include 'LayoutAdmin.php';
?>