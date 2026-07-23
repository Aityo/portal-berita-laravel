<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portal Berita</title>

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background:#f5f5f5;
            margin:0;
        }

        nav{
            background:#0d6efd;
            color:white;
            padding:20px;
        }

        .container{
            width:80%;
            margin:auto;
            margin-top:40px;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 3px 10px rgba(0,0,0,.1);
        }

        h1{
            margin-top:0;
        }
    </style>

</head>

<body>

<nav>

    <h2>Portal Berita Kabupaten Maju Digital</h2>

</nav>

<div class="container">

    <div class="card">

        <h1>Selamat Datang {{ "Aditya" }}</h1>

        <p>
            Ini adalah website pertama yang dibuat menggunakan Laravel.
        </p>

    </div>

</div>

</body>
</html>