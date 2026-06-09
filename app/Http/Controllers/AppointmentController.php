<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class AppointmentController extends Controller
{
    // Función de seguridad manual para restringir áreas
    private function validarAdmin()
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Acceso denegado: Esta área es exclusiva para el personal de Compufix.');
        }
    }

    // --- MÉTODOS DEL CLIENTE ---

    public function indexClient()
    {
        // Busca solo las citas del usuario logueado
        $citas = Appointment::where('user_id', auth()->id())
                            ->orderBy('scheduled_date', 'asc')
                            ->get();

        return view('citas.cliente-index', compact('citas'));
    }

    public function create()
    {
        return view('citas.crear');
    }

    public function store(Request $request)
    {
        // Validar datos
        $request->validate([
            'type' => 'required|in:preventivo,correctivo',
            'scheduled_date' => 'required|date|after:today',
            'equipment_type' => 'required|string|max:255',
            'equipment_count' => 'required|integer|min:1',
        ]);

        // Guardar en BD
        Appointment::create([
            'user_id' => auth()->id(),
            'type' => $request->type,
            'status' => 'pendiente',
            'equipment_type' => $request->equipment_type,
            'equipment_count' => $request->equipment_count,
            'scheduled_date' => $request->scheduled_date,
        ]);

        return redirect()->route('client.citas')->with('success', '¡Tu cita ha sido agendada con éxito!');
    }

    // --- MÉTODOS DEL ADMINISTRADOR (EQUIPO COMPUFIX) ---

    public function indexAdmin()
    {
        $this->validarAdmin(); 

        // Trae todas las citas con los datos del cliente y técnico
        $citas = Appointment::with(['user', 'technician'])
                            ->orderBy('scheduled_date', 'asc')
                            ->paginate(10);
        
        return view('citas.admin-agenda', compact('citas'));
    }

    public function edit($id)
    {
        $this->validarAdmin(); 

        // Buscamos la cita específica y traemos los datos del cliente
        $cita = Appointment::with('user')->findOrFail($id);
        
        // Traemos a todos los usuarios que son administradores (el equipo de Compufix)
        $tecnicos = User::where('is_admin', true)->get();

        return view('citas.admin-editar', compact('cita', 'tecnicos'));
    }

    public function update(Request $request, $id)
    {
        $this->validarAdmin();
        
        $cita = Appointment::findOrFail($id);

        // Validamos los datos modificados
        $request->validate([
            'type' => 'required|in:preventivo,correctivo',
            'status' => 'required|in:pendiente,confirmada,completada,no_asistio',
            'equipment_type' => 'required|string|max:255',
            'equipment_count' => 'required|integer|min:1',
            'scheduled_date' => 'required|date',
            'technician_id' => 'nullable|exists:users,id', // Verifica que el técnico exista
        ]);

        // Actualizamos la información en la base de datos
        $cita->update([
            'type' => $request->type,
            'status' => $request->status,
            'equipment_type' => $request->equipment_type,
            'equipment_count' => $request->equipment_count,
            'scheduled_date' => $request->scheduled_date,
            'technician_id' => $request->technician_id,
        ]);

        return redirect()->route('admin.agenda')->with('success', '¡El mantenimiento ha sido actualizado y asignado con éxito!');
    }

    public function generatePdf()
    {
        // Agregamos with('technician') para que el PDF sepa el nombre del responsable
        $citas = Appointment::with('technician')
                            ->where('user_id', auth()->id())
                            ->orderBy('scheduled_date', 'asc')
                            ->get();

        $pdf = Pdf::loadView('citas.pdf', compact('citas'));

        return $pdf->download('Mis_Mantenimientos_Compufix.pdf');
    }
}