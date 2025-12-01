<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>List artikel</title>
</head>
<body>
    <table border="1" cellpadding="10" cellspacing="0">

        <a href="{{ route('articles.create') }}">Buat data</a>

        <thead>
            <tr>
                <th>Judul artikel</th>
                <th>Isi artikel</th>
                <th>Penulis artikel</th>
                <th>Status artikel</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($article as $articles)
            <tr>
                <td>{{$articles -> judul_artikel}}</td>
                <td>{{$articles -> isi_artikel}}</td>
                <td>{{$articles -> penulis_artikel}}</td>
                <td>{{$articles -> status_artikel}}</td>
                <td>
                    <a href="{{ route('articles.show', $articles->id) }}">Detail</a>
                    {{-- olah function destroy --}}

                    <form action="{{route('articles.destroy', $articles->id)}}" method="post" onsubmit="return confirm('are you sure to delete?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-link">Delete</button>
                    </form>
                </td>
            </tr>

            @endforeach
        </tbody>
    </table>
</body>
</html>
