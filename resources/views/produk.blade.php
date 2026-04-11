@include('header')
@include('sidebar')
<div class="flex gap-6">
  
  <div class="bg-white rounded-2xl shadow-lg overflow-hidden w-80">
    {{-- <img src="https://images.unsplash.com/photo-1520975916090-3105956dac38" class="w-full h-48 object-cover"> --}}
    <div class="p-5 space-y-3">
      <div class="flex justify-between">
        <h2 class="font-semibold">Floral Dress</h2>
        <span class="text-yellow-500">⭐ 4.8</span>
      </div>
      <p class="text-sm text-gray-500">Dress santai dan elegan.</p>
      <div class="flex gap-2">
        <span class="bg-pink-100 text-pink-600 text-xs px-2 py-1 rounded-full">Dress</span>
      </div>
      <div class="flex justify-between items-center">
        <span class="text-blue-600 font-semibold">Rp 150.000</span>
        <button class="bg-blue-500 text-white px-3 py-1 rounded-lg text-sm">Detail</button>
      </div>
    </div>
  </div>

  <div class="bg-white rounded-2xl shadow-lg overflow-hidden w-80">
    {{-- <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d" class="w-full h-48 object-cover"> --}}
    <div class="p-5 space-y-3">
      <div class="flex justify-between">
        <h2 class="font-semibold">Blouse Wanita</h2>
        <span class="text-yellow-500">⭐ 4.9</span>
      </div>
      <p class="text-sm text-gray-500">Blouse modern dan stylish.</p>
      <div class="flex gap-2">
        <span class="bg-blue-100 text-blue-600 text-xs px-2 py-1 rounded-full">Blouse</span>
      </div>
      <div class="flex justify-between items-center">
        <span class="text-blue-600 font-semibold">Rp 120.000</span>
        <button class="bg-blue-500 text-white px-3 py-1 rounded-lg text-sm">Detail</button>
      </div>
    </div>
  </div>

  <!-- Card 3 -->
  <div class="bg-white rounded-2xl shadow-lg overflow-hidden w-80">
    {{-- <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b" class="w-full h-48 object-cover"> --}}
    <div class="p-5 space-y-3">
      <div class="flex justify-between">
        <h2 class="font-semibold">Outer Stylish</h2>
        <span class="text-yellow-500">⭐ 4.7</span>
      </div>
      <p class="text-sm text-gray-500">Outer cocok untuk outfit kekinian.</p>
      <div class="flex gap-2">
        <span class="bg-purple-100 text-purple-600 text-xs px-2 py-1 rounded-full">Outer</span>
      </div>
      <div class="flex justify-between items-center">
        <span class="text-blue-600 font-semibold">Rp 180.000</span>
        <button class="bg-blue-500 text-white px-3 py-1 rounded-lg text-sm">Detail</button>
      </div>
    </div>
  </div>

</div>

@include('footer')