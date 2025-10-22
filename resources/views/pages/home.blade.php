<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mutiara Gunbi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="text-xl font-bold text-blue-600">Mutiara Gunbi</div>
                <div class="hidden md:flex space-x-8">
                    <a href="/" class="text-blue-600 font-semibold">Home</a>
                    <a href="/about" class="text-gray-600 hover:text-blue-600">Tentang Kami</a>
                    <a href="/services" class="text-gray-600 hover:text-blue-600">Layanan</a>
                    <a href="/contact" class="text-gray-600 hover:text-blue-600">Kontak</a>
                   
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section - PASTI MUNCUL -->
    <section class="relative min-h-[70vh] flex items-center bg-blue-600">
        <!-- Background Image -->
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/images/background.jpg');"></div>
        
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>

             
        
        <!-- Content -->


        <div class="relative max-w-7xl mx-auto px-4 text-center w-full">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 text-white">Selamat Datang di toko kami</h1>
            <p class="text-xl mb-8 text-white">Kami menyediakan product terbaik</p>
            <a href="/contact" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
                Hubungi Kami
            </a>
        </div>
    </section>

    <!-- Features Section -->

         <!-- Layanan dengan Foto Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
            <!-- Text Content -->
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">
                    Kenapa Memilih <span class="text-purple-600">Mutiara Gunbi?</span>
                </h2>
                <p class="text-lg text-gray-600 mb-8">
                    Sebagai spesialis batu permata, kami menghadirkan koleksi terbaik 
                    dengan jaminan keaslian dan kualitas premium.
                </p>
                
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="bg-purple-100 p-3 rounded-lg mr-4">
                            <i class="fas fa-shield-alt text-purple-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">100% Garansi Keaslian</h4>
                            <p class="text-gray-600">Setiap batu dilengkapi sertifikat keaslian dari laboratorium terpercaya</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-blue-100 p-3 rounded-lg mr-4">
                            <i class="fas fa-truck text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Pengamanan Eksklusif</h4>
                            <p class="text-gray-600">Pengiriman dengan sistem keamanan khusus untuk barang berharga</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-green-100 p-3 rounded-lg mr-4">
                            <i class="fas fa-hand-holding-usd text-green-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Investment Value</h4>
                            <p class="text-gray-600">Batu permata sebagai investasi jangka panjang yang menguntungkan</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Image Content -->
          <div class="relative">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden gem-shadow">
        <div class="h-96 bg-gray-200 relative">
            <!-- Foto dari Unsplash (past work) -->
            <img src="https://images.unsplash.com/photo-1621329109234-d7657d2f3846?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1374"
                 alt="Premium Gemstones Collection" 
                 class="w-full h-full object-cover">
            
            <!-- Overlay untuk teks -->
            <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                <div class="text-center text-white p-8">
                    <i class="fas fa-gem text-4xl mb-4 text-yellow-300"></i>
                    <h3 class="text-2xl font-bold mb-2">Premium Gemstones</h3>
                    <p class="text-gray-200 text-lg">Koleksi Batu Permata Berkualitas Terbaik</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Floating Stats -->
    <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-xl shadow-lg">
        <div class="text-center">
            <p class="text-2xl font-bold text-purple-600">500+</p>
            <p class="text-sm text-gray-600">Pelanggan</p>
        </div>
    </div>
    
    <div class="absolute -top-6 -right-6 bg-purple-600 text-white p-4 rounded-xl shadow-lg">
        <div class="text-center">
            <p class="text-2xl font-bold">50+</p>
            <p class="text-sm text-purple-100">Jenis Batu</p>
        </div>
    </div>
</div>
   

    <!-- Footer -->
    <footer class="bg-white-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; ...</p>
        </div>
    </footer>
</body>
</html>