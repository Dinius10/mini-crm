<div class="row">
  <div class="col-12 d-flex justify-content-between align-items-center mb-3">
    <h2>Hola, <?= htmlspecialchars($user['name']) ?></h2>
    <small class="text-muted">Rol: <?= htmlspecialchars($user['role']) ?></small>
  </div>
</div>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card p-3 shadow-sm">
      <h5>Total leads</h5>
      <h2 id="totalLeads"><?= $totalLeads ?></h2>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 shadow-sm">
      <h5>Leads nuevos</h5>
      <h2 id="newLeads"><?= $newLeads ?></h2>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 shadow-sm">
      <h5>Acciones</h5>
      <a class="btn btn-sm btn-primary" href="<?= BASE_PATH ?>users/index">Usuarios</a>
      <a class="btn btn-sm btn-secondary" href="<?= BASE_PATH ?>leads/index">Leads</a>
    </div>
  </div>
</div>

<script>
$(function(){
  $.getJSON('<?= BASE_PATH ?>dashboard/statsAjax', function(resp){
    if(resp.ok){
      $('#totalLeads').text(resp.counts.total);
      $('#newLeads').text(resp.counts.new);
    }
  });
});
</script>
