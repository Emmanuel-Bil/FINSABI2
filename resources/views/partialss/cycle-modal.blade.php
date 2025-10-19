<div class="modal fade" id="cycleModal" tabindex="-1" role="dialog" aria-labelledby="cycleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title">⚠️ Fin de Cycle</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Le cycle est complet (31 positions). Voulez-vous ouvrir un nouveau cycle ?</p>
                <div class="form-group">
                    <label for="nouvelle_mise_input">Nouvelle mise (optionnel)</label>
                    <input type="number" class="form-control" id="nouvelle_mise_input">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnOuvrirCycle" class="btn btn-success">✅ Oui, ouvrir</button>
                <button type="button" id="btnReporterCycle" class="btn btn-secondary" data-dismiss="modal">⏳ Reporter</button>
            </div>
        </div>
    </div>
</div>
