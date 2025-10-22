<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mutiara Gunbi </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="text-xl font-bold text-blue-600">Mutiara Gunbi</div>
                <div class="hidden md:flex space-x-8">
                    <a href="/" class="text-gray-600 hover:text-blue-600">Home</a>
                     
                    <a href="/about" class="text-gray-600 hover:text-blue-600">Tentang Kami</a>
                    <a href="/services" class="text-blue-600 font-semibold">Layanan</a>
                    <a href="/contact" class="text-gray-600 hover:text-blue-600">Kontak</a>
                    
                </div>
            </div>
        </div>
    </nav>

   

            <!-- Product Table with Photos -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                Koleksi <span class="text-purple-600">Batu Permata</span> Kami
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Lihat koleksi lengkap batu permata berkualitas dengan foto asli
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden gem-shadow">
            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-purple-600 to-blue-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold w-20">Foto</th>
                            <th class="px-6 py-4 text-left font-semibold">Nama Barang & Deskripsi</th>
                            <th class="px-6 py-4 text-center font-semibold">Jenis</th>
                            <th class="px-6 py-4 text-center font-semibold">Kualitas</th>
                            <th class="px-6 py-4 text-center font-semibold">Harga</th>
                            <th class="px-6 py-4 text-center font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <!-- Diamond -->
                        <tr class="hover:bg-purple-50 transition duration-200 group">
                            <td class="px-4 py-4">
                                <div class="w-16 h-16 rounded-lg overflow-hidden shadow-md group-hover:shadow-lg transition duration-200">
                                    <img src="https://images.unsplash.com/photo-1613945409199-1b5527d31fe8?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1471" 
                                         alt="Diamond Gemstone" 
                                         class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-bold text-gray-800 text-lg">Diamond Premium</p>
                                    <p class="text-gray-600 text-sm mt-1">Berlian natural dengan clarity VVS1, cut excellent</p>
                                    <div class="flex items-center mt-2">
                                        <i class="fas fa-weight text-gray-400 mr-2 text-sm"></i>
                                        <span class="text-sm text-gray-500">1.5 carat</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">Berlian</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center items-center space-x-1">
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">VVS1</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <p class="font-bold text-green-600 text-lg">Rp 25.000.000</p>
                                <p class="text-xs text-gray-500">Per carat</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-green-100 text-green-800 px-3 py-2 rounded-full text-sm font-semibold">
                                    <i class="fas fa-check mr-1"></i>Tersedia
                                </span>
                            </td>
                        </tr>

                        <!-- Ruby -->
                        <tr class="hover:bg-red-50 transition duration-200 group">
                            <td class="px-4 py-4">
                                <div class="w-16 h-16 rounded-lg overflow-hidden shadow-md group-hover:shadow-lg transition duration-200">
                                    <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=200&q=80" 
                                         alt="Ruby Gemstone" 
                                         class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-bold text-gray-800 text-lg">Ruby Burma</p>
                                    <p class="text-gray-600 text-sm mt-1">Mirah delima asal Myanmar dengan warna pigeon blood</p>
                                    <div class="flex items-center mt-2">
                                        <i class="fas fa-weight text-gray-400 mr-2 text-sm"></i>
                                        <span class="text-sm text-gray-500">2.0 carat</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">Ruby</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center items-center space-x-1">
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">AAA Quality</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <p class="font-bold text-green-600 text-lg">Rp 18.500.000</p>
                                <p class="text-xs text-gray-500">Per carat</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-red-100 text-red-800 px-3 py-2 rounded-full text-sm font-semibold">
                                    <i class="fas fa-check mr-1"></i>SOLD
                                </span>
                            </td>
                        </tr>

                        <!-- Emerald -->
                        <tr class="hover:bg-green-50 transition duration-200 group">
                            <td class="px-4 py-4">
                                <div class="w-16 h-16 rounded-lg overflow-hidden shadow-md group-hover:shadow-lg transition duration-200">
                                    <img src="https://images.unsplash.com/photo-1605100804763-247f67b3557e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=200&q=80" 
                                         alt="Emerald Gemstone" 
                                         class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-bold text-gray-800 text-lg">Emerald Colombia</p>
                                    <p class="text-gray-600 text-sm mt-1">Zamrud hijau dari Colombia dengan clarity eye-clean</p>
                                    <div class="flex items-center mt-2">
                                        <i class="fas fa-weight text-gray-400 mr-2 text-sm"></i>
                                        <span class="text-sm text-gray-500">3.5 carat</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">Zamrud</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center items-center space-x-1">
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star-half-alt text-yellow-400 text-sm"></i>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Vivid Green</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <p class="font-bold text-green-600 text-lg">Rp 12.000.000</p>
                                <p class="text-xs text-gray-500">Per carat</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-yellow-100 text-yellow-800 px-3 py-2 rounded-full text-sm font-semibold">
                                    <i class="fas fa-exclamation mr-1"></i>Terbatas
                                </span>
                            </td>
                        </tr>

                        <!-- Sapphire -->
                        <tr class="hover:bg-blue-50 transition duration-200 group">
                            <td class="px-4 py-4">
                                <div class="w-16 h-16 rounded-lg overflow-hidden shadow-md group-hover:shadow-lg transition duration-200">
                                    <img src="https://images.unsplash.com/photo-1506630448388-4e683c67ddb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=200&q=80" 
                                         alt="Sapphire Gemstone" 
                                         class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-bold text-gray-800 text-lg">Sapphire Ceylon</p>
                                    <p class="text-gray-600 text-sm mt-1">Batu safir biru dari Sri Lanka, cornflower blue color</p>
                                    <div class="flex items-center mt-2">
                                        <i class="fas fa-weight text-gray-400 mr-2 text-sm"></i>
                                        <span class="text-sm text-gray-500">2.8 carat</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">Safir</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center items-center space-x-1">
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Heated</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <p class="font-bold text-green-600 text-lg">Rp 9.500.000</p>
                                <p class="text-xs text-gray-500">Per carat</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-green-100 text-green-800 px-3 py-2 rounded-full text-sm font-semibold">
                                    <i class="fas fa-check mr-1"></i>Tersedia
                                </span>
                            </td>
                        </tr>

                        <!-- Amethyst -->
                        <tr class="hover:bg-purple-50 transition duration-200 group">
                            <td class="px-4 py-4">
                                <div class="w-16 h-16 rounded-lg overflow-hidden shadow-md group-hover:shadow-lg transition duration-200">
                                    <img src="https://images.unsplash.com/photo-1579206593127-8ccc44dc661c?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1374" 
                                         alt="Amethyst Gemstone" 
                                         class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-bold text-gray-800 text-lg">Amethyst Brazil</p>
                                    <p class="text-gray-600 text-sm mt-1">Kecubung ungu natural dari Brazil, deep purple color</p>
                                    <div class="flex items-center mt-2">
                                        <i class="fas fa-weight text-gray-400 mr-2 text-sm"></i>
                                        <span class="text-sm text-gray-500">5.0 carat</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">Kecubung</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center items-center space-x-1">
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <i class="far fa-star text-yellow-400 text-sm"></i>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Natural</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <p class="font-bold text-green-600 text-lg">Rp 2.500.000</p>
                                <p class="text-xs text-gray-500">Per carat</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-green-100 text-green-800 px-3 py-2 rounded-full text-sm font-semibold">
                                    <i class="fas fa-check mr-1"></i>Tersedia
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <div class="bg-gradient-to-r from-purple-50 to-blue-50 px-6 py-6 border-t border-gray-200">
                <div class="flex flex-col lg:flex-row justify-between items-center">
                    <div class="text-center lg:text-left mb-4 lg:mb-0">
                        <p class="font-semibold text-gray-800 mb-2">Hubungi kami untuk consultasi atau pembelian</p>
                        <p class="text-gray-600 text-sm">Tim kami siap membantu pemilihan batu permata terbaik</p>
                    </div>
                    <div class="flex space-x-4">
                        <a href="/contact" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition duration-300 font-semibold">
                            <i class="fas fa-envelope mr-2"></i>Hubungi kami
                        </a>
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
       
        </div>
    </section>
</body>
</html>