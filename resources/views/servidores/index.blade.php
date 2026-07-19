<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Servidores</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-white">🖥️ Gestión de Servidores</h1>
            <a href="{{ route('servidores.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg shadow transition">
    + Nuevo Servidor
</a>
        </div>

        @if(session('success'))
            <div class="bg-green-600/20 border border-green-500 text-green-300 p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-gray-800 rounded-xl shadow-xl overflow-hidden border border-gray-700">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-700/50 text-gray-300 uppercase text-xs font-semibold tracking-wider border-b border-gray-700">
                        <th class="p-4">Hostname</th>
                        <th class="p-4">Dirección IP</th>
                        <th class="p-4">S.O.</th>
                        <th class="p-4">Data Center</th>
                        <th class="p-4">Servicios Activos</th>
                        <th class="p-4">Estado</th>
                        <th class="p-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 text-sm">
    @foreach($servidores as $servidor)
        <tr class="hover:bg-gray-700/30 transition">
            <td class="p-4 font-semibold text-blue-400">{{ $servidor->nombre_host }}</td>
            <td class="p-4 font-mono text-gray-300">{{ $servidor->direccion_ip }}</td>
            <td class="p-4 text-gray-400">{{ $servidor->sistema_operativo }}</td>
            <td class="p-4">
                <span class="bg-purple-950 text-purple-300 px-2.5 py-1 rounded-md text-xs font-medium border border-purple-800">
                    {{ $servidor->dataCenter->nombre }} ({{ $servidor->dataCenter->ubicacion }})
                </span>
            </td>
            <td class="p-4">
                <div class="flex flex-wrap gap-1">
                    @foreach($servidor->servicios as $servicio)
                        <span class="bg-gray-700 text-gray-300 px-2 py-0.5 rounded text-xs border border-gray-600">
                            {{ $servicio->nombre }}:{{ $servicio->puerto }}
                        </span>
                    @endforeach
                </div>
            </td>
            <td class="p-4">
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold border 
                    {{ $servidor->estado === 'Activo' ? 'bg-green-950 text-green-400 border-green-800' : 
                       ($servidor->estado === 'Mantenimiento' ? 'bg-yellow-950 text-yellow-400 border-yellow-800' : 'bg-red-950 text-red-400 border-red-800') }}">
                    {{ $servidor->estado }}
                </span>
            </td>
            <!-- Celda de Acciones bien alineada -->
            <td class="p-4 flex gap-2">
                <a href="{{ route('servidores.edit', $servidor->id) }}" class="bg-yellow-600 hover:bg-yellow-500 text-white font-medium py-1 px-2.5 rounded text-xs transition">
                    Editar
                </a>
                <form action="{{ route('servidores.destroy', $servidor->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este servidor?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-500 text-white font-medium py-1 px-2.5 rounded text-xs transition">
                        Eliminar
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</tbody>
            </table>
            </table>
        </div> 

        
        <div class="mt-4">
            {{ $servidores->links() }}
        </div>

    </div> 
</body>
        </div>
    </div>
</body>
</html>