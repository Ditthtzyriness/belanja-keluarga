<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belanja Keluarga — Laravel Household Budget Tracker</title>
    <style>
        :root { --bg: #0b1020; --card: #121a30; --border: #233154; --text: #e6edf7; --muted: #93a4c3; --accent: #38bdf8; --ok: #22c55e; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, sans-serif; background: var(--bg); color: var(--text); padding: 24px; }
        .container { max-width: 1040px; margin: 0 auto; }
        .grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; margin: 18px 0; }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 16px; }
        .label { color: var(--muted); font-size: 12px; text-transform: uppercase; }
        .value { font-size: 20px; font-weight: 700; margin-top: 6px; }
        input, select, button { width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid var(--border); background: #0b1020; color: var(--text); margin-top: 6px; margin-bottom: 12px; }
        button { background: var(--accent); color: #06101d; font-weight: 700; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid var(--border); text-align: left; font-size: 14px; }
        .done { text-decoration: line-through; color: var(--muted); }
        .badge { padding: 3px 8px; border-radius: 999px; font-size: 12px; }
        .badge-ok { background: rgba(34, 197, 94, 0.16); color: var(--ok); }
        .badge-wait { background: rgba(56, 189, 248, 0.16); color: var(--accent); }
        .inline-form { display: inline; margin: 0; }
        .inline-form button { width: auto; padding: 6px 10px; margin: 0 4px 0 0; font-size: 12px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Belanja Keluarga</h1>
    <p style="color: var(--muted);">Aplikasi daftar belanja rumah tangga &amp; kontrol anggaran bulanan berbasis Laravel.</p>
    @if (session('status'))
        <div class="card" style="border-color: var(--ok); margin-bottom: 14px;">{{ session('status') }}</div>
    @endif
    <div class="grid-4">
        <div class="card"><div class="label">Anggaran Bulanan</div><div class="value">Rp {{ number_format($summary['monthly_budget'], 0, ',', '.') }}</div></div>
        <div class="card"><div class="label">Estimasi Total Belanja</div><div class="value">Rp {{ number_format($summary['estimated_total'], 0, ',', '.') }}</div></div>
        <div class="card"><div class="label">Sudah Dibayar</div><div class="value">Rp {{ number_format($summary['purchased_total'], 0, ',', '.') }}</div></div>
        <div class="card"><div class="label">Sisa Anggaran</div><div class="value">Rp {{ number_format($summary['remaining_budget'], 0, ',', '.') }}</div></div>
    </div>
    <div class="grid-2">
        <div class="card">
            <h3>Tambah Kategori Anggaran</h3>
            <form method="POST" action="{{ route('categories.store') }}">
                @csrf
                <label>Nama Kategori</label>
                <input type="text" name="name" placeholder="Kebutuhan Dapur" required>
                <label>Anggaran Bulanan (Rp)</label>
                <input type="number" name="monthly_budget" min="0" placeholder="1500000" required>
                <button type="submit">Simpan Kategori</button>
            </form>
        </div>
        <div class="card">
            <h3>Tambah Item Belanja</h3>
            <form method="POST" action="{{ route('items.store') }}">
                @csrf
                <label>Kategori</label>
                <select name="category_id" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <label>Nama Barang</label>
                <input type="text" name="name" placeholder="Beras Pandan Wangi 5kg" required>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px;">
                    <div><label>Jumlah</label><input type="number" name="quantity" min="1" value="1" required></div>
                    <div><label>Satuan</label><input type="text" name="unit" value="pcs" required></div>
                    <div><label>Harga Satuan (Rp)</label><input type="number" name="estimated_price" min="0" value="0" required></div>
                </div>
                <button type="submit">Tambah ke Daftar</button>
            </form>
        </div>
    </div>
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
            <h3 style="margin: 0;">Daftar Belanja</h3>
            <form method="GET" action="{{ route('groceries.index') }}" style="margin: 0;">
                <select name="category" style="margin: 0; width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected($selectedCategory === $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <table>
            <thead><tr><th>Barang</th><th>Kategori</th><th>Qty</th><th>Subtotal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="{{ $item->is_purchased ? 'done' : '' }}">{{ $item->name }}</td>
                        <td>{{ $item->category?->name ?? '-' }}</td>
                        <td>{{ $item->quantity }} {{ $item->unit }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $item->is_purchased ? 'badge-ok' : 'badge-wait' }}">{{ $item->is_purchased ? 'Sudah Dibeli' : 'Belum Dibeli' }}</span></td>
                        <td>
                            <form class="inline-form" method="POST" action="{{ route('items.toggle', $item) }}">@csrf @method('PATCH')<button type="submit">Ubah Status</button></form>
                            <form class="inline-form" method="POST" action="{{ route('items.destroy', $item) }}">@csrf @method('DELETE')<button type="submit" style="background:#ef4444;color:#fff;">Hapus</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="color: var(--muted); text-align: center;">Belum ada item belanja tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
