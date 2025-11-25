@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3>Daftar Pendaftar</h3>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Jurusan</th>
        <th>Gelombang</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach($pendaftarans as $p)
        <tr>
          <td>{{ $p->no_pendaftaran }}</td>
          <td>{{ $p->user->name }}</td>
          <td>{{ $p->user->email }}</td>
          <td>{{ $p->jurusan->nama ?? '-' }}</td>
          <td>{{ $p->gelombang->nama ?? '-' }}</td>
          <td><span class="badge bg-info">{{ $p->status }}</span></td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
