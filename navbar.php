<?php session_start(); ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand fw-bold" href="#">CDMS</a>

    <div class="ms-auto">
        <?php if(isset($_SESSION['user'])){ ?>
            <span class="text-white me-3">
                👋 <?php echo $_SESSION['user']['name']; ?>
            </span>
            <a href="<?php echo BASE_URL; ?>logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php } ?>
    </div>
</nav>
