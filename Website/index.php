<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layout Web Responsive-19715</title>
    <link rel="stylesheet" href="style.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f0f0;
            color: #333;
        }
        
        #wrap {
            max-width: 1200px;
            margin: 40px auto;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            overflow: hidden;
            display: flex;
        }
        
        #header {
            background: #333;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            width: 100%;
        }
        
        .sidebar {
            width: 250px;
            background: #444;
            color: white;
            padding: 20px;
            transition: width 0.3s;
        }
        
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        
        .sidebar ul li {
            padding: 12px;
            border-bottom: 1px solid #666;
            transition: 0.3s;
        }
        
        .sidebar ul li:hover {
            background: #666;
        }
        
        .sidebar ul li a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            display: block;
        }
        
        .content {
            flex: 1;
            padding: 20px;
            background: #f9f9f9;
        }
        
        iframe {
            width: 100%;
            height: 500px;
            border: none;
            background: #fff;
        }
        
        #footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 14px;
            width: 100%;
        }
        
        @media (max-width: 768px) {
            #wrap {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div id="header">Website Ghafira</div>
    <div id="wrap">
        <div class="sidebar">
            <h3>MENU</h3>
            <ul>
                <li><a href="beranda.php" target="contentFrame">Beranda</a></li>
                <li><a href="profile.php" target="contentFrame">Profil</a></li>
                <li><a href="tabel.php" target="contentFrame">Tabel</a></li>
                <li><a href="form.php" target="contentFrame">Form</a></li>
            </ul>
        </div>
        <div class="content">
            <iframe name="contentFrame" src="beranda.php"></iframe>
        </div>
    </div>
    <div id="footer">Asha | 2025</div>
</body>
</html>