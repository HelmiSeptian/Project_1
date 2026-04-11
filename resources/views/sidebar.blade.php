<div class="bg-white h-screen w-64 p-4 flex flex-col border-r border-gray-200 font-sans">
    <div class="text-2xl font-semibold mb-6 text-blue-900">
        MyBrand
    </div>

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

    <ul class="flex flex-col mt-auto space-y-1">
        <li>
            <a href="#" class="flex items-center p-2 rounded hover:bg-gray-100 hover:text-purple-600 transition-colors duration-200 font-medium text-gray-700">
                <img src="{{ asset('img/logout.png') }}" alt="Dashboard" class="w-5 h-5">
                  Logout
            </a>
        </li>
    </ul>
</div>