<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
  <xsl:output method="html" encoding="UTF-8" indent="yes"/>

  <!-- Paramétrage pour chaque type -->
  <xsl:key name="paramKey" match="PARAMETRAGE" use="@ID_PARAM" />

  <!-- Template de correspondance pour la racine -->
  <xsl:template match="/Base_de_donnees">
    <html>
      <head>
        <title>Paramétrage des scores LP</title>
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
            <a href="pxml.xml">Candidatures &amp; Responsables</a>
            <a href="../index.php">Espace Inscription</a>
            <a href="../parametrage.php">Paramétrage</a>
            <a href="lpdiploma.xml">LP &amp; Options</a>
          </div>
        </div>

        <div class="container">
          <h1 class="page-title">Paramétrage de Score par LP</h1>
          <div class="card-glass">
            <!-- Appliquer le template pour chaque LP -->
            <xsl:apply-templates select="DEPATEMENT/LP" />
          </div>
        </div>
      </body>
    </html>
  </xsl:template>

  <!-- Template pour chaque LP -->
  <xsl:template match="LP">
    <div style="margin-bottom: 40px;">
      <h2 style="font-size: 1.4rem; font-weight: 700; margin-top: 0; margin-bottom: 15px; color: #a855f7; border-left: 4px solid #a855f7; padding-left: 10px;">
        Licence Professionnelle : <xsl:value-of select="@LIBELLELP" />
      </h2>
      <div class="table-responsive">
        <table class="table-modern">
          <thead>
            <tr>
              <th>Type de Diplôme</th>
              <th>Option</th>
              <th>Coefficient</th>
              <th>Pourcentage</th>
            </tr>
          </thead>
          <tbody>
            <!-- Appliquer le template pour chaque ACCEPTE correspondant à ce LP -->
            <xsl:apply-templates select="../../ACCEPTE[@IDLP = current()/@IDLP]" />
          </tbody>
        </table>
      </div>
    </div>
  </xsl:template>

  <!-- Template pour chaque ACCEPTE -->
  <xsl:template match="ACCEPTE">
    <tr>
      <!-- Récupérer les informations du type -->
      <xsl:variable name="typeInfo" select="//TYPEDIPL[@ID_TYPEDP=current()/@ID_TYPEDP]" />
      <td><strong><xsl:value-of select="$typeInfo/LIBELLE" /></strong></td>
      <td><xsl:value-of select="$typeInfo/OPTION[@ID_OPTION=current()/@ID_OPTION]/LIBELLEOPTION" /></td>
      
      <!-- Récupérer les informations du paramétrage -->
      <xsl:variable name="paramId" select="//BAC_2[@ID_TYPEDP=current()/@ID_TYPEDP and @ID_OPTION=current()/@ID_OPTION]/@ID_PARAM" />
      <xsl:variable name="paramInfo" select="//PARAMETRAGE[@ID_PARAM=$paramId]" />
      
      <td><span style="color: #6366f1; font-weight: 600;"><xsl:value-of select="$paramInfo/COEFF" /></span></td>
      <td><span style="color: #10b981; font-weight: 600;"><xsl:value-of select="$paramInfo/POURCENTAGE" /></span></td>
    </tr>
  </xsl:template>

</xsl:stylesheet>
