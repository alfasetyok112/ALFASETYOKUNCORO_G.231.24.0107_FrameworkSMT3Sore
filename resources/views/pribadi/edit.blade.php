<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Pribadi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">

<nav class="navbar navbar-expand navbar-dark bg-dark" aria-label="Second navbar example">
<div class="container-fluid">
<a class="navbar-brand" href="#">.: SIMA :.</a>
<div class="collapse navbar-collapse" id="navbarsExample02">
<ul class="navbar-nav me-auto">
<li class="nav-item">
<a class="nav-link" href="/">Home</a>
</li>
<li class="nav-item">
<a class="nav-link" href="{{ route('progdi.index') }}">Data Progdi</a>
</li>
<li class="nav-item">
<a class="nav-link active" aria-current="page" href="{{ route('pribadi.index') }}">Data Pribadi</a>
</li>
<li class="nav-item">
<a class="nav-link" href="/">Data Mahasiswa</a>
</li>
</ul>
</div>
</div>
</nav>


    <h2>Edit Data Pribadi</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('pribadi.update', $pribadi) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>NIK</label>
                    <input type="text" name="nik" class="form-control" 
                           value="{{ $pribadi->nik }}" required>
                </div>

                <div class="mb-3">
                    <label>Nama Mahasiswa</label>
                    <input type="text" name="nama_mahasiswa" class="form-control" 
                           value="{{ $pribadi->nama_mahasiswa }}" required>
                </div>

                <div class="mb-3">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" 
                           value="{{ $pribadi->tempat_lahir }}" required>
                </div>

                <div class="mb-3">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" 
                           value="{{ $pribadi->tanggal_lahir }}" required>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('pribadi.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>

</div>

</body>
</html>
