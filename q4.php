<?php
if(isset($_COOKIE['last_visit'])) {
    $last = $_COOKIE['last_visit'];
    echo "Last visited on: " . $last;
} else {
    echo "This is your first visit!";
}
date_default_timezone_set("Asia/Kolkata");
$current = date("d-m-Y H:i:s");

setcookie("last_visit", $current, time() + 86400);
?>
  
<!DOCTYPE html>
<html>
<head>
    <title>Last Visit</title>
</head>
<body>

<h2>Cookie Example - Last Visit</h2>

</body>
</html>