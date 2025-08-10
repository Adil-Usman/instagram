<?php 
session_start();

// Redirect only if user is NOT logged in
if (empty($_SESSION['user_id']) || empty($_SESSION['ticket']) || empty($_SESSION['fullname'])) {
    header("Location: http://localhost/instagram/instagram_b22-main/sign-up.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include './bootstrap.php'; ?>
    <title>Instagram</title>
</head>

<body>

    <!-- sidebar footer -->
    <?php include './sidebar-footer.php'; ?>
    <?php include './post-modal.php'; ?>

    <?php 
        if (isset($_SESSION['welcome'])) {
            include './welcome.php';
        }
        unset($_SESSION['welcome']);
    ?>

    <div class="container-fluid ps-0">
        <div class="row">
            <!-- sidebar -->
            <div class="col-2">
                <?php include './sidebar.php'; ?>
            </div>

            <!-- main content -->
            <div style="height:97vh;overflow-y:scroll"
                class="col-xl-7 col-md-10 p-5 d-flex flex-column main-content align-items-center">
                <?php include './main-content.php'; ?>
            </div>

            <!-- user section -->
            <div class="col-xl-3 py-5">
                <div class="d-flex">
                    <div class="d-flex align-items-center gap-3">
                        <?php 
                            include './config.php';
                            $user_id = intval($_SESSION['user_id']); // safe integer conversion

                            $user_image_query = "SELECT profile_image FROM users WHERE id = $user_id";
                            $result = mysqli_query($connection, $user_image_query);

                            if ($result && mysqli_num_rows($result) > 0) {
                                foreach ($result as $value) {
                                    if (empty($value['profile_image'])) {
                                        echo "<img src='https://cdn-icons-png.flaticon.com/256/3177/3177440.png' 
                                            alt='Profile' width='60px' height='60px' 
                                            class='rounded-circle object-fit-cover' 
                                            id='profileImage' style='cursor:pointer;'>";
                                    } else {
                                        echo "<img src='./profile_images/{$value['profile_image']}' 
                                            alt='Profile' width='60px' height='60px' 
                                            class='rounded-circle object-fit-cover' id='profileImage'>";
                                    }
                                }
                            } else {
                                // Default image if query fails or no record
                                echo "<img src='https://cdn-icons-png.flaticon.com/256/3177/3177440.png' 
                                    alt='Profile' width='60px' height='60px' 
                                    class='rounded-circle object-fit-cover' 
                                    id='profileImage' style='cursor:pointer;'>";
                            }
                        ?>
                        <div class="">
                            <h6 class="m-0">
                                <?php echo htmlspecialchars($_SESSION['ticket']); ?>
                            </h6>
                            <p class="text-secondary m-0 text-sm">
                                <?php echo htmlspecialchars($_SESSION['fullname']); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between col-6 my-3">
                    <h6 class="text-secondary text-sm">Suggested for you</h6>
                    <h6 class="text-dark text-sm">See All</h6>
                </div>
            </div>
            <!-- message is fixed -->
        </div>
    </div>

</body>
</html>
