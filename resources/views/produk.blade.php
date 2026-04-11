@include('header')
@include('sidebar')

<div class="p-8 ml-1 min-h-screen w-full">

  <div class="mb-6">
    <h1 class="text-3xl font-semibold text-gray-800">Produk</h1>
  </div>

  <!-- STATS -->
  <div class="grid grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-4 rounded-xl shadow text-center">
      <p class="text-gray-500 text-sm">Total Produk</p>
      <h2 class="text-xl font-bold text-blue-600">120</h2>
    </div>

    <div class="bg-white p-4 rounded-xl shadow text-center">
      <p class="text-gray-500 text-sm">Terjual</p>
      <h2 class="text-xl font-bold text-green-500">89</h2>
    </div>

    <div class="bg-white p-4 rounded-xl shadow text-center">
      <p class="text-gray-500 text-sm">Stok Habis</p>
      <h2 class="text-xl font-bold text-red-500">12</h2>
    </div>
  </div>

  <!-- TOOLBAR -->
  <div class="flex items-center justify-between mb-6">

    <!-- SEARCH -->
    <input 
      type="text" 
      placeholder="Cari produk..."
      class="w-80 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
    >

    <!-- BUTTON -->
    <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
      + Tambah Produk
    </button>
  </div>

  <!-- FILTER -->
  <div class="flex gap-2 mb-6">
    <button class="px-3 py-1 bg-blue-500 text-white rounded-full text-sm">All</button>
    <button class="px-3 py-1 bg-gray-200 rounded-full text-sm">Dress</button>
    <button class="px-3 py-1 bg-gray-200 rounded-full text-sm">Blouse</button>
    <button class="px-3 py-1 bg-gray-200 rounded-full text-sm">Outer</button>
  </div>

  <!-- CARD -->
  <div class="grid grid-cols-3 gap-6">

    <!-- CARD 1 -->
    <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden">
      <div class="h-40 bg-gradient-to-r from-blue-400 to-purple-500"></div>

      <div class="p-5 space-y-3">
        <div class="flex justify-between items-center">
          <h2 class="font-semibold text-gray-800">Floral Dress</h2>
          <span class="text-yellow-500 text-sm">⭐ 4.8</span>
        </div>

        <p class="text-sm text-gray-500">Dress santai dan elegan.</p>

        <span class="bg-pink-100 text-pink-600 text-xs px-3 py-1 rounded-full">
          Dress
        </span>

        <div class="flex justify-between items-center pt-2">
          <span class="text-blue-600 font-bold text-lg">Rp 150.000</span>
          <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm transition">
            Detail
          </button>
        </div>
      </div>
    </div>

    <!-- CARD 2 -->
    <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden">
      <div class="h-40 bg-gradient-to-r from-green-400 to-blue-500"></div>

      <div class="p-5 space-y-3">
        <div class="flex justify-between items-center">
          <h2 class="font-semibold text-gray-800">Blouse Wanita</h2>
          <span class="text-yellow-500 text-sm">⭐ 4.9</span>
        </div>

        <p class="text-sm text-gray-500">Blouse modern dan stylish.</p>

        <span class="bg-blue-100 text-blue-600 text-xs px-3 py-1 rounded-full">
          Blouse
        </span>

        <div class="flex justify-between items-center pt-2">
          <span class="text-blue-600 font-bold text-lg">Rp 120.000</span>
          <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm transition">
            Detail
          </button>
        </div>
      </div>
    </div>

    <!-- CARD 3 -->
    <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden">
      <div class="h-40 bg-gradient-to-r from-pink-400 to-orange-400"></div>

      <div class="p-5 space-y-3">
        <div class="flex justify-between items-center">
          <h2 class="font-semibold text-gray-800">Outer Stylish</h2>
          <span class="text-yellow-500 text-sm">⭐ 4.7</span>
        </div>

        <p class="text-sm text-gray-500">Outer cocok untuk outfit kekinian.</p>

        <span class="bg-purple-100 text-purple-600 text-xs px-3 py-1 rounded-full">
          Outer
        </span>

        <div class="flex justify-between items-center pt-2">
          <span class="text-blue-600 font-bold text-lg">Rp 180.000</span>
          <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm transition">
            Detail
          </button>
        </div>
      </div>
    </div>

  </div>

</div>

@include('footer')