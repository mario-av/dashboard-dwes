@extends('layout.app')

@section('content')

<style>
    #techChart {
      max-height: 400px ; 
      width: 100% ; 
    }
  </style>

 @php
    $chartData = [
      [ "name" => "Python", "percentage" => 85 ],
      [ "name" => "Java", "percentage" => 75 ],
      [ "name" => "JavaScript", "percentage" => 90 ],
      [ "name" => "PHP", "percentage" => 80 ],
      [ "name" => "SQL", "percentage" => 95 ],
      [ "name" => "Docker", "percentage" => 70 ],
      [ "name" => "Linux", "percentage" => 88 ],
      [ "name" => "Git", "percentage" => 98 ],
      [ "name" => "AWS/Azure", "percentage" => 60 ],
      [ "name" => "Laravel/Symfony", "percentage" => 78 ]
    ];

    $tableData = [
      [ "name" => "Python", "category" => "Lenguaje Backend", "relevance" => 85, "notes" => "Muy popular para scripting, backend (Django/Flask), datos y IA." ],
      [ "name" => "Java", "category" => "Lenguaje Backend", "relevance" => 75, "notes" => "Fuerte en entorno empresarial, Android nativo, Spring Boot." ],
      [ "name" => "JavaScript", "category" => "Lenguaje Fullstack", "relevance" => 90, "notes" => "Esencial para frontend (React/Angular/Vue) y backend (Node.js)." ],
      [ "name" => "PHP", "category" => "Lenguaje Backend", "relevance" => 80, "notes" => "Muy usado en web, base de Laravel y Symfony, WordPress." ],
      [ "name" => "C#", "category" => "Lenguaje Backend", "relevance" => 65, "notes" => "Plataforma .NET, desarrollo Windows, videojuegos (Unity)." ],
      [ "name" => "SQL", "category" => "Bases de Datos", "relevance" => 95, "notes" => "Fundamental para interactuar con bases de datos relacionales." ],
      [ "name" => "HTML/CSS", "category" => "Frontend", "relevance" => 99, "notes" => "Base de toda interfaz web. Indispensable." ],
      [ "name" => "React", "category" => "Framework Frontend", "relevance" => 80, "notes" => "Librería líder para interfaces de usuario interactivas." ],
      [ "name" => "Angular", "category" => "Framework Frontend", "relevance" => 70, "notes" => "Framework completo de Google, popular en empresas grandes." ],
      [ "name" => "Vue.js", "category" => "Framework Frontend", "relevance" => 60, "notes" => "Alternativa progresiva, fácil de aprender." ],
      [ "name" => "Node.js (Express)", "category" => "Framework Backend", "relevance" => 75, "notes" => "Permite usar JavaScript en el backend, muy popular." ],
      [ "name" => "Laravel", "category" => "Framework Backend", "relevance" => 85, "notes" => "Framework PHP muy popular y productivo." ],
      [ "name" => "Symfony", "category" => "Framework Backend", "relevance" => 70, "notes" => "Framework PHP robusto, base de muchos otros (incluido Laravel)." ],
      [ "name" => "Spring Boot", "category" => "Framework Backend", "relevance" => 65, "notes" => "Framework Java líder para microservicios y aplicaciones empresariales." ],
      [ "name" => ".NET Core/ASP.NET", "category" => "Framework Backend", "relevance" => 60, "notes" => "Plataforma de Microsoft para C#." ],
      [ "name" => "MySQL", "category" => "Base de Datos Relacional", "relevance" => 85, "notes" => "Muy común en desarrollo web con PHP/Python." ],
      [ "name" => "PostgreSQL", "category" => "Base de Datos Relacional", "relevance" => 75, "notes" => "Alternativa potente y de código abierto a MySQL." ],
      [ "name" => "MongoDB", "category" => "Base de Datos NoSQL", "relevance" => 60, "notes" => "Popular para esquemas flexibles, común con Node.js." ],
      [ "name" => "SQL Server", "category" => "Base de Datos Relacional", "relevance" => 55, "notes" => "Solución de Microsoft, común en entornos .NET." ],
      [ "name" => "Linux (Ubuntu/Debian)", "category" => "Sistema Operativo Servidor", "relevance" => 88, "notes" => "Estándar de facto para servidores web y contenedores." ],
      [ "name" => "Windows Server", "category" => "Sistema Operativo Servidor", "relevance" => 50, "notes" => "Necesario en entornos empresariales de Microsoft." ],
      [ "name" => "Docker", "category" => "Contenedores", "relevance" => 70, "notes" => "Fundamental para empaquetar y desplegar aplicaciones." ],
      [ "name" => "Kubernetes", "category" => "Orquestación", "relevance" => 45, "notes" => "Para gestionar contenedores a gran escala (más avanzado)." ],
      [ "name" => "Git", "category" => "Control de Versiones", "relevance" => 98, "notes" => "Esencial para cualquier desarrollador/administrador." ],
      [ "name" => "AWS", "category" => "Cloud", "relevance" => 65, "notes" => "Proveedor líder, muchos servicios (EC2, S3, RDS...)." ],
      [ "name" => "Azure", "category" => "Cloud", "relevance" => 60, "notes" => "Plataforma de Microsoft, fuerte integración con .NET." ],
      [ "name" => "Google Cloud", "category" => "Cloud", "relevance" => 50, "notes" => "Alternativa fuerte, popular para datos y Kubernetes (GKE)." ],
      [ "name" => "Jenkins", "category" => "CI/CD", "relevance" => 40, "notes" => "Herramienta popular para automatización de builds y despliegues." ],
      [ "name" => "Ansible", "category" => "Automatización Infra", "relevance" => 55, "notes" => "Para configurar y gestionar servidores (IaC)." ]
    ];
  @endphp

  <div
    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"
  >
    <h1 class="h2">Grafica de Tecnologías (ASIR/DAW)</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
         <button
            type="button"
            class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-1"
          >
            <svg class="bi" aria-hidden="true">
             <use xlink:href="#calendar3"></use>
            </svg>
            Esta Semana
          </button>
    </div>
  </div>

  <canvas
    class="my-4 w-100"
    id="techChart"
    width="900"
    height="380"
  ></canvas>

  <h2>Relevancia de Tecnologías</h2>
  <div class="table-responsive small">
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th scope="col">Tecnología</th>
          <th scope="col">Categoría</th>
          <th scope="col">Relevancia (%)</th>
          <th scope="col">Notas</th>
        </tr>
      </thead>
     <tbody>
         @forelse ($tableData as $item)
          <tr>
            <td>{{ $item['name'] ?? 'N/A' }}</td>
            <td>{{ $item['category'] ?? 'N/A' }}</td>
            <td style="
                @if(isset($item['relevance']) && $item['relevance'] > 75) font-weight: bold; color: green;
                @elseif(isset($item['relevance']) && $item['relevance'] < 40) color: orange;
                @endif
            ">
                {{ isset($item['relevance']) ? $item['relevance'] . '%' : 'N/A' }}
            </td>
            <td>{{ $item['notes'] ?? '-' }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="text-center">No hay datos de tecnologías disponibles.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

@endsection

@push('scripts')
<script>
  (() => {
    'use strict'

    const chartData = {!! json_encode($chartData) !!};

    const ctx = document.getElementById('techChart');

    if (ctx && chartData && chartData.length > 0) {
      const labels = chartData.map(item => item.name);
      const dataValues = chartData.map(item => item.percentage);


      const backgroundColors = [
        'rgba(54, 162, 235, 0.5)', 'rgba(255, 99, 132, 0.5)', 'rgba(75, 192, 192, 0.5)',
        'rgba(255, 206, 86, 0.5)', 'rgba(153, 102, 255, 0.5)', 'rgba(255, 159, 64, 0.5)',
        'rgba(199, 199, 199, 0.5)', 'rgba(83, 102, 255, 0.5)', 'rgba(104, 159, 56, 0.5)',
        'rgba(255, 61, 0, 0.5)'
      ];
      const borderColors = backgroundColors.map(color => color.replace('0.5', '1'));

      try {
          const myChart = new Chart(ctx, {
            type: 'bar', 
            data: {
              labels: labels,
              datasets: [{
                label: '% Relevancia Estimada',
                data: dataValues,
                backgroundColor: backgroundColors.slice(0, dataValues.length),
                borderColor: borderColors.slice(0, dataValues.length),
                borderWidth: 1
              }]
            },
            options: { 
              responsive: true,
              maintainAspectRatio: false,
              scales: { y: { beginAtZero: true, ticks: { callback: value => value + '%' } } },
              plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: context => (context.dataset.label || '') + (context.parsed.y !== null ? ': ' + context.parsed.y + '%' : '') } }
              }
            }
          });
      } catch (error) {
           console.error("Error al crear la gráfica con Chart.js:", error);
           if(ctx) {
               ctx.style.display = 'none';
               const errorDiv = document.createElement('div');
               errorDiv.className = 'alert alert-danger my-4';
               errorDiv.textContent = 'Error al generar la gráfica. Revisa la consola.';
               ctx.parentNode.insertBefore(errorDiv, ctx);
           }
      }

    } else {
      console.warn("Elemento 'techChart' no encontrado o no hay datos para la gráfica.");
       if (ctx) {
          ctx.style.display = 'none';
          const messageDiv = document.createElement('div');
          messageDiv.className = 'alert alert-warning my-4';
          messageDiv.textContent = 'No hay datos disponibles para mostrar en la gráfica.';
          ctx.parentNode.insertBefore(messageDiv, ctx);
      }
    }
  })()
</script>
@endpush