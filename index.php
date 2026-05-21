<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Employee Management</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include 'include/header.php'; ?>

<div class="main-wrapper">

    <?php include 'include/sidebar.php'; ?>

    <div class="content-area" id="app">

    </div>

</div>

<?php include 'include/footer.php'; ?>
<script
  src="https://code.jquery.com/jquery-4.0.0.min.js"
  integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao="
  crossorigin="anonymous"></script>
<script src="assets/js/app.js"></script>

</body>
</html>