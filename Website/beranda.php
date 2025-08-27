<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(to right, #0A0A0A, #1B2735);
            color: #D0D3D4;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }

        .container {
            background: rgba(255, 255, 255, 0.1);
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            transition: all 0.4s ease-in-out;
            max-width: 600px;
        }

        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(255, 255, 255, 0.2);
        }

        h1 {
            color: #E0E5EC;
            font-size: 48px;
            text-shadow: 2px 2px 15px rgba(255, 255, 255, 0.5);
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        p {
            font-size: 22px;
            opacity: 0.9;
            margin-bottom: 15px;
            font-weight: 300;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Selamat Datang!</h1>
        <p>Jelajahi pengalaman terbaik di web Asha.</p>
    </div>
</body>
</html>