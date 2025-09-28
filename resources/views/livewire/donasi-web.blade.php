<div class="mb-5 container" style="margin-top: 100px">
   
    <div class="row justify-content-center">
        <div class="col-md-8">
             <h2 class="text-center fw-bold" style="font-size: 2.5rem;">
                <span class="text-dark">Formulir Konfirmasi</span> <span class="text-success">Donasi</span>
            </h2>
            <hr class="mx-auto" style="width: 60px; border: 2px solid #28a745; opacity:1;">
                 @if (session()->has('success'))
                        <div class="alert alert-success col-md-6 " role="alert">
                            {{ session('success') }}
                        </div>
                        <script>
                            alert('Anda Akan di Alihkan Ke Halaman Utama')
                            window.location.href = '/'
                        </script>
                @endif

            <form action="" wire:submit="save">
                <div class="mb-3">
                    <label for="nama_donatur">Nama Donatur</label>
                    <input type="text" id="nama_donatur" wire:model="nama_donatur" class="form-control">
                    <div class="text-danger fw-bold" style="font-size: 10px">
                        @error('nama_donatur') <span class="error">{{ $message }}</span> @enderror 
                    </div>
                </div>
                <div class="mb-3">
                    <label for="hp">No HP/WA</label>
                    <input type="text" id="hp" wire:model="hp" class="form-control">
                    <div class="text-danger fw-bold" style="font-size: 10px">
                        @error('hp') <span class="error">{{ $message }}</span> @enderror 
                    </div>
                </div>
                <div class="mb-3">
                    <label for="pekerjaan">Pekerjaan</label>
                    <input type="text" id="pekerjaan" wire:model="pekerjaan" class="form-control">
                    <div class="text-danger fw-bold" style="font-size: 10px">
                        @error('pekerjaan') <span class="error">{{ $message }}</span> @enderror 
                    </div>
                </div>
                <div class="mb-3">
                    <Aabel for="alamat">Alamat</Aabel>
                    <textarea class="form-control" id="alamat" wire:model='alamat' cols="10" rows="3"></textarea>
                    <div class="text-danger fw-bold" style="font-size: 10px">
                        @error('alamat')A<span class="error">{{ $message }}</span> @enderror 
                    </div>
                </div>
                <div class="mb-3">
                    <label for="jenis_donasi">Jenis Donasi</label>
                    <select id="jenis_donasi" wire:model.lazy='jenis_donasi' class="form-control">
                        <option value="zakat">--Pilih Jenis Donasi--</option>
                        <option value="orang tua asuh">Orang Tua Asuh</option>
                        <option value="zakat">Zakat</option>
                        <option value="infaq">Infaq</option>
                        <option value="wakaf">Wakaf</option>
                    </select>
                    <div class="text-danger fw-bold" style="font-size: 10px">
                        @error('jenis_donasi') <span class="error">{{ $message }}</span> @enderror 
                    </div>
                </div>
                <div class="mb-3">
                    <label for="bukti_tf">Bukti Transfer</label>
                    <input type="file" id="bukti_tf" wire:model="bukti_tf" class="form-control">
                    <div class="text-danger fw-bold" style="font-size: 10px">
                        @error('bukti_tf') <span class="error">{{ $message }}</span> @enderror 
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Kirim</button>
            </form>
        </div>
    </div>
</div>
