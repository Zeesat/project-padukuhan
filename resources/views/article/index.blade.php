<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tanggal Terbit</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($data_article as $index => $article)
            <tr>
                <td>{{ $index + 1}}</td>
                <td>{{ $article->title }}</td>
                <td>{{ $article->author }}</td>
                <td>{{ $article->data_published }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
