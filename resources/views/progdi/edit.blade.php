<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Program Studi</title>
<link rel="stylesheet"
href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-2">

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


<div class="row">
<div class="col-lg-12 margin-tb">
<div class="pull-left">
<h2>Edit Program Studi</h2>
</div>
<div class="pull-right">
<a class="btn btn-primary" href="{{ route('progdi.index') }}"

enctype="multipart/form-data">
Back</a>
</div>
</div>
</div>
@if(session('status'))
<div class="alert alert-success mb-1 mt-1">
{{ session('status') }}
</div>
@endif

<form action="{{ route('progdi.update',$progdi->id_progdi) }}" method="POST" enctype="multipart/form-
data">

@csrf
@method('PUT')
<div class="row">
<div class="col-xs-12 col-sm-12 col-md-12">
<div class="form-group">
<strong>Nama Fakultas:</strong>
<input type="text" name="nm_fakultas" value="{{ $progdi->nm_fakultas }}"

class="form-control"

placeholder="Nama Kelas">
@error('nm_fakultas')
<div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
@enderror
</div>
</div>
<div class="col-xs-12 col-sm-12 col-md-12">
<div class="form-group">
<strong>Nama Program Studi:</strong>
<input type="text" name="nm_progdi" value="{{ $progdi->nm_progdi }}"

class="form-control"

placeholder="Nama Program Studi">
@error('nm_progdi')
<div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
@enderror
</div>
</div>
<button type="submit" class="btn btn-primary ml-3">Update</button>
</div>
</form>
</div>
</body>
</html>