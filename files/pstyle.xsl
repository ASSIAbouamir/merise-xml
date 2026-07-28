<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
<xsl:output method="html" encoding="UTF-8" indent="yes"/>

<xsl:template match="/Base_de_donnees">
  <html>
    <head>
      <title>Candidatures et responsables LPS</title>
      <link rel="stylesheet" href="../style.css"/>
    </head>

    <body>
      <!-- Premium Navbar -->
      <div class="navbar">
        <div class="navbar-brand">
          <img src="logo.png" alt="Logo" class="logo-img" onerror="this.style.display='none'"/>
          <span>LPS Inscriptions</span>
        </div>
        <div class="navbar-links">
          <a href="result.xml">Diplômes Candidats</a>
          <a href="pxml.xml" class="active">Candidatures &amp; Responsables</a>
          <a href="../index.php">Espace Inscription</a>
          <a href="../parametrage.php">Paramétrage</a>
          <a href="lpdiploma.xml">LP &amp; Options</a>
        </div>
      </div>

      <xsl:apply-templates select="DEPATEMENT/LP"/>
      
      <div class="container">
        <!-- Responsables Card -->
        <div class="card-glass" style="margin-bottom: 30px;">
          <h2 style="font-size: 1.5rem; margin-top: 0; margin-bottom: 20px; font-weight: 700; background: linear-gradient(135deg, #ffffff 0%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Informations des responsables de chaque LP</h2>
          
          <div class="table-responsive">
            <table class="table-modern">
              <thead>
                <tr>
                  <th>Nom</th>
                  <th>Prénom</th>
                  <th>Email</th>
                  <th>Rôle</th>
                </tr>
              </thead>
              <tbody>
                <xsl:for-each select="USER">
                  <xsl:variable name="idrole" select="@group"/>
                  <tr>
                    <td><strong><xsl:value-of select="NOM"/></strong></td>
                    <td><xsl:value-of select="PRENOM"/></td>
                    <td><span style="color: var(--text-secondary);"><xsl:value-of select="EMAIL"/></span></td>
                    <td><span class="btn-premium btn-secondary-grad" style="padding: 4px 10px; font-size: 0.75rem; cursor: default; pointer-events: none;"><xsl:value-of select="../ROLE[@IDROLE=$idrole]/@ROLE"/></span></td>
                  </tr>
                </xsl:for-each>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Candidats Card -->
        <div class="card-glass">
          <h2 style="font-size: 1.5rem; margin-top: 0; margin-bottom: 20px; font-weight: 700; background: linear-gradient(135deg, #ffffff 0%, #6366f1 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Informations des Candidats</h2>
          
          <xsl:variable name="nbr" select="count(CONDIDATURE)"/>
          <xsl:variable name="nb" select="CONDIDATURE/DEADLINE"/>
          
          <div style="display: flex; gap: 20px; margin-bottom: 25px;">
            <div class="card-glass" style="flex: 1; margin-bottom: 0; padding: 20px; background: rgba(99, 102, 241, 0.1); border-color: rgba(99, 102, 241, 0.2); text-align: center;">
              <span style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); display: block; margin-bottom: 5px;">Nombre de Candidatures</span>
              <strong style="font-size: 2rem; color: #6366f1;"><xsl:value-of select="$nbr"/></strong>
            </div>
            <div class="card-glass" style="flex: 1; margin-bottom: 0; padding: 20px; background: rgba(168, 85, 247, 0.1); border-color: rgba(168, 85, 247, 0.2); text-align: center;">
              <span style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); display: block; margin-bottom: 5px;">Date Limite (Deadline)</span>
              <strong style="font-size: 1.3rem; color: #a855f7; display: block; margin-top: 8px;"><xsl:value-of select="$nb"/></strong>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table-modern">
              <thead>
                <tr>
                  <th>CIN</th>
                  <th>Nom</th>
                  <th>Prénom</th>
                  <th>Email</th>
                  <th>Date de Naissance</th>
                  <th>Adresse</th>
                  <th>Etat de la Candidature</th>
                </tr>
              </thead>
              <tbody>
                <xsl:for-each select="CANDIDAT">
                  <xsl:sort select="NOM"/>
                  <xsl:variable name="id" select="@IDENTIFIANT"/>
                  <xsl:variable name="idc" select="../CONDIDATURE[@IDENTIFIANT=$id]/STATUS"/>
                  <xsl:variable name="count" select="count(../CONDIDATURE[@IDENTIFIANT=$id])"/>
                  <tr>
                    <td><strong><xsl:value-of select="@CIN"/></strong></td>
                    <td><xsl:value-of select="NOM"/></td>
                    <td><xsl:value-of select="PRENOM"/></td>
                    <td><span style="color: var(--text-secondary);"><xsl:value-of select="EMAIL"/></span></td>
                    <td><xsl:value-of select="DATE_NAIS"/></td>
                    <td><xsl:value-of select="ADRESSE"/></td>
                    <td>
                      <xsl:if test="$count &gt;= 1">
                        <xsl:for-each select="../CONDIDATURE[@IDENTIFIANT = $id]">
                          <xsl:variable name="v" select="STATUS"/>
                          <xsl:variable name="ha" select="@ID_ANN_UNI"/>
                          <div style="margin-bottom: 4px;">
                            <span style="color: var(--text-secondary); font-size: 0.8rem;"><xsl:value-of select="../ANN_UNIV[@ID_ANN_UN = $ha]/ANNEE"/> : </span>
                            <xsl:choose>
                              <xsl:when test="$v='1'">
                                <span class="btn-premium btn-success-grad" style="padding: 2px 6px; font-size: 0.75rem; border-radius: 4px; cursor: default; pointer-events: none;">Admis</span>
                              </xsl:when>
                              <xsl:when test="$v='0'">
                                <span class="btn-premium btn-secondary-grad" style="padding: 2px 6px; font-size: 0.75rem; border-radius: 4px; cursor: default; pointer-events: none;">En cours</span>
                              </xsl:when>
                              <xsl:otherwise>
                                <span style="color: var(--text-secondary); font-size: 0.75rem;">Pas encore traitée</span>
                              </xsl:otherwise>
                            </xsl:choose>
                          </div>
                        </xsl:for-each>
                      </xsl:if>
                    </td>
                  </tr>
                </xsl:for-each>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </body>
  </html>
</xsl:template>

<xsl:template match="LP"></xsl:template>
<xsl:template match="CONDIDATURE"></xsl:template>
<xsl:template match="PARAMETRAGE"></xsl:template>
<xsl:template match="ANN_UNIV"></xsl:template>
<xsl:template match="OPTION"></xsl:template>
<xsl:template match="LP_ANN_UNIV"></xsl:template>
<xsl:template match="ACCEPTE"></xsl:template>
<xsl:template match="PHASE"></xsl:template>
<xsl:template match="PERIODE"></xsl:template>

</xsl:stylesheet>
