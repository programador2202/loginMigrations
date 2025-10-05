<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?= esc($titulo) ?></title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h2 { text-align: center; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #333; padding: 6px; text-align: left; }
    th { background: #eee; }
  </style>
</head>
<body>
  <h2><?= esc($titulo) ?></h2>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Superhero</th>
        <th>Full Name</th>
        <th>Gender</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($heroes)): ?>
        <?php foreach ($heroes as $hero): ?>
          <tr>
            <td><?= esc($hero->id) ?></td>
            <td><?= esc($hero->superhero_name) ?></td>
            <td><?= esc($hero->full_name) ?></td>
            <td><?= esc($hero->gender) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="4" style="text-align:center;">No hay datos</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>
