<?php
session_start();

require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT id, username, password FROM admins WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($admin = $result->fetch_assoc()) {
        if (password_verify($password, $admin["password"])) {
            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_username"] = $admin["username"];

            header("Location: index.php");
            exit;
        }
    }

    $error = "Invalid username or password.";
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CIRS Admin Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(
                135deg,
                #101d35,
                #1b3b63,
                #274c77
            );
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* LOGIN CONTAINER */
        .login-box {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            padding: 40px 35px;
            border-radius: 16px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.25);
            animation: fadeIn 0.6s ease;
        }

        /* LOGO */
        .login-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 20px;
            background: #eaf0f8;
            color: #17365d;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
        }

        /* TITLE */
        .login-box h2 {
            text-align: center;
            color: #17365d;
            font-size: 26px;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .login-box .subtitle {
            text-align: center;
            color: #718096;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 30px;
        }

        /* FORM LABELS */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #334155;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        /* INPUT FIELDS */
        .form-group input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #d6deea;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
            background: #f8fafc;
        }

        .form-group input:focus {
            border-color: #274c77;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(39, 76, 119, 0.12);
        }

        /* LOGIN BUTTON */
        .login-btn {
            width: 100%;
            padding: 14px;
            margin-top: 5px;
            background: linear-gradient(
                135deg,
                #17365d,
                #274c77
            );
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: linear-gradient(
                135deg,
                #274c77,
                #35649a
            );
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(23, 54, 93, 0.25);
        }

        /* ERROR MESSAGE */
        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 7px;
            text-align: center;
            font-size: 13px;
            margin-bottom: 20px;
        }

        /* FOOTER */
        .login-footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 28px;
            border-top: 1px solid #edf0f5;
            padding-top: 18px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* MOBILE RESPONSIVE */
        @media (max-width: 480px) {
            .login-box {
                padding: 30px 23px;
            }

            .login-box h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <div class="login-box">

        <div class="login-icon">🔐</div>

        <h2>ADMIN LOGIN</h2>

        <p class="subtitle">
            Crime Incident Recording System<br>
            Please sign in to access your dashboard.
        </p>

        <?php if ($error): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <div class="form-group">
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="login-btn">
                LOGIN TO DASHBOARD
            </button>

        </form>

        <div class="login-footer">
            Crime Incident Recording System<br>
            Admin Access Only
        </div>

    </div>

</body>
</html>