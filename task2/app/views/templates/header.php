<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title'] ?? 'MVC Framework'; ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; line-height: 1.6; padding: 20px; }
        header { background: #333; color: #fff; padding: 1rem; margin-bottom: 1rem; }
        nav ul { list-style: none; display: flex; gap: 1rem; }
        nav a { color: #fff; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 15px; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/about">About</a></li>
                    <li><a href="/profile/1">My Profile</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <div class="container">
