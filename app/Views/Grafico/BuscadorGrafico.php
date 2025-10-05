<?= $header; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reportes Personalizados</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>
  <div class="container mt-4">

    <!-- Fila con dos columnas: checkboxes y botón -->
    <div class="row mb-3 align-items-end">
      <!-- Columna de checkboxes -->
      <div class="col-md-8">
        <label class="form-label d-block">Seleccione Género:</label>
        <div id="container-generos" class="d-flex gap-4 flex-wrap">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="Female" name="genero[]" value="ABC Studios">
            <label class="form-check-label" for="Female">ABC Studios</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="Male" name="genero[]" value="Dark Horse Comics">
            <label class="form-check-label" for="Male">Dark Horse Comics</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="Male" name="genero[]" value="George Lucas">
            <label class="form-check-label" for="Male">George Lucas</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="na" name="genero[]" value="Wildstorm">
            <label class="form-check-label" for="na">Wildstorm</label>
          </div>

           <div class="form-check">
            <input class="form-check-input" type="checkbox" id="na" name="genero[]" value="N/A">
            <label class="form-check-label" for="na">N/A</label>
          </div>
        </div>
      </div>

      <!-- Columna del botón -->
      <div class="col-md-4 d-flex justify-content-start mt-2 mt-md-0">
        <button class="btn btn-outline-primary" id="obtener-datos" type="button">Obtener Datos</button>
      </div>
    </div>

    <!-- Canvas para la gráfica -->
    <canvas id="lienzo" class="mb-4"></canvas>

  </div>

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    const lienzo = document.getElementById("lienzo");
    const btnDatos = document.getElementById("obtener-datos");
    let grafico = null;


    function renderGrapic() {
      grafico = new Chart(lienzo, {
        type: 'bar',
        data: {
          labels: [],
          datasets: [{
            label: 'Popularidad de Superhéroes',
            data: []
          }]
        }
      });
    }

   btnDatos.addEventListener("click", async () => {
  try {
    const checkboxes = document.querySelectorAll('input[name="genero[]"]:checked');
    const seleccionados = Array.from(checkboxes).map(cb => cb.nextElementSibling.textContent.trim());

    if (seleccionados.length === 0) {
      alert("Seleccione al menos un publisher");
      return;
    }

    const response = await fetch('<?=base_url()?>api/getdatainforme3', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ publishers: seleccionados })
    });

    if (!response.ok) throw new Error('No se pudo conectar al servidor');

    const data = await response.json();
    console.log(data);

  
    if (data.success) {
      grafico.data.labels = data.resumen.map(row => row.publisher_name);
      grafico.data.datasets[0].data = data.resumen.map(row => row.total);
      grafico.data.datasets[0].label = data.message;
      grafico.update();
    }

  } catch (error) {
    console.error(error);
  }
});


    // Inicializar la gráfica
    renderGrapic();
  </script>

</body>
</html>
