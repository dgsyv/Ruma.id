<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ruma.id - Temukan Rumah Impianmu</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <main>
  <header class="navbar">
    <div class="logo">🏡 Ruma.id</div>
    <nav>
      <a href="index.php">Beranda</a>
      <a href="login.php" class="btn-nav">Login</a>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-content">
      <h1 id="hero-title">Temukan Rumah Impianmu</h1>
      <p id="hero-desc">Jelajahi ribuan properti dari seluruh Indonesia hanya di Ruma.id</p>
      <a href="#kategori" id="explore-btn" class="btn">Jelajahi Properti</a>
    </div>
  </section>

<div class="cards-categories" id="kategori">
				<h2>Rekomendasi untukmu</h2>
				<div class="card-categories">
					@if (count($categories) == 0)
						<h3 style='text-align: center; color: red;'>Data Kosong</h3>
					@endif
						@foreach ($categories as $data)
						<div class='card'>
							<div class='card-image'>
								<img src='{{ asset('aset/' . $data->foto) }}' alt='tidak ada gambar' />
							</div>
							<div class='card-content'>
								<h5>{{ $data->nama }}</h5>
								<p class='description'>{{ $data->deskripsi }}</p>
								<p class='price'> {{ $data->harga }} </p>
								<button class='btn_belanja' type='submit' onclick='bukaModalbukaModal({{ $data->id_categories }})'>Beli</button>
							</div>
					</div>
				</div>
			</div>
      <!-- Modal 1 -->
                        <div id="myModal{{ $data->id_categories }}" class="modal-container"
                            onclick="tutupModal({{ $data->id_categories }})">
                            <div class="modal-dialog" onclick="event.stopPropagation()">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title " style="color:  #ffb72b;">Formulir Pembayaran</h1>
                                        <button type="button" class="btn-close" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form>
                                            <input type="hidden" name="category_id" id="category_id"
                                                value="{{ $data->id_categories }}">
                                            <div class="form-group">
                                                <label class="labelmodal" for="recipient-name">Nama :</label>
                                                <input class="inputdata" type="text" class="form-control"
                                                    id="recipient-name">
                                            </div>
                                            <div class="form-group">
                                                <label class="labelmodal" for="handphone">No. Hp :</label>
                                                <input class="inputdata" type="text" class="form-control"
                                                    id="handphone">
                                            </div>
                                            <div class="form-group">
                                                <label class="labelmodal" for="alamat-text">Alamat:</label>
                                                <textarea class="inputalamat" class="form-control" id="alamat-text"></textarea>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            onclick="tutupModal({{ $data->id_categories }})">Keluar</button>
                                        <button type="button" class="btn btn-yellow"
                                            onclick="bukaModal2({{ $data->id_categories }})">Lanjutkan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Modal 2 -->
                        <div id="myModal2{{ $data->id_categories }}" class="modal-container"
                            onclick="tutupModal2({{ $data->id_categories }})">
                            <div class="modal-dialog" onclick="event.stopPropagation()">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title" style="color:  #ffb72b;">Data Transaksi</h1>
                                        <button type="button" class="btn-close" aria-label="Close"
                                            onclick="tutupModal2()"></button>
                                    </div>
                                    <form action="{{ route('transaction') }}" method="post">
                                        @csrf
                                        <div class="modal-body">
                                            <h4> Kategori</h4>
                                            <div class="form-group">
                                                <input type="hidden" name="id_categories"
                                                    value="{{ $data->id_categories }}">
                                                <label class="labelmodal" for="detail-kategori">Kategori :</label>
                                                <input class="inputdata" type="text" name="detail-kategori"
                                                    class="form-control" id="detail-kategori"
                                                    value="{{ $data->nama }}">
                                            </div>
                                            <div class="form-group">
                                                <label class="labelmodal" for="detail-harga">Harga :</label>
                                                <input class="inputdata" type="text" name="detail-harga"
                                                    class="form-control" id="detail-harga"
                                                    value="{{ $data->harga }}" readonly>
                                            </div>
                                            <h4>Pembeli</h4>
                                            <div class="form-group">
                                                <label class="labelmodal" for="detail-nama">Nama :</label>
                                                <input class="inputdata" name="detail-nama" type="text"
                                                    class="form-control" id="detail-nama" readonly>
                                                @error('detail-nama')
                                                    <p style="font-size: 10px; color: red">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="labelmodal" for="detail-nomorhp">No. Hp :</label>
                                                <input class="inputdata" name="detail-nomor" type="text"
                                                    class="form-control" id="detail-nomorhp" readonly>
                                                @error('detail-nomor')
                                                    <p style="font-size: 10px; color: red">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="labelmodal" for="detail-alamat">Alamat:</label>
                                                <textarea class="inputalamat" name="detail-alamat" class="form-control" id="detail-alamat" readonly></textarea>
                                                @error('detail-alamat')
                                                    <p style="font-size: 10px; color: red">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <input type="hidden" name="status" value="succes">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                onclick="kembaliKeModalPertama({{ $data->id_categories }})">Kembali</button>
                                            <button name="simpan" type="submit" class="btn btn-yellow"
                                                onclick="lakukanPembayaran()">Lakukan Pembayaran</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
				</div>
			</div>
      </main>
  <footer>
    <p>© 2025 Ruma.id | Platform Properti Terpercaya</p>
  </footer>

  <!-- Toast -->
  <div id="toast"></div>

