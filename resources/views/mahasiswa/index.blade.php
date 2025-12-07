<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hal Mahasiswa USM</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .page-title {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container mt-2">
        <!-- Navbar -->
        <nav class="navbar navbar-expand navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('home.index') }}">.: SIMA :.</a>
                <div class="collapse navbar-collapse">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home.index') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('progdi.index') }}">Data Progdi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('pribadi.index') }}">Data Pribadi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Page Header -->
        <div class="page-title mt-4">
            <h2>📚 Halaman Mahasiswa USM</h2>
        </div>

        <!-- Search Form -->
        <div class="table-container">
            <div class="row mb-3">
                <div class="col-md-12">
                    <form class="form" method="get" action="{{ route('search') }}">
                        <div class="form-row align-items-end">
                            <div class="col-md-8">
                                <label for="search">Pencarian Mahasiswa</label>
                                <input type="text" name="search" class="form-control" id="search" placeholder="Masukkan nama mahasiswa...">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary btn-block">🔍 Cari</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Success Message -->
            @if ($message = Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <strong>Berhasil!</strong> {{ $message }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>No.</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Fakultas / Progdi</th>
                            <th width="200px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswa as $index => $mhs)
                            <tr>
                                <td>{{ $mahasiswa->firstItem() + $index }}</td>
                                <td>{{ $mhs->nim ?? '-' }}</td>
                                <td>{{ $mhs->nama_mahasiswa }}</td>
                                <td>{{ $mhs->nm_fakultas ?? '-' }} / {{ $mhs->nm_progdi ?? '-' }}</td>
                                <td>
                                    @if(empty($mhs->nim))
                                        <a class="btn btn-sm btn-primary" href="{{ route('mahasiswa.daftar', $mhs->id_pribadi) }}">
                                            📝 Belum Daftar Ulang
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-sm btn-success" disabled>
                                            ✅ Sudah Daftar Ulang
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    <em>Tidak ada data mahasiswa</em>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $mahasiswa->links() }}
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>