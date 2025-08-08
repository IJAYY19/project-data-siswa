<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Animasi background gradient */
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Animasi muncul */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-fadeUp {
            animation: fadeUp 0.9s ease-out forwards;
        }

        /* Glass effect */
        .glass {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        /* Floating effect */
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

    <div class="glass p-8 rounded-3xl shadow-2xl w-full max-w-5xl animate-fadeUp float">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-extrabold text-white">Data Siswa</h2>
            <a href="{{ route('siswa.create') }}" 
               class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold px-5 py-2 rounded-xl shadow-lg hover:shadow-emerald-500/50 transition duration-300">
               + Tambah Siswa
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse rounded-xl overflow-hidden">
                <thead>
                    <tr class="bg-white/20 text-white">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Nama</th>
                        <th class="py-3 px-4">Kelas</th>
                        <th class="py-3 px-4">Jurusan</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $siswa)
                    <tr class="hover:bg-white/10 transition">
                        <td class="py-3 px-4 text-white">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4 text-white">{{ $siswa->nama }}</td>
                        <td class="py-3 px-4 text-white">{{ $siswa->kelas }}</td>
                        <td class="py-3 px-4 text-white">{{ $siswa->jurusan }}</td>
                        <td class="py-3 px-4 text-center flex justify-center gap-2">
                            <!-- Tombol Edit -->
                            <a href="{{ route('siswa.edit', $siswa->id) }}" 
                               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow-lg hover:shadow-blue-500/50 transition duration-300">
                               Edit
                            </a>
                            <!-- Tombol Hapus -->
                            <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Yakin?')">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow-lg hover:shadow-red-500/50 transition duration-300">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
