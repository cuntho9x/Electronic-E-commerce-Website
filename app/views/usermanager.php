<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Manager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="public/styles/usermanager.css">
    <link rel="stylesheet" href="public/styles/header.css">
    <link rel="stylesheet" href="public/styles/footer.css">

</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="user-manager-container">
        <!-- Breadcrumb -->
        <p class="breadcrumb"><a href="/">Home</a> / My Account</p>
        
        <div class="user-manager">
            <!-- Sidebar -->
            <aside class="user-sidebar">
                <h3>Manage My Account</h3>
                <ul>
                    <li><a href="#" class="active">My Profile</a></li>
                    <li><a href="#">Address Book</a></li>
                    <li><a href="#">My Payment Options</a></li>
                </ul>
                <h3>My Orders</h3>
                <ul>
                    <li><a href="#">My Returns</a></li>
                    <li><a href="#">My Cancellations</a></li>
                </ul>
                <h3>My WishList</h3>
            </aside>

            <!-- Main Content -->
            <section class="user-content">
                <h1>Edit Your Profile</h1>
                <form action="save-profile.php" method="POST">
                    <div class="form-group">
                        <label for="first-name">First Name</label>
                        <input type="text" id="first-name" name="first_name" value="Md" required>
                    </div>
                    <div class="form-group">
                        <label for="last-name">Last Name</label>
                        <input type="text" id="last-name" name="last_name" value="Rimel" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="rimel111@gmail.com" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" value="Kingston, 5236, United State" required>
                    </div>
                    <h2>Password Changes</h2>
                    <div class="form-group">
                        <label for="current-password">Current Password</label>
                        <input type="password" id="current-password" name="current_password">
                    </div>
                    <div class="form-group">
                        <label for="new-password">New Password</label>
                        <input type="password" id="new-password" name="new_password">
                    </div>
                    <div class="form-group">
                        <label for="confirm-password">Confirm New Password</label>
                        <input type="password" id="confirm-password" name="confirm_password">
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Save Changes</button>
                    </div>
                </form>
            </section>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>
</body>
</html>
