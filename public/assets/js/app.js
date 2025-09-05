// Archivo JS global - utilidades y manejo AJAX global
$(function(){
  $(document).ajaxError(function(event, jqxhr, settings, thrownError){
    console.error('AJAX error', jqxhr);
    if(jqxhr.status === 403) alert('Accesso denegado (403)');
  });
});
