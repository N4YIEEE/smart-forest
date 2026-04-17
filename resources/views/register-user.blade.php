<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            font-family: 'Poppins', sans-serif;
            background: #2f3e2f;
        }

        .left {
            width: 50%;
            background: url('/forest.jpg') no-repeat center center/cover;
        }

        .right {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 70%;
            padding: 40px;
            border-radius: 25px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(15px);
            text-align: center;
            color: white;
        }

        .card h2 {
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 20px;
            border: none;
            outline: none;
        }

        button {
            margin-top: 15px;
            padding: 10px 30px;
            border-radius: 20px;
            border: none;
            background: #3f4f3f;
            color: white;
            cursor: pointer;
        }

        .link {
            margin-top: 15px;
            font-size: 14px;
        }
        
        .title {
             display: inline-block;
             padding: 8px 25px;
             border-radius: 30px;
             background: rgba(255,255,255,0.1);
             backdrop-filter: blur(15px);
             border: 1px solid rgba(255,255,255,0.2);
             color: white;
             font-weight: 500;
             margin-bottom: 20px;
        }

        .btn-glass {
             margin-top: 15px;
             padding: 10px 30px;
             border-radius: 30px;
             border: none;
             background: rgba(255,255,255,0.1);
             backdrop-filter: blur(15px);
             color: white;
             cursor: pointer;
             transition: 0.3s;
             border: 1px solid rgba(255,255,255,0.2);
        }

        .btn-glass:hover {
             background: rgba(255,255,255,0.25);
             transform: scale(1.05);
        }
        
        .link a {
             color: white;
             text-decoration: none;
        }

        .link a:hover {
             text-decoration: underline;
        }
        
    </style>
</head>
<body>

<div class="left"></div>

<div class="right">
    <div class="card">
        <div class="title">Register</div>

        <input type="text" placeholder="Nama">
        <input type="email" placeholder="Email">
        <input type="password" placeholder="Password">

        <button class="btn-glass">Register</button>

        <div class="link">
            <div class="link">
    <a href="/login-user">Sudah memiliki akun? Klik tulisan ini</a>
</div>
        </div>
    </div>
</div>

</body>
</html>