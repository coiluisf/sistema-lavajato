<?php

namespace App\Http\Controllers;

use App\Http\Requests\Settings\UpdateAparenciaRequest;
use App\Http\Requests\Settings\UpdateConfiguracaoRequest;
use App\Http\Requests\Settings\UpdateEstabelecimentoRequest;
use App\Http\Requests\Settings\UpdateHorariosRequest;
use App\Http\Requests\Settings\UpdateRecibosRequest;
use App\Models\ConfiguracaoRecibo;
use App\Models\ConfiguracaoSistema;
use App\Models\Estabelecimento;
use App\Models\HorarioFuncionamento;
use App\Services\EstabelecimentoService;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function __construct(private EstabelecimentoService $estabelecimentoService)
    {
    }

    public function index()
    {
        $estabelecimento = $this->estabelecimentoService->obter();
        if (! $estabelecimento) {
            abort(500, 'Estabelecimento principal não encontrado. Execute: php artisan migrate:fresh --seed');
        }

        $horarios = HorarioFuncionamento::orderBy('dia_semana')->get();
        $recibos = ConfiguracaoRecibo::where('chave', 'principal')->first();
        $configuracao = ConfiguracaoSistema::where('chave', 'principal')->first();

        if (! $recibos || ! $configuracao || $horarios->isEmpty()) {
            abort(500, 'Configurações incompletas. Execute: php artisan migrate:fresh --seed');
        }

        return view('settings.index', compact('estabelecimento', 'horarios', 'recibos', 'configuracao'));
    }

    public function updateEstabelecimento(UpdateEstabelecimentoRequest $request)
    {
        $this->estabelecimentoService->atualizar($request->validated());

        return redirect()->route('settings.index')->with('success', 'Dados gerais atualizados com sucesso.');
    }

    public function updateHorarios(UpdateHorariosRequest $request)
    {
        foreach ($request->input('horarios') as $horarioData) {
            HorarioFuncionamento::updateOrCreate(
                ['dia_semana' => $horarioData['dia_semana']],
                $horarioData
            );
        }

        $this->estabelecimentoService->invalidarCache();

        return redirect()->route('settings.index')->with('success', 'Horários atualizados com sucesso.');
    }

    public function updateAparencia(UpdateAparenciaRequest $request)
    {
        $estabelecimento = $this->estabelecimentoService->obter();
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($estabelecimento->logo_path) {
                Storage::disk('public')->delete($estabelecimento->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('establishment', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($estabelecimento->favicon_path) {
                Storage::disk('public')->delete($estabelecimento->favicon_path);
            }
            $data['favicon_path'] = $request->file('favicon')->store('establishment', 'public');
        }

        $this->estabelecimentoService->atualizar($data);

        return redirect()->route('settings.index')->with('success', 'Aparência atualizada com sucesso.');
    }

    public function updateRecibos(UpdateRecibosRequest $request)
    {
        ConfiguracaoRecibo::where('chave', 'principal')->firstOrFail()->update($request->validated());

        return redirect()->route('settings.index')->with('success', 'Configurações de recibos atualizadas com sucesso.');
    }

    public function updateConfiguracao(UpdateConfiguracaoRequest $request)
    {
        ConfiguracaoSistema::where('chave', 'principal')->firstOrFail()->update($request->validated());

        return redirect()->route('settings.index')->with('success', 'Preferências atualizadas com sucesso.');
    }

    public function deleteLogo()
    {
        $estabelecimento = $this->estabelecimentoService->obter();

        if ($estabelecimento->logo_path) {
            Storage::disk('public')->delete($estabelecimento->logo_path);
            $this->estabelecimentoService->atualizar(['logo_path' => null]);
        }

        return redirect()->route('settings.index')->with('success', 'Logo removido com sucesso.');
    }

    public function deleteFavicon()
    {
        $estabelecimento = $this->estabelecimentoService->obter();

        if ($estabelecimento->favicon_path) {
            Storage::disk('public')->delete($estabelecimento->favicon_path);
            $this->estabelecimentoService->atualizar(['favicon_path' => null]);
        }

        return redirect()->route('settings.index')->with('success', 'Favicon removido com sucesso.');
    }

    private function gerarHorariosVazios(): void
    {
        $diasSemana = HorarioFuncionamento::diasSemana();
        foreach ($diasSemana as $dia => $nome) {
            HorarioFuncionamento::create([
                'dia_semana' => $dia,
                'aberto' => $dia >= 1 && $dia <= 5,
                'abre_as' => $dia >= 1 && $dia <= 5 ? '08:00' : null,
                'fecha_as' => $dia >= 1 && $dia <= 5 ? '18:00' : null,
            ]);
        }
    }
}
