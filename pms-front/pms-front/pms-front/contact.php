<?php 
require_once('inc/header.php'); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);

    if ($name && $email && $message) {
        
        $file = 'contacts.json';
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }

        
        $data = json_decode(file_get_contents($file), true);

        
        $data[] = [
            "id"        => uniqid(),
            "name"      => $name,
            "email"     => $email,
            "message"   => $message,
            "created_at"=> date("Y-m-d H:i:s")
        ];

        
        if (file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT))) {
            $success = "Message sent successfully!";
        } else {
            $error = "Something went wrong while saving your message.";
        }
    } else {
        $error = "All fields are required.";
    }
}
?>

<!-- Header-->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Contact Us</h1>
            <p class="lead fw-normal text-white-50 mb-0">We would love to hear from you</p>
        </div>
    </div>
</header>

<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-8 mx-auto">

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php elseif (!empty($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form action="" method="post" class="form border my-2 p-3">
                    <div class="mb-3">
                        <label for="">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="">Message</label>
                        <textarea name="message" class="form-control" rows="7" required></textarea>
                    </div>
                    <div class="mb-3">
                        <input type="submit" value="Send" class="btn btn-success">
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>