<script>
    // DOM #1: Ubah teks otomatis di Hero Section
    const heroTitle = document.getElementById("hero-title");
    const heroDesc = document.getElementById("hero-desc");

    setTimeout(() => {
      heroTitle.innerText = "Temukan Hunian Nyaman Bersamamu 💙";
      heroDesc.innerText = "Ruma.id membantu kamu mencari rumah terbaik untuk keluarga.";
    }, 8000);

    // DOM #2: Hitung jumlah properti
    const propertyCards = document.querySelectorAll(".property-card");
    const propertyCount = document.getElementById("property-count");
    propertyCount.innerHTML = `Jumlah properti yang tersedia: <b>${propertyCards.length}</b> properti`;

    // DOM #3: Ubah warna card saat hover
    // propertyCards.forEach(card => {
    //   card.addEventListener("mouseover", () => {
    //     card.style.backgroundColor = "#03fc03";
    //     card.style.transition = "0.3s";
    //   });
    //   card.addEventListener("mouseout", () => {
    //     card.style.backgroundColor = "white";
    //   });
    // });

    // Toast/Snackbar Function
    const toast = document.getElementById("toast");
    const exploreBtn = document.getElementById("explore-btn");

    exploreBtn.addEventListener("click", (e) => {
      e.preventDefault();
      showToast("🔍 Menampilkan properti pilihan untukmu!");
    });

    function showToast(message) {
      toast.textContent = message;
      toast.className = "show";
      setTimeout(() => {
        toast.className = toast.className.replace("show", "");
      }, 3000);
    }




    var selectedCategoryId;
		// Fungsi Modal
		function bukaModal(categoryId) {
			console.log('categoryId:', categoryId);
			selectedCategoryId = categoryId;
			var xhr = new XMLHttpRequest();
			xhr.onreadystatechange = function() {
				if (xhr.readyState == 4 && xhr.status == 200) {
					var categoryData = JSON.parse(xhr.responseText);

					// Perbarui input tersembunyi
					document.getElementById('category_id').value = categoryId;
					document.getElementById('category_name').value = categoryData.categories;
					document.getElementById('price').value = categoryData.price;
					document.getElementById("myModal").style.display = "flex";
				}
			};
			xhr.open("GET", "get_kategori.php?" + categoryId, true);
			xhr.send();
		}

		function tutupModal() {
			document.getElementById("myModal").style.display = "none";
		}

		function tutupModal2() {
			document.getElementById("myModal2").style.display = "none";
		}

		function bukaModal2() {
			tutupModal(); // Tutup modal pertama
			document.getElementById("myModal2").style.display = "flex";

			var nama = document.getElementById("recipient-name").value;
			var nomorhp = document.getElementById("handphone").value;
			var alamat = document.getElementById("alamat-text").value;
			// kategori
			var kategori = document.getElementById("category_name").value;
			var harga = document.getElementById("price").value;

			document.getElementById("detail-nama").value = nama;
			document.getElementById("detail-nomorhp").value = nomorhp;
			document.getElementById("detail-alamat").value = alamat;
			document.getElementById("detail-kategori").value = kategori;
			document.getElementById("detail-harga").value = harga;

		}

		function kembaliKeModalPertama() {
			tutupModal2();
			bukaModal();
		}

		function lakukanPembayaran() {
			alert("Pembayaran berhasil!");
			tutupModal2();
			document.getElementById("recipient-name").value = "";
			document.getElementById("handphone").value = "";
			document.getElementById("alamat-text").value = "";
		}
  </script>
</body>

</html>