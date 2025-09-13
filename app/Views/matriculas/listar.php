<?= $header; ?>

<div class="container mt-4">
  <h4 class="mb-3">Listado de Matrículas</h4>

  <a href="<?= base_url('matriculas/crear'); ?>" class="btn btn-primary mb-3">+ Nueva Matrícula</a>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Alumno</th>
        <th>Apoderado</th>
        <th>Grupo</th>
        <th>Año Escolar</th>
        <th>Turno</th>
        <th>Estado</th>
        <th>QR</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($matriculas)): ?>
        <?php foreach ($matriculas as $i => $m): ?>
          <tr>
            <td><?= $i + 1; ?></td>
            <td><?= esc($m['alumno']); ?></td>
            <td><?= esc($m['apoderado']); ?></td>
            <td><?= esc($m['grupo']); ?></td>
            <td><?= esc($m['anio_escolar']); ?></td>
            <td><?= esc($m['turno']); ?></td>
            <td><?= esc($m['estado']); ?></td>
            <td class="text-center">
              <?php if (!empty($m['codigo_qr'])): ?>
                <img src="<?= base_url($m['codigo_qr']); ?>" 
                     alt="QR" 
                     class="img-thumbnail img-fluid" 
                     style="max-width:100px;">
              <?php else: ?>
                <span class="badge bg-danger">Sin QR</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <a href="<?= base_url('matriculas/editar/' . $m['idmatricula']); ?>" class="btn btn-sm btn-warning">Editar</a>
              <a href="<?= base_url('matriculas/borrar/' . $m['idmatricula']); ?>" onclick="return confirm('¿Seguro de eliminar?')" class="btn btn-sm btn-danger">Eliminar</a>
              <a href="<?= base_url('matriculas/carnet/' . $m['idmatricula']); ?>" class="btn btn-sm btn-success">Carnet</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="9" class="text-center">No hay matrículas registradas.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?= $footer; ?>
