@extends('layouts.master')

@section('konten')
<h1>Daftar Product Kami</h1>
<hr>
<div class="card">
      <div class="card header">
        Daftar Produk
      </div>  
    </div class="card-body">
      <table class="table table-striped table-bordered">
  <thead>
    <tr>
      <th scope="col">NO</th>
      <th scope="col">Nama Produk</th>
      <th scope="col">Stok</th>
      <th scope="col">Harga</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>Laptop ROG</td>
      <td>25</td>
      <td>Rp 25.000.000</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
    <tr>
      <th scope="row">1</th>
      <td>Laptop PREDATOR</td>
      <td>25</td>
      <td>Rp 35.000.000</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
    <tr>
      <th scope="row">1</th>
      <td>Laptop ASUS</td>
      <td>25</td>
      <td>Rp 10.000.000</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
    <tr>
      <th scope="row">1</th>
      <td>Laptop TUF</td>
      <td>25</td>
      <td>Rp 15.000.000</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
  </tbody>
</table>
  </div>
</div>
@endsection
