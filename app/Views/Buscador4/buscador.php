<?= $header; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario de Reporte</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-5">
      <h2 class="mb-4">Formulario de Reporte</h2>

      <form id="formReporte" action="<?= base_url('/reporte/generar'); ?>" method="POST">
        
        <!-- Campo de título -->
        <div class="mb-3">
          <label for="titulo" class="form-label">Título de Reporte:</label>
          <input type="text" id="titulo" name="titulo" class="form-control" minlength="10" maxlength="200" required>
        </div>

        <!-- Checklist de género -->
        <div class="mb-3">
          <label class="form-label">Seleccione Género:</label>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="Female" name="genero[]" value="Female">
            <label class="form-check-label" for="Female">Masculino</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="Male" name="genero[]" value="Male">
            <label class="form-check-label" for="Male">Femenino</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="na" name="genero[]" value="N/A">
            <label class="form-check-label" for="na">N/A</label>
          </div>
        </div>

        <!-- Cantidad de registros -->
        <div class="mb-3">
          <label for="registros" class="form-label">Cantidad de registros para el PDF:</label>
          <select id="registros" name="registros" class="form-select" required>
            <option value="">Seleccione...</option>
            <option value="10">10</option>
            <option value="20">20</option>
            <option value="50">50</option>
            <option value="100">100</option>
            <option value="150">150</option>
            <option value="200">200</option>
          </select>
        </div>

        <!-- Botón enviar -->
        <button type="submit" class="btn btn-primary">Generar Reporte</button>
      </form>
    </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
