<div class="mt-4 pt-4 border-top" style="border-color: var(--rose-border) !important;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="fw-bold mb-1" style="font-size: 14px;">Varian Warna, Ukuran &amp; Foto per Warna</h6>
            <div class="text-muted" style="font-size: 12px;">Tambahkan pilihan warna (dengan pallet warna &amp; foto khusus) serta ukuran (S, M, XL). Total stok produk akan otomatis mengikuti jumlah stok varian.</div>
        </div>
        <button type="button" class="btn-soft" onclick="tambahVarianRow()">+ Tambah Varian</button>
    </div>

    <div id="varianContainer" class="d-flex flex-column gap-2">
        @php
            $existingVarians = isset($produk) ? $produk->varians : collect();
        @endphp
        @foreach($existingVarians as $idx => $v)
            <div class="row g-2 align-items-center p-2 rounded-3 varian-row" style="background: var(--cream); border: 1px solid var(--rose-border);">
                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size: 11px;">Nama Warna</label>
                    <input type="text" name="varians[{{ $idx }}][warna]" value="{{ $v->warna }}" class="form-control form-control-sm" placeholder="mis. Dusty Rose" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label mb-1" style="font-size: 11px;">Pallet Warna</label>
                    <input type="color" name="varians[{{ $idx }}][kode_warna]" value="{{ $v->kode_warna }}" class="form-control form-control-color form-control-sm w-100" title="Pilih warna">
                </div>
                <div class="col-md-2">
                    <label class="form-label mb-1" style="font-size: 11px;">Ukuran</label>
                    <select name="varians[{{ $idx }}][ukuran]" class="form-select form-select-sm">
                        @foreach(($ukurans ?? collect())->pluck('nama') as $uk)
                            <option value="{{ $uk }}" {{ $v->ukuran === $uk ? 'selected' : '' }}>{{ $uk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label mb-1" style="font-size: 11px;">Stok</label>
                    <input type="number" name="varians[{{ $idx }}][stok]" value="{{ $v->stok }}" min="0" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size: 11px;">Foto Warna</label>
                    <input type="hidden" name="varians[{{ $idx }}][existing_gambar]" value="{{ $v->gambar }}">
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $v->gambar ? asset($v->gambar) : '' }}"
                             class="varian-preview rounded border"
                             style="width: 44px; height: 44px; object-fit: cover; cursor: zoom-in; {{ $v->gambar ? '' : 'display: none;' }}"
                             onclick="bukaModalFotoVarian(this.src)"
                             title="Klik untuk melihat detail foto"
                             alt="Preview">
                        <input type="file" name="varians[{{ $idx }}][gambar]" accept="image/*" class="form-control form-control-sm" onchange="previewVarianFoto(this)">
                    </div>
                </div>
                <div class="col-md-1 text-end pt-3">
                    <button type="button" class="btn btn-sm text-danger border-0 bg-transparent" onclick="this.closest('.varian-row').remove()">Hapus</button>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    let varianIdx = {{ $existingVarians->count() }};
    function tambahVarianRow() {
        const container = document.getElementById('varianContainer');
        const idx = varianIdx++;
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center p-2 rounded-3 varian-row';
        row.style.cssText = 'background: var(--cream); border: 1px solid var(--rose-border);';
        row.innerHTML = `
            <div class="col-md-3">
                <label class="form-label mb-1" style="font-size: 11px;">Nama Warna</label>
                <input type="text" name="varians[${idx}][warna]" class="form-control form-control-sm" placeholder="mis. Cream" required>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1" style="font-size: 11px;">Pallet Warna</label>
                <input type="color" name="varians[${idx}][kode_warna]" value="#1C1917" class="form-control form-control-color form-control-sm w-100">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1" style="font-size: 11px;">Ukuran</label>
                <select name="varians[${idx}][ukuran]" class="form-select form-select-sm">
                    @foreach(($ukurans ?? collect())->pluck('nama') as $uk)
                        <option value="{{ $uk }}">{{ $uk }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label mb-1" style="font-size: 11px;">Stok</label>
                <input type="number" name="varians[${idx}][stok]" value="10" min="0" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1" style="font-size: 11px;">Foto Warna</label>
                <div class="d-flex align-items-center gap-2">
                    <img src="" class="varian-preview rounded border" style="width: 44px; height: 44px; object-fit: cover; cursor: zoom-in; display: none;" onclick="bukaModalFotoVarian(this.src)" title="Klik untuk melihat detail foto" alt="Preview">
                    <input type="file" name="varians[${idx}][gambar]" accept="image/*" class="form-control form-control-sm" onchange="previewVarianFoto(this)">
                </div>
            </div>
            <div class="col-md-1 text-end pt-3">
                <button type="button" class="btn btn-sm text-danger border-0 bg-transparent" onclick="this.closest('.varian-row').remove()">Hapus</button>
            </div>
        `;
        container.appendChild(row);
    }

    function previewVarianFoto(input) {
        const file = input.files[0];
        if (!file) return;
        const row = input.closest('.varian-row');
        const img = input.closest('.d-flex').querySelector('.varian-preview');
        const colorInput = row ? row.querySelector('input[type="color"]') : null;
        const objectUrl = URL.createObjectURL(file);

        if (img) {
            img.src = objectUrl;
            img.style.display = 'block';
        }

        // Ambil warna dominan dari tengah foto kerudung agar pallet warna persis sama
        if (colorInput) {
            const tempImg = new Image();
            tempImg.onload = function () {
                try {
                    const canvas = document.createElement('canvas');
                    canvas.width = 40;
                    canvas.height = 40;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(tempImg, 0, 0, 40, 40);
                    const data = ctx.getImageData(12, 12, 16, 16).data;
                    let r = 0, g = 0, b = 0, count = 0;
                    for (let i = 0; i < data.length; i += 4) {
                        r += data[i];
                        g += data[i + 1];
                        b += data[i + 2];
                        count++;
                    }
                    if (count > 0) {
                        const toHex = (n) => Math.round(n / count).toString(16).padStart(2, '0');
                        colorInput.value = '#' + toHex(r) + toHex(g) + toHex(b);
                    }
                } catch (e) {}
            };
            tempImg.src = objectUrl;
        }
    }

    function bukaModalFotoVarian(src) {
        if (!src) return;
        const modal = document.getElementById('modalFotoVarian');
        document.getElementById('modalFotoVarianImg').src = src;
        modal.style.display = 'flex';
    }
</script>

<div id="modalFotoVarian" onclick="this.style.display='none'" style="display: none; position: fixed; inset: 0; background: rgba(28, 25, 23, 0.78); z-index: 2000; align-items: center; justify-content: center; padding: 24px; cursor: zoom-out;">
    <img id="modalFotoVarianImg" src="" alt="Detail Foto Varian" style="max-width: 90vw; max-height: 88vh; border-radius: 10px; box-shadow: 0 20px 50px rgba(0,0,0,0.4); object-fit: contain; background: #fff;">
</div>