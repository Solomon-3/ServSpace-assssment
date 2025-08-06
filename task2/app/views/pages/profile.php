<?php require_once 'templates/header.php'; ?>

<h1><?php echo $data['title']; ?></h1>

<div style="margin-top: 20px; padding: 20px; border: 1px solid #ddd; border-radius: 5px; max-width: 500px;">
    <h2>User Information</h2>
    <p><strong>ID:</strong> <?php echo $data['user']['id']; ?></p>
    <p><strong>Name:</strong> <?php echo $data['user']['name']; ?></p>
    <p><strong>Email:</strong> <?php echo $data['user']['email']; ?></p>
</div>

<p style="margin-top: 20px;">
    <a href="/" style="color: #333; text-decoration: none; padding: 5px 10px; border: 1px solid #333; border-radius: 3px;">
        ← Back to Home
    </a>
</p>

<?php require_once 'templates/footer.php'; ?>
