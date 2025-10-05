<?= $header; ?>

<div class="mt-3">
  <button id="orden-asc" class="btn btn-outline-success">Menor a Mayor</button>
  <button id="orden-desc" class="btn btn-outline-warning">Mayor a Menor</button>
</div>

<canvas id="lienzo"></canvas>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const lienzo = document.getElementById("lienzo");
const btnAsc = document.getElementById("orden-asc");
const btnDesc = document.getElementById("orden-desc");
let grafico = null;
let chartData = []; 

async function cargarDatos() {
  try {
    const response = await fetch('<?= base_url() ?>api/getPromedioPeso'); // API que consulta la vista
    const data = await response.json();
    chartData = data; 
    actualizarGrafico(chartData);
  } catch (error) {
    console.error(error);
  }
}

function actualizarGrafico(datos) {
  const labels = datos.map(r => r.publisher_name);
  const data = datos.map(r => parseFloat(r.promedio_peso));
  
  if (grafico) grafico.destroy();
  
  grafico = new Chart(lienzo, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: 'Promedio de Peso',
        data: data,
        backgroundColor: 'rgba(54, 162, 235, 0.7)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: { y: { beginAtZero: true } }
    }
  });
}

// Orden descendente
btnDesc.addEventListener('click', () => {
  const sorted = [...chartData].sort((a,b) => b.promedio_peso - a.promedio_peso);
  actualizarGrafico(sorted);
});

// Orden ascendente
btnAsc.addEventListener('click', () => {
  const sorted = [...chartData].sort((a,b) => a.promedio_peso - b.promedio_peso);
  actualizarGrafico(sorted);
});

// Cargar datos al inicio
cargarDatos();
</script>
