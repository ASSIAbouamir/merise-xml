<!-- Edit Modal Overlay -->
<div class="modal-overlay" id="edit_<?php echo $row['IDENTIFIANT']; ?>">
    <div class="modal-premium" style="max-width: 600px;">
        <div class="modal-header">
            <h3 class="modal-title">Modifier le Compte</h3>
            <button type="button" class="modal-close" onclick="closeModal('edit_<?php echo $row['IDENTIFIANT']; ?>')">&times;</button>
        </div>
        <form method="POST" action="edit.php">
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto; padding-right: 10px;">
                <div class="form-group">
                    <label class="form-label">Identifiant :</label>
                    <input type="text" class="form-control-premium" name="IDENTIFIANT" value="<?php echo $row['IDENTIFIANT']; ?>" readonly style="background: rgba(255,255,255,0.02); color: var(--text-secondary);">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">CIN (Non modifiable) :</label>
                        <input type="text" class="form-control-premium" name="CIN" value="<?php echo $row['CIN']; ?>" readonly style="background: rgba(255,255,255,0.02); color: var(--text-secondary);">
                    </div>
                    <div class="form-group">
                        <label class="form-label">CNE (Non modifiable) :</label>
                        <input type="text" class="form-control-premium" name="CNE" value="<?php echo $row['CNE']; ?>" readonly style="background: rgba(255,255,255,0.02); color: var(--text-secondary);">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Apogée (Non modifiable) :</label>
                        <input type="text" class="form-control-premium" name="APOGEE" value="<?php echo $row['APOGEE']; ?>" readonly style="background: rgba(255,255,255,0.02); color: var(--text-secondary);">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Langue Préférée :</label>
                        <select class="form-control-premium" name="IDLANG" required>
                            <option value="">-- Sélectionner --</option>
                            <?php
                            if (isset($file) && isset($file->LANGUE)) {
                                foreach ($file->LANGUE as $lang) {
                                    $selected = ((string)$row['IDLANG'] === (string)$lang['IDLANG']) ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($lang['IDLANG']) . '" ' . $selected . '>' . htmlspecialchars(strtoupper($lang['codL'])) . '</option>';
                                }
                            } else {
                                echo '<option value="96" ' . (((string)$row['IDLANG'] === '96') ? 'selected' : '') . '>FR</option>';
                                echo '<option value="97" ' . (((string)$row['IDLANG'] === '97') ? 'selected' : '') . '>EN</option>';
                                echo '<option value="98" ' . (((string)$row['IDLANG'] === '98') ? 'selected' : '') . '>AR</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Nom :</label>
                        <input type="text" class="form-control-premium" name="NOM" value="<?php echo htmlspecialchars($row->NOM); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prénom :</label>
                        <input type="text" class="form-control-premium" name="PRENOM" value="<?php echo htmlspecialchars($row->PRENOM); ?>" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Email :</label>
                        <input type="email" class="form-control-premium" name="EMAIL" value="<?php echo htmlspecialchars($row->EMAIL); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mot de Passe :</label>
                        <input type="password" class="form-control-premium" name="MDP" value="<?php echo htmlspecialchars($row->MDP); ?>" required minlength="5" maxlength="8">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Date de Naissance :</label>
                        <input type="date" class="form-control-premium" name="DATE_NAIS" value="<?php echo htmlspecialchars($row->DATE_NAIS); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Téléphone :</label>
                        <input type="tel" class="form-control-premium" name="NUM_TELE" value="<?php echo htmlspecialchars($row->NUM_TELE); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Adresse / Ville :</label>
                    <input type="text" class="form-control-premium" name="ADRESSE" value="<?php echo htmlspecialchars($row->ADRESSE); ?>">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-premium" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border);" onclick="closeModal('edit_<?php echo $row['IDENTIFIANT']; ?>')">Annuler</button>
                <button type="submit" name="edit" class="btn-premium btn-success-grad">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal Overlay -->
<div class="modal-overlay" id="delete_<?php echo $row['IDENTIFIANT']; ?>">
    <div class="modal-premium">
        <div class="modal-header">
            <h3 class="modal-title">Supprimer le Compte</h3>
            <button type="button" class="modal-close" onclick="closeModal('delete_<?php echo $row['IDENTIFIANT']; ?>')">&times;</button>
        </div>
        <div class="modal-body">
            <p style="text-align: center; color: var(--text-secondary); margin-bottom: 20px; font-size: 1.1rem;">
                Êtes-vous sûr de vouloir supprimer le candidat
            </p>
            <h2 style="text-align: center; background: linear-gradient(to right, #ef4444, #f87171); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; font-size: 1.8rem; margin: 0 0 20px 0;">
                <?php echo htmlspecialchars($row->PRENOM . ' ' . $row->NOM); ?>
            </h2>
            <p style="text-align: center; color: #ef4444; font-size: 0.85rem; margin-top: 10px;">
                ⚠️ Attention : Cela supprimera également en cascade ses candidatures et diplômes associés.
            </p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-premium" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border);" onclick="closeModal('delete_<?php echo $row['IDENTIFIANT']; ?>')">Annuler</button>
            <a href="delete.php?IDENTIFIANT=<?php echo $row['IDENTIFIANT']; ?>" class="btn-premium btn-danger-grad">Confirmer la suppression</a>
        </div>
    </div>
</div>