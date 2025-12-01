<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <title>Detail Artikel</title>
</head>
<body>
    <h2>Judul Artikel: {{$article -> judul_artikel}}</h2>
    <h2>Isi Artikel: {{$article -> isi_artikel}}</h2>
    <h2>Penulis Artikel: {{$article -> penulis_artikel}}</h2>
    <h2>Status Artikel: {{$article -> status_artikel}}</h2>
</body>
</html>
