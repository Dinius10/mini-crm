<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h3 class="card-title mb-3">Iniciar sesión</h3>
        <form id="loginForm">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-primary w-100">Entrar</button>
        </form>
        <div id="loginMsg" class="mt-3"></div>
      </div>
    </div>
  </div>
</div>

<script>
$(function(){
  $('#loginForm').on('submit', function(e){
    e.preventDefault();
    $.post('<?= BASE_PATH ?>auth/login', $(this).serialize(), function(resp){
      if(resp.ok){
        window.location = resp.redirect;
      } else {
        $('#loginMsg').html('<div class="alert alert-danger">'+resp.message+'</div>');
      }
    }, 'json');
  });
});
</script>
