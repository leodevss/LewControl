<?php

namespace App\Http\Controllers;

use App\Models\Viagem;
use App\Models\Rota;
use App\Models\Equipe;
use App\Models\OrdemServico;
use App\Models\Configuracao;
use App\Models\TipoServico;
use Illuminate\Http\Request;

class ViagemController extends Controller
{
    public function index()
    {
        $viagens = Viagem::with(['rota', 'equipe', 'equipe2'])
            ->withCount('ordensServico')
            ->orderBy('data_viagem', 'desc')
            ->paginate(15);

        return view('viagens.index', compact('viagens'));
    }

    public function create()
    {
        $rotas = Rota::orderBy('nome')->get();
        $equipes = Equipe::where('ativa', true)->withCount('membros')->orderBy('nome')->get();
        return view('viagens.create', compact('rotas', 'equipes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rota_id'        => 'required|exists:rotas,id',
            'data_viagem'    => 'required|date',
            'horario_saida'  => 'nullable|date_format:H:i',
            'equipe_id'      => 'required|exists:equipes,id',
            'equipe2_id'     => 'nullable|exists:equipes,id|different:equipe_id',
            'materiais'      => 'nullable|string',
            'observacoes'    => 'nullable|string',
        ]);

        $viagem = Viagem::create($request->only(['rota_id', 'data_viagem', 'horario_saida', 'equipe_id', 'equipe2_id', 'materiais', 'observacoes']));

        return redirect()->route('viagens.planejar', $viagem->id)
            ->with('success', 'Viagem criada! Agora selecione as OS e distribua entre as equipes.');
    }

    public function planejar(Viagem $viagem)
    {
        $viagem->load(['equipe.membros', 'equipe2.membros', 'rota']);

        $rotaId = $viagem->rota_id;

        $osDisponiveis = OrdemServico::whereHas('empenho.cliente', function ($q) use ($rotaId) {
                $q->where('rota_id', $rotaId);
            })
            ->where('status', 'pendente')
            ->where(function($q) use ($viagem) {
                $q->whereNull('viagem_id')
                  ->orWhere('viagem_id', $viagem->id);
            })
            ->with(['empenho.cliente', 'tipoServico.materiais'])
            ->orderByRaw("FIELD(prioridade, 'alta', 'normal', 'baixa')")
            ->orderBy('created_at')
            ->get();

        // Tempos configurados
        $tempos = [
            'simples' => (int) Configuracao::get('tempo_simples', 60),
            'medio' => (int) Configuracao::get('tempo_medio', 120),
            'complexo' => (int) Configuracao::get('tempo_complexo', 240),
        ];

        return view('viagens.planejar', compact('viagem', 'osDisponiveis', 'tempos'));
    }

    public function updatePlanejamento(Request $request, Viagem $viagem)
    {
        $request->validate([
            'os_ids'            => 'nullable|array',
            'os_ids.*'          => 'exists:ordem_servicos,id',
            'materiais_extras'  => 'nullable|array',
            'materiais_extras.*' => 'string|max:255',
        ]);

        // 1. Reset: remove OS e equipe_id desta viagem
        OrdemServico::where('viagem_id', $viagem->id)->update(['viagem_id' => null, 'equipe_id' => null]);

        $osIds = $request->input('os_ids', []);

        // Salvar materiais extras (manuais) sempre, mesmo sem OS
        $extras = array_filter(array_map('trim', $request->input('materiais_extras', [])));
        $materiaisTexto = implode("\n", $extras);

        if (empty($osIds)) {
            $viagem->update(['materiais' => $materiaisTexto]);
            return redirect()->route('viagens.index')
                ->with('success', 'Planejamento limpo (nenhuma OS selecionada).');
        }

        // 2. Atribui as OS selecionadas à viagem
        OrdemServico::whereIn('id', $osIds)->update(['viagem_id' => $viagem->id]);

        // 3. Se tem 2 equipes, distribui automaticamente
        if ($viagem->equipe_id && $viagem->equipe2_id) {
            $this->distribuirEntreEquipes($viagem, $osIds);
        } elseif ($viagem->equipe_id) {
            OrdemServico::whereIn('id', $osIds)->update(['equipe_id' => $viagem->equipe_id]);
        }

        // 4. Auto-agrega materiais dos tipos de serviço + extras manuais
        $materiaisAuto = $this->agregarMateriais($osIds);
        $partes = array_filter([$materiaisAuto, $materiaisTexto]);
        $viagem->update(['materiais' => implode("\n", $partes)]);

        return redirect()->route('viagens.index')
            ->with('success', 'Planejamento atualizado! OS distribuídas e materiais agregados.');
    }

