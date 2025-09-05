<div class="row">
  <div class="col-12 d-flex justify-content-between align-items-center mb-3">
    <h3>Leads</h3>
    <div>
      <button class="btn btn-sm btn-primary" id="newLeadBtn">Nuevo lead</button>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <table class="table table-striped" id="leadsTable">
      <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Tel</th><th>Estado</th><th>Asignado</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php foreach($leads as $l): ?>
        <tr data-id="<?= $l['id'] ?>">
          <td><?= $l['id'] ?></td>
          <td><?= htmlspecialchars($l['name']) ?></td>
          <td><?= htmlspecialchars($l['email']) ?></td>
          <td><?= htmlspecialchars($l['phone']) ?></td>
          <td><?= htmlspecialchars($l['status']) ?></td>
          <td><?= htmlspecialchars($l['assigned_name'] ?? '') ?></td>
          <td>
            <button class="btn btn-sm btn-secondary editLeadBtn">Editar</button>
            <button class="btn btn-sm btn-danger deleteLeadBtn">Borrar</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/form.php'; ?>

<script>
$(function(){
  $('#newLeadBtn').on('click', function(){
    $('#leadForm')[0].reset();
    $('#lead_id').val('');
    new bootstrap.Modal($('#leadModal')).show();
  });

  $('#leadForm').on('submit', function(e){
    e.preventDefault();
    var id = $('#lead_id').val();
    var url = id ? '<?= BASE_PATH ?>leads/update/' + id : '<?= BASE_PATH ?>leads/store';
    $.post(url, $(this).serialize(), function(resp){
      if(resp.ok) location.reload();
      else alert('Error');
    }, 'json');
  });

  $('.editLeadBtn').on('click', function(){
    var tr = $(this).closest('tr');
    var id = tr.data('id');
    $.getJSON('<?= BASE_PATH ?>leads/get/' + id, function(resp){
      if(resp.ok){
        var l = resp.lead;
        $('#lead_id').val(l.id);
        $('#name').val(l.name);
        $('#email').val(l.email);
        $('#phone').val(l.phone);
        $('#status').val(l.status);
        $('#assigned_to').val(l.assigned_to);
        new bootstrap.Modal($('#leadModal')).show();
      }
    });
  });

  $('.deleteLeadBtn').on('click', function(){
    if(!confirm('Confirmar borrado')) return;
    var tr = $(this).closest('tr');
    var id = tr.data('id');
    $.post('<?= BASE_PATH ?>leads/delete/' + id, {}, function(resp){
      if(resp.ok) location.reload();
      else alert('Error');
    }, 'json');
  });
});
</script>
