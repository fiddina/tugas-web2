<?php include "header.php"; ?>
<!-- Awal Page -->
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h2 style="text-muted"><span class="glyphicon glyphicon-list"></span> FORM PESANAN</h2>
                    <h4 style="text-muted"><span class="glyphicon glyphicon-user"></span> Data Diri</h4>
                    <form action="proses-input-pemesanan.php" method="post">
                        <div class="form-group"> 
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="form-control input-md" placeholder="Isikan nama anda dengan lengkap" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" class="form-control input-md" placeholder="Isikan alamat email yang masih aktif" required>
                        </div>
                        <div class="form-group">
                            <label for="no_hp">No. HP</label>
                            <input type="tel" id="no_hp" name="no_hp" class="form-control input-md" placeholder="Isikan No. HP yang masih aktif" required> 
                        </div>
                        <div class="form-group">
                            <label for="alamat_lengkap">Alamat Lengkap</label>
                            <textarea id="alamat_lengkap" name="alamat_lengkap" class="form-control input-md" placeholder="Isikan alamat lengkap Anda" required></textarea> 
                        </div>
                        <h4 style="text-muted"><span class="glyphicon glyphicon-list-alt"></span> Detail Pesanan</h4>
                        <div class="form-group"> 
                            <label for="nama_lightstick" class="form-label">Nama Lightstick</label>
                            <select id="nama_lightstick" name="nama_lightstick" class="form-control" required>
                                <option value="">--Pilih Lightstick--</option>
                                <option value="ARMY_Bomb">ARMY Bomb</option>
                                <option value="Bl-ping-bong">Bl-ping-bong</option>
                                <option value="Pharynx_atau_Eribong">Pharynx atau Eribong</option>
                                <option value="Kimmanbong">Kimmanbong</option>
                                <option value="CARATbong">CARATbong</option>
                                <option value="Panda_Bong">Panda Bong</option>
                                <option value="Suju_bong_atau_Super_Wand">Suju Bong atau Super Wand</option>
                                <option value="OFFICIAL_LIGHT_STICK_FROMIS_9">OFFICIAL LIGHT STICK FROMIS_9</option>
                                <option value="Enlight">Enlight</option>
                                <option value="YEBONG">YEBONG</option>
                                <option value="BND_Light_Stick">BND Light Stick</option>
                                <option value="FIMBONG">FIMBONG</option>
                                <option value="Teulight">Teulight</option>
                                <option value="LS_BABYMONSTER">LS BABYMONSTER</option>
                                <option value="Moabong">Moabong</option>
                                <option value="ILLIT_OFFICIAL_LIGHT_STICK">ILLIT OFFICIAL LIGHT STICK</option>
                                <option value="Official_Light_Stick_atau_LS_42_(SAI)">Official Light Stick atau LS 42 (SAI)</option>
                                <option value="MIXXTICK">MIXXTICK</option>
                                <option value="&TEAM_OFFICIAL_LIGHT_STICK">&TEAM OFFICIAL LIGHT STICK</option>
                                <option value="Binky_Bong">Binky Bong</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="jumlah">Jumlah Barang</label>
                            <input type="number" id="jumlah" name="jumlah_barang" class="form-control" placeholder="Masukkan jumlah barang" min="1" required>
                        </div>
                        <div class="form-group"> 
                            <label for="harga">Harga per Unit</label>
                            <input type="number" id="harga" name="harga" class="form-control input-md" placeholder="Harga per unit (otomatis atau isi manual)" step="0.001" required>
                        </div>
                        <div class="form-group"> 
                            <label for="total_harga">Total Harga</label>
                            <input type="number" id="total_harga" name="total_harga" class="form-control input-md" placeholder="Total harga (dihitung otomatis)" step="0.001" readonly>
                        </div>
                        <div class="form-group"> 
                            <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                            <select id="metode_pembayaran" name="metode_pembayaran" class="form-control" required>
                                <option value="">--Pilih Metode Pembayaran--</option>
                                <option value="Dana">Dana</option>
                                <option value="BRI">BRI</option>
                                <option value="BSI">BSI</option>
                                <option value="Mandiri">Mandiri</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <input type="submit" value="Kirim" class="btn btn-lg btn-info"> 
                            <input type="reset" value="Batal" class="btn btn-lg btn-warning">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// menghitung total harga otomatis
document.getElementById('jumlah').addEventListener('input', calculateTotal);
document.getElementById('harga').addEventListener('input', calculateTotal);

function calculateTotal() {
    const jumlah = parseFloat(document.getElementById('jumlah').value) || 0;
    const harga = parseFloat(document.getElementById('harga').value) || 0;
    const total = jumlah * harga;
    document.getElementById('total_harga').value = total.toFixed(3);
}
</script>

<?php include "footer.php"; ?>
