<!-- Add New Modal Overlay -->
<div class="modal-overlay" id="addnew">
    <div class="modal-premium" style="max-width: 600px;">
        <div class="modal-header">
            <h3 class="modal-title">Nouveau Candidat</h3>
            <button type="button" class="modal-close" onclick="closeModal('addnew')">&times;</button>
        </div>
        <form method="POST" action="add.php">
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto; padding-right: 10px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">CIN :</label>
                        <input type="text" class="form-control-premium" name="CIN" required placeholder="ex: HH305281">
                    </div>
                    <div class="form-group">
                        <label class="form-label">CNE :</label>
                        <input type="text" class="form-control-premium" name="CNE" required placeholder="ex: K149043152">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Numéro d'Apogée :</label>
                        <input type="number" class="form-control-premium" name="APOGEE" required placeholder="ex: 21940">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Langue Préférée :</label>
                        <select class="form-control-premium" name="IDLANG" required>
                            <option value="">-- Sélectionner --</option>
                            <?php
                            if (isset($file) && isset($file->LANGUE)) {
                                foreach ($file->LANGUE as $lang) {
                                    echo '<option value="' . htmlspecialchars($lang['IDLANG']) . '">' . htmlspecialchars(strtoupper($lang['codL'])) . '</option>';
                                }
                            } else {
                                echo '<option value="96">FR</option>';
                                echo '<option value="97">EN</option>';
                                echo '<option value="98">AR</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Nom :</label>
                        <input type="text" class="form-control-premium" name="NOM" required placeholder="ex: BOUAMIR">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prénom :</label>
                        <input type="text" class="form-control-premium" name="PRENOM" required placeholder="ex: ASSIA">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Email :</label>
                        <input type="email" class="form-control-premium" name="EMAIL" required placeholder="ex: bouamir.assia@gmail.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mot de passe :</label>
                        <input type="password" class="form-control-premium" name="MDP" required placeholder="Min. 5, Max. 8 caractères" minlength="5" maxlength="8">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Date de Naissance :</label>
                        <input type="date" class="form-control-premium" name="DATE_NAIS" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Téléphone :</label>
                        <input type="tel" class="form-control-premium" name="NUM_TELE" placeholder="ex: 0612345678">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Adresse / Ville :</label>
                    <input type="text" class="form-control-premium" name="ADRESSE" placeholder="ex: Safi, Quartier Biada">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-premium" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border);" onclick="closeModal('addnew')">Annuler</button>
                <button type="submit" name="add" class="btn-premium btn-primary-grad">Enregistrer</button>
            </div>
        </form>
    </div>
</div>