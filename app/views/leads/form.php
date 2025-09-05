<div class="modal" tabindex="-1" id="leadModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="leadForm">
        <input type="hidden" id="lead_id" name="id" value="">
        <div class="modal-header">
          <h5 class="modal-title">Lead</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" id="name" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" id="phone" name="phone" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Estado</label>
            <select id="status" name="status" class="form-select">
              <option value="new">new</option>
              <option value="contacted">contacted</option>
              <option value="qualified">qualified</option>
              <option value="lost">lost</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Asignado a (ID usuario)</label>
            <input type="number" id="assigned_to" name="assigned_to" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          <button class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>
