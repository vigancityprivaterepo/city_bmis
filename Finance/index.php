<?php
// Finance home used to be a menu with the pages loaded in an iframe.
// Navigation is now in the sidebar; keep this URL working for old bookmarks.
header('Location: Transactions.php');
exit;
