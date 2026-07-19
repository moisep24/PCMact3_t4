<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Servidor</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen p-8">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('servidores.index') }}" class="text-blue-400 hover:underline text-sm">← Volver al Panel</a>
            <h1 class="text-3xl font-bold text-white mt-2">🖥️ Registrar Nuevo Servidor</h1>
        </div>

        <form action="{{ route('servidores.store') }}" method="POST" class="bg-gray-800 rounded-xl shadow-xl p-6 border border-gray-700 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Nombre del Host (Hostname)</label>
                <input type="text" name="nombre_host" placeholder="ej. web-server-01" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Dirección IP</label>
                <input type="text" name="direccion_ip" placeholder="ej. 192.168.1.50" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-blue-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Sistema Operativo</label>
                    <select name="sistema_operativo" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-blue-500">
                        <option value="Ubuntu Server 24.04">Ubuntu Server 24.04</option>
                        <option value="Debian 12">Debian 12</option>
                        <option value="CentOS Stream 9">CentOS Stream 9</option>
                        <option value="Windows Server 2025">Windows Server 2025</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Estado</label>
                    <select name="estado" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-blue-500">
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                        <option value="Mantenimiento">Mantenimiento</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Asignar Data Center (Relación 1 a N)</label>
                <select name="data_center_id" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-blue-500">
                    <option value="" disabled selected>Selecciona un Data Center</option>
                    @foreach($datacenters as $dc)
                        <option value="{{ $dc->id }}">{{ $dc->nombre }} ({{ $dc->ubicacion }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Servicios a Habilitar (Relación M a N)</label>
                <div class="grid grid-cols-2 gap-2 bg-gray-900/50 p-3 rounded-lg border border-gray-700">
                    @foreach($servicios as $servicio)
                        <label class="flex items-center space-x-2 text-sm text-gray-300 cursor-pointer hover:text-white">
                            <input type="checkbox" name="servicios[]" value="{{ $servicio->id }}" class="rounded bg-gray-700 border-gray-600 text-blue-500 focus:ring-0">
                            <span>{{ $servicio->nombre }} (Puerto: {{ $servicio->puerto }})</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold py-2 rounded-lg transition shadow-md mt-4">
                💾 Guardar Servidor
            </button>
        </form>
    </div>
</body>
</html>