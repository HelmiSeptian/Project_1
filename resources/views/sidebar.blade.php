<div class="flex">
  <aside class="w-64 h-screen bg-blue-100 px-4 pt-8 space-y-6">
    <div class="mb-4 px-2">
      <h1 class="text-xl text-blue-700">
        <span style="font-family: 'Great Vibes', cursive;">Nameera Style</span> 
        <span class="font-semibold">Style</span>
      </h1>
    </div>

    <div class="bg-white rounded-xl shadow-lg shadow-blue-100 p-4 space-y-2">

      <a href="#" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-100">
        <div class="flex items-center gap-3 text-gray-700">
          <img src="img/home.png" class="w-5 h-5">
          <span>Dashboard</span>
        </div>
      </a>

      <a href="/produk" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-100">
        <div class="flex items-center gap-3 text-gray-700">
          <img src="img/clothes-hanger.png" class="w-5 h-5">
          <span>Produk</span>
        </div>
      </a>

      <a href="{{ url('/pesanan') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-100">
        <div class="flex items-center gap-3 text-gray-700">
          <img src="img/checkout.png" class="w-5 h-5">
          <span>Penjualan</span>
        </div>
      </a>

    </div>

    <div class="bg-white rounded-xl shadow-lg shadow-blue-100 p-4 space-y-2">

      <a href="#" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-100">
        <div class="flex items-center gap-3 text-gray-700">
          <img src="{{ asset('img/logout.png') }}" class="w-5 h-5">
          <span>Logout</span>
        </div>
      </a>

    </div>

  </aside>

