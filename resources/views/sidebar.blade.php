<div class="flex">
  <aside class="w-64 h-screen bg-blue-100 px-4 pt-8 space-y-6">
    <div class="mb-4 px-2">
      <h1 class="text-xl text-blue-700">
        <span style="font-family: 'Great Vibes', cursive;">Nameera Style</span> 
        <span class="font-semibold">Style</span>
      </h1>
    </div>

<<<<<<< HEAD
    <div class="bg-white rounded-xl shadow-lg shadow-blue-100 p-4 space-y-2">
    <ul class="flex flex-col space-y-1">
       <li>
            <a href="#" class="flex items-center gap-2 p-2 rounded hover:bg-gray-300 hover:text-purple-500 transition-colors duration-200 font-medium text-gray-700">
                <img src="{{ asset('img/home.png') }}" alt="Dashboard" class="w-5 h-5">
                 Dashboard
            </a>
        </li>
              <a href="{{ url('/pesanan') }}" class="flex items-center p-2 rounded hover:bg-gray-100 hover:text-purple-600 transition-colors duration-200 font-medium text-gray-700">
            Pesanan
        </a>
    </li>
        <li>
            <a href="#" class="flex items-center p-2 rounded hover:bg-gray-100 hover:text-purple-600 transition-colors duration-200 font-medium text-gray-700">
                Profil
            </a>
        </li>
        <li>
            <a href="#" class="flex items-center p-2 rounded hover:bg-gray-100 hover:text-purple-600 transition-colors duration-200 font-medium text-gray-700">
                Settings
            </a>
        </li>
    </ul>
>>>>>>> upstream/main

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

      <a href="#" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-100">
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
</div>
