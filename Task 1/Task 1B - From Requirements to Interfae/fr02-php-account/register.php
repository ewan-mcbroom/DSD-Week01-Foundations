<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Crate a ToKa Fitness Account.">
    <meta name="author" content="Ewan McBroom">
    <title>Create an account | ToKa Fitness</title>
    <link rel="stylesheet" href="styles.css">
</head>

<?php 
$message = ""; 
$name = ""; 
$email = ""; 
 
if ($_SERVER["REQUEST_METHOD"] === "POST") { 
    $name = trim($_POST["full-name"] ?? ""); 
    $email = trim($_POST["email"] ?? ""); 
 
    if ($name === "" || $email === "") { 
        $message = "Enter your name and email address.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { 
        $message = "Enter an email address in a valid format.";
    } elseif (!$name === $email) { 
        $message = "Your passwords don't match.";
    } else { 
        $message = "Form received for " . $name . "."; 
    } 
} 
?>

<body>
    <header>
        <div class="site-header">
            <p class="site-name">ToKa Fitness</p>
        </div>

        <img src="images/aldi-logo.png" alt="Aldi logo" class="aldi-logo">
        <h1 id="account-heading">Create your account</h1>
        <p>Create an account to manage your fitness plans.</p>
    </header>
    <main>
        <section class="account-section" aria-labelledby="account-heading">

            <div class="account-panel">
                <?php 
                if ($message !== "") { 
                    echo "<p class=\"success\">" . htmlspecialchars($message) . "</p>"; 
                } 
                ?> 

                <form class="account-form" method="post" action="">
                    <div class="form-group">
                        <label for="full-name">Full name</label>

                        <input
                            type="text"
                            id="full-name"
                            name="full-name"
                            autocomplete="name"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email address</label>

                        <input
                            type="text"
                            id="email"
                            name="email"
                            autocomplete="email"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="password"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="password">Confirm Password</label>

                        <input 
                            type="password" 
                            id="confirm-password" 
                            name="confirm-password" 
                            required>
                    </div>

                    <div class="form-actions">
                        <button type="submit">Create account</button>
                        <a href="index.html">Cancel and return</a>
                    </div>
                </form>

                <div class="sign-in-link">
                    <p>
                        Already have an account?
                        <a href="login.html">Sign in</a>.
                    </p>
                </div>

            </div>

        </section>
    </main>

    <footer>
        <div class="site-footer">
            <p>&copy; 2026 ToKa Fitness</p>
        </div>
    </footer>
</body>
</html>