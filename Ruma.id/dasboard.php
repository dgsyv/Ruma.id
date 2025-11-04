<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Ruma.id</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="navbar">
        <div class="logo">🏡 Ruma.id</div>
        <nav>
            <a href="index.html">Beranda</a>
            <a href="kategori.html">Kategori</a>
            <a href="login.html" class="btn-nav">Logout</a>
        </nav>
    </header>

    <section class="dashboard">
        <h2>Dashboard Properti Anda</h2>
        <p>Kelola data properti dengan fitur tambah, edit, dan hapus.</p>

        <!-- Form Tambah Data -->
        <div class="form-container">
            <h3>Tambah Properti Baru</h3>
            <form id="formTambah">
                <label>Nama Properti</label>
                <input type="text" id="nama" required>

                <label>Harga (Rp)</label>
                <input type="number" id="harga" required>

                <label>Status</label>
                <select id="status">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Terjual">Terjual</option>
                </select>

                <button type="submit" class="btn-primary">Tambah Data</button>
            </form>
        </div>

        <!-- Tabel Data -->
        <div class="data-container">
            <h3>Daftar Properti</h3>
            <table id="tabelProperti">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Properti</th>
                        <th>Harga (Rp)</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Rumah Asri di Bandung</td>
                        <td>750000000</td>
                        <td>Tersedia</td>
                        <td>
                            <button class="edit">Edit</button>
                            <button class="delete">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Tanah Strategis di Depok</td>
                        <td>650000000</td>
                        <td>Terjual</td>
                        <td>
                            <button class="edit">Edit</button>
                            <button class="delete">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <script>
        const form = document.getElementById('formTambah');
        const tabel = document.getElementById('tabelProperti').getElementsByTagName('tbody')[0];

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const nama = document.getElementById('nama').value;
            const harga = document.getElementById('harga').value;
            const status = document.getElementById('status').value;

            const newRow = tabel.insertRow();
            const no = tabel.rows.length;

            newRow.innerHTML = `
        <td>${no}</td>
        <td>${nama}</td>
        <td>${harga}</td>
        <td>${status}</td>
        <td>
          <button class="edit">Edit</button>
          <button class="delete">Hapus</button>
        </td>
      `;

            form.reset();
        });

        // Fitur Delete
        tabel.addEventListener('click', function (e) {
            if (e.target.classList.contains('delete')) {
                e.target.parentElement.parentElement.remove();
            }
        });

        // Fitur Edit (sederhana)
        tabel.addEventListener('click', function (e) {
            if (e.target.classList.contains('edit')) {
                const row = e.target.parentElement.parentElement;
                document.getElementById('nama').value = row.cells[1].textContent;
                document.getElementById('harga').value = row.cells[2].textContent;
                document.getElementById('status').value = row.cells[3].textContent;
                row.remove();
            }
        });
    </script>
</body>

</html>