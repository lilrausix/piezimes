<?php
namespace App\Http\Controllers;

use App\Models\Piezime;
use App\Models\Ierice;
use App\Models\PiezimjuVesture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PiezimeController extends Controller
{
    public function index()
    {
        $stats = [
            'backup_skaits' => DB::table('piezimes_backup')->count(),
            'migreto_skaits' => Piezime::count(),
            'vestures_skaits' => PiezimjuVesture::count(),
        ];

        $piezimes = Piezime::with(['ierice', 'vesture.ierice'])
            ->where('ir_dzesta', false)
            ->orderBy('id')
            ->get();

        $ierices = Ierice::all();

        return view('piezimes', compact('piezimes', 'ierices', 'stats'));
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
            $piezime = Piezime::create([
                'lietotajs_id' => 1,
                'ierice_id' => $request->ierice_id,
                'virsraksts' => $request->virsraksts ?: 'Bez virsraksta',
                'teksts' => $request->teksts ?? '',
                'versija' => 1,
            ]);

            PiezimjuVesture::create([
                'piezime_id' => $piezime->id,
                'ierice_id' => $request->ierice_id,
                'vecais_virsraksts' => $piezime->virsraksts,
                'vecais_teksts' => $piezime->teksts,
                'versija' => 1,
            ]);
        });

        return redirect()->back()->with('success', 'Jauna piezīme izveidota!');
    }

    public function update(Request $request, $id)
    {
        $piezime = Piezime::findOrFail($id);

        DB::transaction(function () use ($request, $piezime) {
            $jaunaVersija = $piezime->versija + 1;

            $piezime->update([
                'virsraksts' => $request->virsraksts,
                'teksts' => $request->teksts,
                'ierice_id' => $request->ierice_id,
                'versija' => $jaunaVersija,
                'labosanas_laiks' => now(),
            ]);

            PiezimjuVesture::create([
                'piezime_id' => $piezime->id,
                'ierice_id' => $request->ierice_id,
                'vecais_virsraksts' => $request->virsraksts,
                'vecais_teksts' => $request->teksts,
                'versija' => $jaunaVersija,
                'saglabasanas_laiks' => now(),
            ]);
        });

        return redirect()->back()->with('success', 'Piezīme atjaunināta un jauna versija saglabāta vēsturē!');
    }
}
