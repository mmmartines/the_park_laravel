@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-magic m-0"><i class="fa-solid fa-chart-line me-2"></i> Dashboard de Vendas</h2>
    <button class="btn btn-park-outline px-4 rounded-pill" onclick="exportarPDF()"><i class="fa-solid fa-file-pdf me-2"></i> Exportar PDF</button>
</div>

<!-- Filtro -->
<div class="park-card mb-4 p-4">
    <form action="{{ route('vendas.relatorio') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label text-muted fw-bold">Data Inicial</label>
            <input type="date" name="data_inicial" class="form-control" value="{{ $dataInicial }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label text-muted fw-bold">Data Final</label>
            <input type="date" name="data_final" class="form-control" value="{{ $dataFinal }}" required>
        </div>
        <div class="col-md-4 d-grid">
            <button type="submit" class="btn btn-park-primary rounded-pill"><i class="fa-solid fa-filter me-2"></i> Filtrar Período</button>
        </div>
    </form>
</div>

<!-- Container do PDF -->
<div id="pdf-container">
    <div class="row g-4 mb-4">
        <!-- KPIs -->
        <div class="col-md-6">
            <div class="park-card h-100 text-center" style="background: linear-gradient(135deg, var(--park-sky), #0072ff); color: white;">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-sack-dollar me-2"></i> Faturamento no Período</h5>
                <h2 class="display-5 fw-black m-0">R$ {{ number_format($faturamentoTotal, 2, ',', '.') }}</h2>
            </div>
        </div>
        <div class="col-md-6">
            <div class="park-card h-100 text-center" style="background: linear-gradient(135deg, var(--park-magic), var(--park-primary)); color: white;">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-ticket me-2"></i> Vendas Realizadas</h5>
                <h2 class="display-5 fw-black m-0">{{ $quantidadeVendas }}</h2>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="row g-4">
        <!-- Faturamento Mensal -->
        <div class="col-12">
            <div class="park-card">
                <h5 class="fw-bold text-dark mb-4 text-center">Faturamento ao Longo do Tempo</h5>
                <div style="height: 300px;">
                    <canvas id="graficoFaturamento"></canvas>
                </div>
            </div>
        </div>

        <!-- Brinquedos mais usados -->
        <div class="col-md-6">
            <div class="park-card h-100">
                <h5 class="fw-bold text-dark mb-4 text-center">Top 5 Atrações Mais Visitadas</h5>
                <div style="height: 250px;">
                    <canvas id="graficoBrinquedos"></canvas>
                </div>
            </div>
        </div>

        <!-- Faixa Etária -->
        <div class="col-md-6">
            <div class="park-card h-100">
                <h5 class="fw-bold text-dark mb-4 text-center">Demografia dos Visitantes</h5>
                <div style="height: 250px;">
                    <canvas id="graficoIdades"></canvas>
                </div>
            </div>
        </div>

        <!-- Dias da semana mais movimentados -->
        <div class="col-12 mb-5">
            <div class="park-card">
                <h5 class="fw-bold text-dark mb-4 text-center">Movimento por Dia da Semana</h5>
                <div style="height: 300px;">
                    <canvas id="graficoDias"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- html2pdf -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    // Paleta de Cores The Park
    const cores = ['#FF5A5F', '#00A699', '#FFAA00', '#8A2BE2', '#48C6EF', '#2C3E50'];

    // 1. Gráfico de Faturamento (Linha)
    const ctxFaturamento = document.getElementById('graficoFaturamento').getContext('2d');
    const faturamentoData = @json($mesesFormatados);
    new Chart(ctxFaturamento, {
        type: 'line',
        data: {
            labels: faturamentoData.map(d => d.label),
            datasets: [{
                label: 'Faturamento (R$)',
                data: faturamentoData.map(d => d.total),
                borderColor: '#00A699',
                backgroundColor: 'rgba(0, 166, 153, 0.2)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // 2. Gráfico de Brinquedos (Doughnut)
    const ctxBrinquedos = document.getElementById('graficoBrinquedos').getContext('2d');
    const brinquedosData = @json($topBrinquedos);
    new Chart(ctxBrinquedos, {
        type: 'doughnut',
        data: {
            labels: brinquedosData.map(b => b.nome_brinquedo),
            datasets: [{
                data: brinquedosData.map(b => b.total_usos),
                backgroundColor: cores,
                borderWidth: 0
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '65%' }
    });

    // 3. Gráfico de Demografia (Pie)
    const ctxIdades = document.getElementById('graficoIdades').getContext('2d');
    const idadesData = @json($idadeQuery);
    new Chart(ctxIdades, {
        type: 'pie',
        data: {
            labels: idadesData.map(i => i.faixa_etaria),
            datasets: [{
                data: idadesData.map(i => i.total_visitantes),
                backgroundColor: cores.slice(1).concat(cores[0]),
                borderWidth: 0
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // 4. Gráfico de Movimento por Dia (Barras)
    const ctxDias = document.getElementById('graficoDias').getContext('2d');
    const diasData = @json($diasFormatados);
    new Chart(ctxDias, {
        type: 'bar',
        data: {
            labels: diasData.map(d => d.nome),
            datasets: [{
                label: 'Vendas Realizadas',
                data: diasData.map(d => d.total),
                backgroundColor: '#8A2BE2',
                borderRadius: 8
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Função de Exportação PDF
    function exportarPDF() {
        const elemento = document.getElementById('pdf-container');
        const opcoes = {
            margin:       10,
            filename:     'Relatorio_ThePark_{{ $dataInicial }}_a_{{ $dataFinal }}.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2 },
            jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        // Adiciona uma mensagem de "Aguarde"
        const btn = document.querySelector('button[onclick="exportarPDF()"]');
        const oldText = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Gerando...';
        btn.disabled = true;

        html2pdf().set(opcoes).from(elemento).save().then(() => {
            btn.innerHTML = oldText;
            btn.disabled = false;
        });
    }
</script>
@endsection
