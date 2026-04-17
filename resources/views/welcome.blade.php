<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Smart Forest</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
    margin: 0;
    height: 100vh;
    background: url('/forest.jpg') no-repeat center center/cover;
    font-family: 'Poppins', sans-serif;
}

.overlay {
    position: absolute;
    top: 20%;
    left: 50%;
    transform: translateX(-50%);
    width: 65%;
    padding: 50px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border-radius: 25px;
    text-align: center;
}

h1 {
    color: white;
    font-size: 42px;
    font-weight: 600;
}

.bottom {
    position: absolute;
    bottom: 12%;
    width: 100%;
    text-align: center;
    color: white;
}

button, .btn {
    display: inline-block;
    margin: 10px;
    padding: 12px 35px;
    border: none;
    border-radius: 25px;
    background: rgba(255,255,255,0.25);
    color: white;
    cursor: pointer;
    transition: 0.3s;
    text-decoration: none;
}

button:hover, .btn:hover {
    background: rgba(255,255,255,0.5);
    transform: scale(1.05);
}

a.btn {
    text-decoration: none;
    color: white;
}
    </style>
</head>
<body>

<div class="overlay">
    <h1>Alat pendeteksi kebakaran dan penyiraman otomatis hutan</h1>
</div>

<div class="bottom">
    <p>Ingin Login sebagai?</p>
    <a href="/register-user" class="btn">User</a>
    <a href="/login-petugas">
    <button class="btn">Petugas</button>
</a>
</div>

</body>
</html>