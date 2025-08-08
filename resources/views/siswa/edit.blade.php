<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Animasi background gradient */
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        /* Animasi fade slide */
        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeSlide {
            animation: fadeSlide 0.8s ease-out;
        }
        /* Glass effect */
        .glass {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4"
    style="background: linear-gradient(270deg, #065f46, #047857, #059669, #10b981);
           background-size: 800% 800%;
           animation: gradientMove 12s ease infinite;">

    <div class="glass p-8 rounded-2xl shadow-2xl w-full max-w-lg animate-fadeSlide">
        <!-- Judul -->
        <h2 class="text-3xl font-extrabold text-center text-white mb-6 border-b pb-3 border-white/50">
            Edit Siswa
        </h2>

        <!-- Form -->
        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Input Nama -->
            <div>
                <label class="block mb-1 font-semibold text-white">Nama</label>
                <input type="text" name="nama" value="{{ $siswa->nama }}" 
                    class="w-full border border-white/30 bg-white/20 text-white placeholder-white/70 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-300 focus:border-green-300 transition duration-300">
            </div>

            <!-- Pilihan Kelas -->
            <div>
                <label class="block mb-1 font-semibold text-white">Kelas</label>
                <select name="kelas" 
                    class="w-full border border-white/30 bg-white/20 text-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-300 focus:border-green-300 transition duration-300">
                    <option value="X" @if($siswa->kelas == 'X') selected @endif>X</option>
                    <option value="XI" @if($siswa->kelas == 'XI') selected @endif>XI</option>
                    <option value="XII" @if($siswa->kelas == 'XII') selected @endif>XII</option>
                </select>
            </div>

            <!-- Pilihan Jurusan -->
            <div>
                <label class="block mb-1 font-semibold text-white">Jurusan</label>
                <select name="jurusan" 
                    class="w-full border border-white/30 bg-white/20 text-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-300 focus:border-green-300 transition duration-300">
                    <option value="RPL" @if($siswa->jurusan == 'RPL') selected @endif>RPL</option>
                    <option value="RP" @if($siswa->jurusan == 'RP') selected @endif>DKV</option>
                </select>
            </div>

            <!-- Tombol -->
            <div class="flex gap-3 pt-3">
                <a href="{{ route('siswa.index') }}" 
                    class="flex-1 bg-white/20 text-white font-semibold py-2 rounded-lg text-center hover:bg-white/30 transition duration-300 shadow-lg">
                    Batal
                </a>
                <button type="submit" 
                    class="flex-1 bg-green-500 hover:bg-green-600 text-white font-bold py-2 rounded-lg transition duration-300 shadow-lg hover:shadow-green-500/50">
                    Update
                </button>
            </div>
        </form>
    </div>

</body>
</html>
