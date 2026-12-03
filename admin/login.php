<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer Portal</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>

<body>
    <div class="login-container">
        <div class="login-left">
            <div class="brand">
                CYBER SECURITY
            </div>
            <div class="welcome">
                <h1>
                    Organizer<br>
                    Portal
                </h1>
                <p>
                    Manage conference content, speakers,
                    program and registrations from one secure area.
                </p>
            </div>
            <div class="left-footer">
                Cyber Security conferance . Organizer Area
            </div>

        </div>

        <div class="login-right">
            <div class="login-form-container">
                <h2>Sign in</h2>
                <p class="subtitle">
                    Access your organizer dashboard.
                </p>
                <form action="#" method="POST" id="login-form">

                    <div class="form-group">
                        <label for="email">EMAIL</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="organizer@example.com"
                            required>
                        <label for="password">PASSWORD</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required>
                        <button type="submit">
                            Sign IN
                        </button>
                        <a href="#" class="forgot-password">
                            Forgot password?
                        </a>
                    </div>

                    <p id="message"></p>

                </form>
            </div>

        </div>

    </div>
    <script src="../assets/js/login.js"></script>
</body>

</html>