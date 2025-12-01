<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
    <title>Input Data Artikel</title>
</head>
<body>
    <form action="{{route('articles.store')}}" method="POST">
        @csrf
        <div>
            <label for="judul_artikel">Judul Artikel</label>
            <input type="text" name="judul_artikel" placeholder="Masukan judul artikel" required>
        </div>
        <div>
            <label for="isi_artikel">Isi Artikel</label>
            <textarea name="isi_artikel" placeholder="Masukan isi artikel" required></textarea>
        </div>
        <div>
            <label for="penulis_artikel">Penulis Artikel</label>
            <input type="text" name="penulis_artikel" placeholder="Masukan penulis artikel" required>
        </div>
        <div>
            <label for="status_artikel">Status Artikel</label>
            <select name="status_artikel" required>
                <option value="">Pilih status artikel</option>
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>
        </div>
        <button type="submit">submit</button>
    </form>
</body>
</html>
