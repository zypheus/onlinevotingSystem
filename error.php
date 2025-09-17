<?php
// Set the content type to HTML
header('Content-Type: text/html; charset=utf-8');

// Get the error code from the URL or default to 404
$error_code = isset($_GET['code']) ? (int)$_GET['code'] : 404;

// Define error messages and titles
$error_messages = [
    400 => [
        'title' => '400 Bad Request',
        'message' => 'Your browser sent a request that this server could not understand.'
    ],
    401 => [
        'title' => '401 Unauthorized',
        'message' => 'You are not authorized to access this page. Please log in.'
    ],
    403 => [
        'title' => '403 Forbidden',
        'message' => 'You do not have permission to access this page.'
    ],
    404 => [
        'title' => '404 Page Not Found',
        'message' => 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.'
    ],
    500 => [
        'title' => '500 Internal Server Error',
        'message' => 'The server encountered an internal error and was unable to complete your request.'
    ]
];

// Default error message if code is not found
if (!isset($error_messages[$error_code])) {
    $error_code = 500;
}

$error = $error_messages[$error_code];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $error_code . ' - ' . $error['title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .error-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }
        .error-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 600px;
            width: 100%;
        }
        .error-code {
            font-size: 100px;
            font-weight: 700;
            color: #dc3545;
            margin-bottom: 20px;
            line-height: 1;
        }
        .error-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #343a40;
        }
        .error-message {
            font-size: 18px;
            color: #6c757d;
            margin-bottom: 30px;
        }
        .btn-home {
            background-color: #007bff;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-home:hover {
            background-color: #0056b3;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        }
        .error-icon {
            font-size: 80px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        @media (max-width: 576px) {
            .error-code {
                font-size: 70px;
            }
            .error-title {
                font-size: 24px;
            }
            .error-message {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-card">
            <div class="error-icon">
                <?php 
                switch($error_code) {
                    case 400:
                        echo '<i class="fas fa-exclamation-triangle"></i>';
                        break;
                    case 401:
                        echo '<i class="fas fa-user-lock"></i>';
                        break;
                    case 403:
                        echo '<i class="fas fa-ban"></i>';
                        break;
                    case 404:
                        echo '<i class="fas fa-exclamation-circle"></i>';
                        break;
                    default:
                        echo '<i class="fas fa-exclamation-triangle"></i>';
                }
                ?>
            </div>
            <div class="error-code"><?php echo $error_code; ?></div>
            <h1 class="error-title"><?php echo $error['title']; ?></h1>
            <p class="error-message"><?php echo $error['message']; ?></p>
            <a href="index.php" class="btn-home">
                <i class="fas fa-home me-2"></i>Return to Homepage
            </a>
            
            <?php if ($error_code === 403 || $error_code === 401): ?>
                <div class="mt-4">
                    <a href="auth/login.php" class="btn btn-outline-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </a>
                </div>
            <?php endif; ?>
            
            <div class="mt-4 text-muted small">
                <p>If you believe this is a server error, please contact the administrator.</p>
                <p class="mb-0">Error code: <?php echo $error_code; ?></p>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
