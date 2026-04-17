<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Petugas</title>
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
            border: 1px solid rgba(255,255,255,0.2);
        }

        .title {
            display: inline-block;
            padding: 8px 25px;
            border-radius: 30px;
            background: rgba(0,0,0,0.3); 
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }

        .role {
            display: inline-block;
            padding: 8px 25px;
            border-radius: 30px;
            background: rgba(255,255,255,0.3); 
            color: white;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 20px;
            border: none;
            outline: none;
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

        .header {
            display: flex;
            flex-direction: column; /* ini bikin ke bawah */
            align-items: center;
        }

    </style>
</head>
<body>

<div class="left"></div>

<div class="right">
    <div class="card">
        <div class="header">
    <div class="title">Login</div>
    <div class="role">Petugas</div>
</div>

        <input type="email" placeholder="Email">
        <input type="password" placeholder="Password">

        <a href="/dashboard-petugas">
    <button class="btn-glass">Login</button>
</a>
    </div>
</div>

</body>
</html>