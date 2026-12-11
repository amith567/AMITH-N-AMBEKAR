
<!DOCTYPE html>
<html>
<head>
    <title>NewsTech - News Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        header {
            background: #14213d;
            color: white;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 { margin: 0; }
        nav a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
        }
        .breaking {
            background: #e63946;
            color: white;
            padding: 12px 7%;
        }
        .container { padding: 30px 7%; }
        .heading { color: #14213d; }
        .news {
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(230px,1fr));
            gap: 20px;
        }
        .card {
            background: white;
            padding: 22px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #ddd;
        }
        .card h3 { color: #14213d; }
        .tag { color: #e63946; font-weight: bold; }
        footer {
            background: #14213d;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<header>
    <h1>NewsTech</h1>
    <nav>
        <a href="#">Home</a>
        <a href="#">Latest News</a>
        <a href="#">Technology</a>
        <a href="#">About</a>
    </nav>
</header>

<div class="breaking">
    BREAKING NEWS | Welcome to NewsTech!
</div>

<div class="container">
    <h2 class="heading">Latest News</h2>

    <div class="news">
        <div class="card">
            <p class="tag">TECHNOLOGY</p>
            <h3>Latest Technology Updates</h3>
            <p>Discover the latest developments in technology and innovation.</p>
        </div>

        <div class="card">
            <p class="tag">EDUCATION</p>
            <h3>Education News</h3>
            <p>Stay updated with educational news and student opportunities.</p>
        </div>

        <div class="card">
            <p class="tag">INDIA</p>
            <h3>India News</h3>
            <p>Read the latest updates and important events from India.</p>
        </div>
    </div>
</div>

<footer>
    <p>© 2026 NewsTech | All Rights Reserved</p>
</footer>

</body>
</html>
