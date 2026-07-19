<?php

namespace App\Http\Controllers;

use App\Models\Servidor;
use App\Models\DataCenter;
use App\Models\Servicio;
use Illuminate\Http\Request;

class ServidorController extends Controller
{
    public function index()
{
    $servidores = Servidor::with(['dataCenter', 'servicios'])->paginate(5);
    return view('servidores.index', compact('servidores'));
}

    public function create()
    {
        $datacenters = DataCenter::all();
        $servicios = Servicio::all();
        return view('servidores.create', compact('datacenters', 'servicios'));
    }

    public function store(Request $request)
{
    $request->validate([
        'data_center_id' => 'required|exists:data_centers,id',
        'nombre_host' => 'required|string|max:255',
        'direccion_ip' => 'required|ip',
        'sistema_operativo' => 'required|string',
        'estado' => 'required|string',
        'servicios' => 'array'
    ]);

    
    $servidore = Servidor::create($request->all());

    
    if ($request->has('servicios')) {
        $servidore->servicios()->attach($request->servicios);
    }

    
    return redirect()->route('servidores.index')->with('success', 'Servidor creado correctamente.');
}

    public function show(Servidor $servidor)
    {
        return view('servidores.show', compact('servidor'));
    }

    public function edit(Servidor $servidore)
{
    $datacenters = DataCenter::all();
    $servicios = Servicio::all();
    
    
    return view('servidores.edit', [
        'servidor' => $servidore,
        'servidore' => $servidore,
        'datacenters' => $datacenters,
        'servicios' => $servicios
    ]);
}
public function update(Request $request, Servidor $servidore)
{
    $request->validate([
        'data_center_id' => 'required|exists:data_centers,id',
        'nombre_host' => 'required|string|max:255',
        'direccion_ip' => 'required|ip',
        'sistema_operativo' => 'required|string',
        'estado' => 'required|string',
        'servicios' => 'array'
    ]);

    
    $servidore->update($request->all());
    
    
    $servidore->servicios()->sync($request->input('servicios', []));

    return redirect()->route('servidores.index')->with('success', 'Servidor actualizado correctamente.');
}
    public function destroy(Servidor $servidore)
{
    $servidore->delete();
    return redirect()->route('servidores.index')->with('success', 'Servidor eliminado correctamente.');
}
}