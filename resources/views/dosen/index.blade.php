<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow rounded-4">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0">Data Dosen</h3>
                    <a href="{{ url('dosen/create') }}" class="btn btn-primary">+ Tambah Data</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>No</th>
                                <th>Nama Dosen</th>
                                <th>NIP</th>
                                <th>Alamat</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dosen as $d)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $d->nama_dosen }}</td>
                                <td>{{ $d->nip }}</td>
                                <td>{{ $d->alamat }}</td>

                                <td class="text-center">
                                    <a href="{{ url('dosen/'.$d->id.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                                </td>

                                <td class="text-center">
                                    <form action="{{ url('dosen/'.$d->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus data?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach

                            @if(count($dosen) == 0)
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data dosen</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</body>
</html>