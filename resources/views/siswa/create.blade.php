<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Animasi background gradient bergerak */
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Animasi form muncul dari bawah */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-fadeUp {
            animation: fadeUp 0.9s ease-out forwards;
        }

        /* Efek glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        /* Efek input fokus glowing */
        .glow:focus {
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.8);
        }

        /* Efek melayang pada card */
        .float {
            animation: floatCard 4s ease-in-out infinite;
        }
        @keyframes floatCard {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4"
    style="background: linear-gradient(270deg, #064e3b, #065f46, #047857, #059669, #10b981);
           background-size: 800% 800%;
           animation: gradientMove 15s ease infinite;">

    <div class="glass p-8 rounded-3xl shadow-2xl w-full max-w-lg animate-fadeUp float">
        <!-- Judul -->
        <h2 class="text-4xl font-extrabold text-center text-white mb-8 tracking-wide">
            Tambah Siswa
        </h2>

        <!-- Form -->
        <form action="{{ route('siswa.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Input Nama -->
            <div>
                <label class="block mb-2 font-semibold text-white">Nama</label>
                <input type="text" name="nama" placeholder="Masukkan nama siswa" 
                    class="glow w-full border border-white/30 bg-white/20 text-white placeholder-white/70 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300 focus:border-emerald-300 transition duration-300">
            </div>

            <!-- Pilihan Kelas -->
            <div>
                <label class="block mb-2 font-semibold text-white">Kelas</label>
                <select name="kelas" 
                    class="glow w-full border border-white/30 bg-white/20 text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300 focus:border-emerald-300 transition duration-300">
                    <option value="" class="text-gray-800">-- Pilih Kelas --</option>
                    <option value="X" class="text-gray-800">X</option>
                    <option value="XI" class="text-gray-800">XI</option>
                    <option value="XII" class="text-gray-800">XII</option>
                </select>
            </div>

            <!-- Pilihan Jurusan -->
            <div>
                <label class="block mb-2 font-semibold text-white">Jurusan</label>
                <select name="jurusan" 
                    class="glow w-full border border-white/30 bg-white/20 text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300 focus:border-emerald-300 transition duration-300">
                    <option value="" class="text-gray-800">-- Pilih Jurusan --</option>
                    <option value="RPL" class="text-gray-800">RPL</option>
                    <option value="RP" class="text-gray-800">DKV</option>
                </select>
            </div>

            <!-- Tombol -->
            <div class="flex gap-4 pt-4">
                <a href="{{ route('siswa.index') }}" 
                    class="flex-1 bg-white/20 text-white font-semibold py-3 rounded-xl text-center hover:bg-white/30 transition duration-300 shadow-lg">
                    Batal
                </a>
                <button type="submit" 
                    class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 rounded-xl transition duration-300 shadow-lg hover:shadow-emerald-500/50">
                    Simpan
                </button>
            </div>
        </form>
    </div>

</body>
</html>
