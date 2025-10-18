<?php 
session_start();
date_default_timezone_set('Asia/Shanghai');
if ($_SESSION['admin'] != 1) {
echo '<meta http-equiv="refresh" content="0;url=./">';
exit;
}

?>