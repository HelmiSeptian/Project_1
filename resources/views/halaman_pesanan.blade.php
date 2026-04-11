<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Pesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="p-6">

    <h1 class="text-xl font-semibold mb-4">Data Pesanan</h1>

    <!-- SEARCH -->
    <div class="mb-4">
        <input id="searchInput" type="text" placeholder="Cari pesanan..."
            class="w-64 px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto bg-white shadow rounded-md">

        <table class="w-full text-sm border border-gray-200">

            <!-- HEADER -->
            <thead class="bg-gray-100 text-gray-700">
                <tr class="text-center">
                    <th class="border p-2">ID</th>
                    <th class="border p-2">Nama</th>
                    <th class="border p-2">Produk</th>
                    <th class="border p-2">Harga</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Tanggal</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>

            <!-- BODY -->
            <tbody id="tableBody">

                <tr class="text-center">
                    <td class="border p-2">#101</td>
                    <td class="border p-2">Budi</td>
                    <td class="border p-2">Kaos Oversize</td>
                    <td class="border p-2">Rp 120.000</td>
                    <td class="border p-2">
                        <span class="status px-2 py-1 text-xs bg-yellow-200 text-yellow-800 rounded">Pending</span>
                    </td>
                    <td class="border p-2">2026-04-11</td>
                    <td class="border p-2 space-x-2">
                        <button onclick="editStatus(this)" class="text-blue-500">✏ Edit</button>
                        <button onclick="deleteRow(this)" class="text-red-500">🗑 Hapus</button>
                    </td>
                </tr>

                <tr class="text-center">
                    <td class="border p-2">#102</td>
                    <td class="border p-2">Siti</td>
                    <td class="border p-2">Hoodie Black</td>
                    <td class="border p-2">Rp 250.000</td>
                    <td class="border p-2">
                        <span class="status px-2 py-1 text-xs bg-green-200 text-green-800 rounded">Sukses</span>
                    </td>
                    <td class="border p-2">2026-04-10</td>
                    <td class="border p-2 space-x-2">
                        <button onclick="editStatus(this)" class="text-blue-500">✏ Edit</button>
                        <button onclick="deleteRow(this)" class="text-red-500">🗑 Hapus</button>
                    </td>
                </tr>

                <tr class="text-center">
                    <td class="border p-2">#103</td>
                    <td class="border p-2">Andi</td>
                    <td class="border p-2">Celana Jeans</td>
                    <td class="border p-2">Rp 180.000</td>
                    <td class="border p-2">
                        <span class="status px-2 py-1 text-xs bg-red-200 text-red-800 rounded">Gagal</span>
                    </td>
                    <td class="border p-2">2026-04-09</td>
                    <td class="border p-2 space-x-2">
                        <button onclick="editStatus(this)" class="text-blue-500">✏ Edit</button>
                        <button onclick="deleteRow(this)" class="text-red-500">🗑 Hapus</button>
                    </td>
                </tr>

                <tr class="text-center">
                    <td class="border p-2">#104</td>
                    <td class="border p-2">Rina</td>
                    <td class="border p-2">Dress Floral</td>
                    <td class="border p-2">Rp 300.000</td>
                    <td class="border p-2">
                        <span class="status px-2 py-1 text-xs bg-yellow-200 text-yellow-800 rounded">Pending</span>
                    </td>
                    <td class="border p-2">2026-04-09</td>
                    <td class="border p-2 space-x-2">
                        <button onclick="editStatus(this)" class="text-blue-500">✏ Edit</button>
                        <button onclick="deleteRow(this)" class="text-red-500">🗑 Hapus</button>
                    </td>
                </tr>

                <tr class="text-center">
                    <td class="border p-2">#105</td>
                    <td class="border p-2">Deni</td>
                    <td class="border p-2">Sepatu Sneakers</td>
                    <td class="border p-2">Rp 450.000</td>
                    <td class="border p-2">
                        <span class="status px-2 py-1 text-xs bg-green-200 text-green-800 rounded">Sukses</span>
                    </td>
                    <td class="border p-2">2026-04-08</td>
                    <td class="border p-2 space-x-2">
                        <button onclick="editStatus(this)" class="text-blue-500">✏ Edit</button>
                        <button onclick="deleteRow(this)" class="text-red-500">🗑 Hapus</button>
                    </td>
                </tr>

                <tr class="text-center">
                    <td class="border p-2">#106</td>
                    <td class="border p-2">Lia</td>
                    <td class="border p-2">Tas Wanita</td>
                    <td class="border p-2">Rp 220.000</td>
                    <td class="border p-2">
                        <span class="status px-2 py-1 text-xs bg-yellow-200 text-yellow-800 rounded">Pending</span>
                    </td>
                    <td class="border p-2">2026-04-08</td>
                    <td class="border p-2 space-x-2">
                        <button onclick="editStatus(this)" class="text-blue-500">✏ Edit</button>
                        <button onclick="deleteRow(this)" class="text-red-500">🗑 Hapus</button>
                    </td>
                </tr>

                <tr class="text-center">
                    <td class="border p-2">#107</td>
                    <td class="border p-2">Fajar</td>
                    <td class="border p-2">Kaos Polo</td>
                    <td class="border p-2">Rp 150.000</td>
                    <td class="border p-2">
                        <span class="status px-2 py-1 text-xs bg-green-200 text-green-800 rounded">Sukses</span>
                    </td>
                    <td class="border p-2">2026-04-07</td>
                    <td class="border p-2 space-x-2">
                        <button onclick="editStatus(this)" class="text-blue-500">✏ Edit</button>
                        <button onclick="deleteRow(this)" class="text-red-500">🗑 Hapus</button>
                    </td>
                </tr>

                <tr class="text-center">
                    <td class="border p-2">#108</td>
                    <td class="border p-2">Nina</td>
                    <td class="border p-2">Jaket Denim</td>
                    <td class="border p-2">Rp 350.000</td>
                    <td class="border p-2">
                        <span class="status px-2 py-1 text-xs bg-red-200 text-red-800 rounded">Gagal</span>
                    </td>
                    <td class="border p-2">2026-04-06</td>
                    <td class="border p-2 space-x-2">
                        <button onclick="editStatus(this)" class="text-blue-500">✏ Edit</button>
                        <button onclick="deleteRow(this)" class="text-red-500">🗑 Hapus</button>
                    </td>
                </tr>

                <tr class="text-center">
                    <td class="border p-2">#109</td>
                    <td class="border p-2">Rudi</td>
                    <td class="border p-2">Kemeja Formal</td>
                    <td class="border p-2">Rp 200.000</td>
                    <td class="border p-2">
                        <span class="status px-2 py-1 text-xs bg-green-200 text-green-800 rounded">Sukses</span>
                    </td>
                    <td class="border p-2">2026-04-06</td>
                    <td class="border p-2 space-x-2">
                        <button onclick="editStatus(this)" class="text-blue-500">✏ Edit</button>
                        <button onclick="deleteRow(this)" class="text-red-500">🗑 Hapus</button>
                    </td>
                </tr>

                <tr class="text-center">
                    <td class="border p-2">#110</td>
                    <td class="border p-2">Tina</td>
                    <td class="border p-2">Hijab Segiempat</td>
                    <td class="border p-2">Rp 80.000</td>
                    <td class="border p-2">
                        <span class="status px-2 py-1 text-xs bg-yellow-200 text-yellow-800 rounded">Pending</span>
                    </td>
                    <td class="border p-2">2026-04-05</td>
                    <td class="border p-2 space-x-2">
                        <button onclick="editStatus(this)" class="text-blue-500">✏ Edit</button>
                        <button onclick="deleteRow(this)" class="text-red-500">🗑 Hapus</button>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

<!-- SCRIPT -->
<script>
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('#tableBody tr');

    searchInput.addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });

    function deleteRow(btn) {
        if (confirm('Yakin mau hapus pesanan ini?')) {
            btn.closest('tr').remove();
        }
    }

    function editStatus(btn) {
        const row = btn.closest('tr');
        const status = row.querySelector('.status');

        const newStatus = prompt("Ubah status:", status.innerText);

        if (newStatus) {
            const value = newStatus.toLowerCase().trim();

            status.innerText = newStatus;
            status.className = "status px-2 py-1 text-xs rounded";

            if (value === "sukses") {
                status.classList.add("bg-green-200", "text-green-800");
            } else if (value === "gagal") {
                status.classList.add("bg-red-200", "text-red-800");
            } else if (value === "pending") {
                status.classList.add("bg-yellow-200", "text-yellow-800");
            } else {
                status.classList.add("bg-blue-200", "text-blue-800");
            }
        }
    }
</script>

</body>
</html>