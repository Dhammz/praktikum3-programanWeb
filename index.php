<?php

require 'connection.php';
$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY id DESC");
$mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f7f2ea;
            --bg-accent: #fce7d6;
            --ink: #1f1b16;
            --muted: #6b5f53;
            --brand: #0f6b5b;
            --brand-dark: #0b4d42;
            --card: #fffaf3;
            --line: #eadfcc;
            --danger: #b42318;
            --shadow: 0 10px 30px rgba(17, 12, 6, 0.12);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Space Grotesk", system-ui, -apple-system, "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(1200px 600px at 10% -10%, var(--bg-accent), transparent 60%),
                radial-gradient(900px 500px at 100% 0%, #e7f1ee, transparent 55%),
                var(--bg);
            min-height: 100vh;
        }
        .wrap {
            max-width: 980px;
            margin: 0 auto;
            padding: 40px 20px 60px;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }
        .title {
            margin: 0;
            font-size: 28px;
            letter-spacing: 0.2px;
        }
        .subtitle {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 14px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid var(--brand);
            background: var(--brand);
            color: #fff;
            box-shadow: 0 6px 16px rgba(15, 107, 91, 0.18);
            transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
        }
        .btn:hover {
            transform: translateY(-1px);
            background: var(--brand-dark);
            box-shadow: 0 10px 22px rgba(15, 107, 91, 0.22);
        }
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            padding: 16px;
            border-bottom: 1px solid var(--line);
            background: #fff6ec;
        }
        .toolbar-left {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            flex: 1 1 420px;
        }
        .field {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
        }
        .field input,
        .field select {
            border: 0;
            outline: none;
            font-size: 14px;
            font-family: inherit;
            background: transparent;
            color: var(--ink);
            min-width: 200px;
        }
        .field select { min-width: 180px; }
        .results {
            font-size: 13px;
            color: var(--muted);
        }
        .btn.ghost {
            background: #fff;
            color: var(--brand);
            border-color: var(--brand);
            box-shadow: none;
        }
        .btn.ghost:hover {
            background: #e9f4f1;
            color: var(--brand-dark);
        }
        .stats {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            padding: 0 16px 16px;
        }
        .chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 999px;
            background: #fff;
            border: 1px solid var(--line);
            font-size: 13px;
            color: var(--muted);
        }
        .chip strong {
            color: var(--ink);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead th {
            text-align: left;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            background: #f6efe4;
            padding: 14px 16px;
            border-bottom: 1px solid var(--line);
        }
        tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--line);
            font-size: 14px;
        }
        tbody tr:hover {
            background: #fff4e8;
        }
        .col-no {
            width: 60px;
            color: var(--muted);
        }
        .actions {
            display: inline-flex;
            gap: 10px;
        }
        .link {
            padding: 6px 10px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink);
        }
        .link:hover {
            border-color: var(--brand);
            color: var(--brand);
        }
        .link.danger {
            border-color: #f3c3bd;
            color: var(--danger);
            background: #fff5f4;
        }
        .link.danger:hover {
            border-color: var(--danger);
            color: #fff;
            background: var(--danger);
        }
        .empty {
            padding: 26px 16px;
            color: var(--muted);
            text-align: center;
        }
        @media (max-width: 720px) {
            .title { font-size: 22px; }
            .toolbar { padding: 14px; }
            .toolbar-left { flex: 1 1 100%; }
            .field { width: 100%; }
            .field input,
            .field select { min-width: 0; width: 100%; }
            thead { display: none; }
            table, tbody, tr, td { display: block; width: 100%; }
            tbody tr { border-bottom: 1px solid var(--line); }
            tbody td {
                display: flex;
                justify-content: space-between;
                gap: 12px;
            }
            tbody td::before {
                content: attr(data-label);
                font-weight: 600;
                color: var(--muted);
            }
            .col-no { width: auto; }
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="header">
            <div>
                <h2 class="title">Daftar Mahasiswa</h2>
                <p class="subtitle">Kelola data mahasiswa dengan cepat dan rapi.</p>
            </div>
            <a class="btn" href="tambah.php">Tambah Data Baru</a>
        </div>

        <div class="card">
            <div class="toolbar">
                <div class="toolbar-left">
                    <label class="field" aria-label="Pencarian">
                        <span>🔍</span>
                        <input id="search" type="search" placeholder="Cari NIM, Nama, atau Jurusan" />
                    </label>
                    <label class="field" aria-label="Filter Jurusan">
                        <span>🎓</span>
                        <select id="filter-jurusan">
                            <option value="">Memuat jurusan...</option>
                        </select>
                    </label>
                </div>
                <div>
                    <a class="btn ghost" href="#" id="export-csv">Export CSV</a>
                </div>
            </div>
            <div class="stats">
                <span class="chip">Total data: <strong id="total-count">0</strong></span>
                <span class="chip">Jurusan: <strong id="jurusan-count">0</strong></span>
                <span class="chip">Menampilkan: <strong id="shown-count">0</strong></span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($mahasiswa) === 0): ?>
                        <tr>
                            <td class="empty" colspan="5">Belum ada data mahasiswa.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1;
                        foreach ($mahasiswa as $row): ?>
                            <tr data-row
                                data-nim="<?= htmlspecialchars($row['npm']); ?>"
                                data-nama="<?= htmlspecialchars($row['nama']); ?>"
                                data-jurusan="<?= htmlspecialchars($row['jurusan']); ?>">
                                <td class="col-no" data-label="No"><?= $no++; ?></td>
                                <td data-label="NIM"><?= htmlspecialchars($row['npm']); ?></td>
                                <td data-label="Nama"><?= htmlspecialchars($row['nama']); ?></td>
                                <td data-label="Jurusan"><?= htmlspecialchars($row['jurusan']); ?></td>
                                <td data-label="Aksi">
                                    <span class="actions">
                                        <a class="link" href="edit.php?id=<?= $row['id']; ?>">Edit</a>
                                        <a class="link danger" href="hapus.php?id=<?= $row['id']; ?>"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        (() => {
            const rows = Array.from(document.querySelectorAll('tbody tr[data-row]'));
            const searchEl = document.getElementById('search');
            const jurusanEl = document.getElementById('filter-jurusan');
            const totalEl = document.getElementById('total-count');
            const jurusanCountEl = document.getElementById('jurusan-count');
            const shownEl = document.getElementById('shown-count');
            const exportBtn = document.getElementById('export-csv');

            if (rows.length === 0) {
                searchEl.disabled = true;
                jurusanEl.disabled = true;
                exportBtn.classList.add('disabled');
                exportBtn.addEventListener('click', (e) => e.preventDefault());
                return;
            }

            const total = rows.length;
            totalEl.textContent = total;

            const jurusanSet = new Set();
            rows.forEach((row) => {
                const jurusan = (row.dataset.jurusan || '').trim();
                if (jurusan) jurusanSet.add(jurusan);
            });
            jurusanCountEl.textContent = jurusanSet.size;

            const jurusanList = Array.from(jurusanSet).sort((a, b) => a.localeCompare(b, 'id'));
            jurusanEl.innerHTML = '<option value="">Semua Jurusan</option>' +
                jurusanList.map((j) => `<option value="${j}">${j}</option>`).join('');

            const normalize = (value) => (value || '').toLowerCase();

            const applyFilter = () => {
                const query = normalize(searchEl.value);
                const jurusanFilter = jurusanEl.value;
                let shown = 0;

                rows.forEach((row) => {
                    const text = normalize(`${row.dataset.nim} ${row.dataset.nama} ${row.dataset.jurusan}`);
                    const matchQuery = !query || text.includes(query);
                    const matchJurusan = !jurusanFilter || row.dataset.jurusan === jurusanFilter;
                    const visible = matchQuery && matchJurusan;
                    row.style.display = visible ? '' : 'none';
                    if (visible) shown += 1;
                });

                shownEl.textContent = shown;
            };

            const escapeCsv = (value) => {
                const str = String(value ?? '').replace(/"/g, '""');
                return /[",\n]/.test(str) ? `"${str}"` : str;
            };

            const exportCsv = () => {
                const visibleRows = rows.filter((row) => row.style.display !== 'none');
                if (visibleRows.length === 0) return;

                const lines = [];
                lines.push(['No', 'NIM', 'Nama', 'Jurusan'].join(','));
                visibleRows.forEach((row, index) => {
                    lines.push([
                        index + 1,
                        escapeCsv(row.dataset.nim),
                        escapeCsv(row.dataset.nama),
                        escapeCsv(row.dataset.jurusan),
                    ].join(','));
                });

                const csv = '\uFEFF' + lines.join('\n');
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = 'data-mahasiswa.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);
            };

            searchEl.addEventListener('input', applyFilter);
            jurusanEl.addEventListener('change', applyFilter);
            exportBtn.addEventListener('click', (e) => {
                e.preventDefault();
                exportCsv();
            });

            applyFilter();
        })();
    </script>
</body>

</html>