    /**
     * Distribui OS entre 2 equipes balanceando horas e agrupando por cidade.
     */
    private function distribuirEntreEquipes(Viagem $viagem, array $osIds)
    {
        $ordens = OrdemServico::whereIn('id', $osIds)
            ->with('empenho.cliente')
            ->get();

        // Agrupa por cidade
        $porCidade = $ordens->groupBy(fn($os) => $os->empenho->cliente->cidade ?? 'Sem cidade');

        // Ordena cidades por tempo total (maior primeiro para melhor balanceamento)
        $cidades = $porCidade->map(function ($grupo) {
            return [
                'os' => $grupo,
                'tempo' => $grupo->sum(fn($os) => $os->tempoEstimado()),
            ];
        })->sortByDesc('tempo');

        $tempoEquipe1 = 0;
        $tempoEquipe2 = 0;
        $osEquipe1 = [];
        $osEquipe2 = [];

        // Distribuição: atribui cidades inteiras para manter agrupamento geográfico
        foreach ($cidades as $dadosCidade) {
            if ($tempoEquipe1 <= $tempoEquipe2) {
                $tempoEquipe1 += $dadosCidade['tempo'];
                foreach ($dadosCidade['os'] as $os) {
                    $osEquipe1[] = $os->id;
                }
            } else {
                $tempoEquipe2 += $dadosCidade['tempo'];
                foreach ($dadosCidade['os'] as $os) {
                    $osEquipe2[] = $os->id;
                }
            }
        }

        if (!empty($osEquipe1)) {
            OrdemServico::whereIn('id', $osEquipe1)->update(['equipe_id' => $viagem->equipe_id]);
        }
        if (!empty($osEquipe2)) {
            OrdemServico::whereIn('id', $osEquipe2)->update(['equipe_id' => $viagem->equipe2_id]);
        }
    }

    /**
     * Agrega materiais dos tipos de serviço das OS selecionadas.
     */
    private function agregarMateriais(array $osIds): string
    {
        $ordens = OrdemServico::whereIn('id', $osIds)
            ->whereNotNull('tipo_servico_id')
            ->with('tipoServico.materiais')
            ->get();

        $materiaisAgregados = [];

        foreach ($ordens as $os) {
            if (!$os->tipoServico) continue;

            foreach ($os->tipoServico->materiais as $mat) {
                $key = $mat->id;
                if (!isset($materiaisAgregados[$key])) {
                    $materiaisAgregados[$key] = [
                        'nome'       => $mat->nome,
                        'unidade'    => $mat->unidade,
                        'quantidade' => 0,
                    ];
                }
                $materiaisAgregados[$key]['quantidade'] += $mat->pivot->quantidade;
            }
        }

        if (empty($materiaisAgregados)) {
            return '';
        }

        $linhas = [];
        foreach ($materiaisAgregados as $mat) {
            $qty = $mat['quantidade'];
            $qtyFormatted = ($qty == intval($qty)) ? intval($qty) : number_format($qty, 2, ',', '.');
            $linhas[] = "{$mat['nome']} — {$qtyFormatted} {$mat['unidade']}";
        }

        return implode("\n", $linhas);
    }

    /**
     * Gerar PDF do relatório da viagem.
     */
    public function gerarPDF(Viagem $viagem)
    {
        $viagem->load(['rota', 'equipe.membros', 'equipe2.membros', 'ordensServico.empenho.cliente', 'ordensServico.tipoServico']);

        $tempos = [
            'simples' => (int) Configuracao::get('tempo_simples', 60),
            'medio' => (int) Configuracao::get('tempo_medio', 120),
            'complexo' => (int) Configuracao::get('tempo_complexo', 240),
        ];

        // Agrupa OS por equipe
        $osPorEquipe = [];
        if ($viagem->equipe) {
            $osPorEquipe[$viagem->equipe->id] = [
                'equipe' => $viagem->equipe,
                'ordens' => $viagem->ordensServico->where('equipe_id', $viagem->equipe_id)->values(),
            ];
        }
        if ($viagem->equipe2) {
            $osPorEquipe[$viagem->equipe2->id] = [
                'equipe' => $viagem->equipe2,
                'ordens' => $viagem->ordensServico->where('equipe_id', $viagem->equipe2_id)->values(),
            ];
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('viagens.pdf', compact('viagem', 'osPorEquipe', 'tempos'));
        $pdf->setPaper('a4', 'portrait');

        $nomeArquivo = 'viagem_' . $viagem->id . '_' . $viagem->data_viagem . '.pdf';
        return $pdf->download($nomeArquivo);
    }
}
