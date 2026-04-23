@extends('layout/master')

@section('content')
    <div class="card">
        <div class="card-body">
            <h2>Form Data Buku</h2>

            <form action="/resume" method="POST">
                @csrf

        <label>First name:</label><br>
        <input type="text" name="first_name"><br><br>

        <label>Last name:</label><br>
        <input type="text" name="last_name"><br><br>

         <label>Asal Provinsi:</label><br>
        <select name="nationality">
        <option value="sumsel">Sumatera Selatan</option>
        <option value="sumut">Sumatera Utara</option>
        <option value="sumbar">Sumatera Barat</option>
        </select><br><br>

        <label>Kode Buku</label><br>
        <input type="text" name="kode_buku"><br><br>

        <label>Judul Buku</label><br>
        <input type="text" name="judul_buku"><br><br>

        <label>Pengarang</label><br>
        <input type="text" name="pengarang"><br><br>

        <label>Ringkasan/Sinopsis</label><br>
        <textarea name="ringkasan" rows="5" cols="30"></textarea><br><br>

        <label>Harga</label><br>
        <input type="number" name="harga"><br><br>

        <label>Stok</label><br>
        <input type="number" name="stok"><br><br>

        <button type="submit">Simpan</button>
        </form>
        </div>
    </div>
@endsection


