<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
  <xsl:output method="html" encoding="UTF-8" indent="yes"/>

  <xsl:template match="/">
    <html>
      <head>
        <title>Diplômes des Candidats - Inscriptions</title>
        <link rel="stylesheet" href="../style.css"/>
        <style>
          details {
            border: 1px solid var(--card-border);
            border-radius: 8px;
            margin-bottom: 12px;
            background: rgba(255, 255, 255, 0.02);
            overflow: hidden;
            transition: all 0.3s;
          }
          details[open] {
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(99, 102, 241, 0.3);
          }
          summary {
            padding: 16px 20px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            outline: none;
            user-select: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--text-primary);
            transition: background 0.2s;
          }
          summary:hover {
            background: rgba(255, 255, 255, 0.03);
          }
          .details-content {
            padding: 20px;
            border-top: 1px solid var(--card-border);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
          }
          .diploma-card {
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid var(--card-border);
            border-radius: 8px;
            padding: 16px;
          }
          .diploma-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 12px;
            color: #6366f1;
            display: flex;
            justify-content: space-between;
          }
          .diploma-meta {
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin: 6px 0;
          }
          .diploma-meta strong {
            color: var(--text-primary);
          }
        </style>
      </head>
      <body>
        <!-- Premium Navbar -->
        <div class="navbar">
          <div class="navbar-brand">
            <img src="logo.png" alt="Logo" class="logo-img" onerror="this.style.display='none'"/>
            <span>LPS Inscriptions</span>
          </div>
          <div class="navbar-links">
            <a href="result.xml" class="active">Diplômes Candidats</a>
            <a href="pxml.xml">Candidatures &amp; Responsables</a>
            <a href="../index.php">Espace Inscription</a>
            <a href="../parametrage.php">Paramétrage</a>
            <a href="lpdiploma.xml">LP &amp; Options</a>
          </div>
        </div>

        <div class="container">
          <h1 class="page-title">Les diplômes des candidats</h1>
          <div class="card-glass">
            <p style="color: var(--text-secondary); margin-bottom: 24px;">Cliquez sur un candidat ci-dessous pour voir le détail de ses diplômes obtenus (BAC / BAC+2), ses moyennes et les établissements d'origine.</p>
            <xsl:apply-templates select="ALL_STUDENT_DIPLOMAS/STUDENT_DIPLOMAS"/>
          </div>
        </div>
      </body>
    </html>
  </xsl:template>

  <xsl:template match="STUDENT_DIPLOMAS">
    <details>
      <summary>
        <span>
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 10px; color: #a855f7; vertical-align: middle;">
            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
          </svg>
          <xsl:value-of select="STUDENT_INFO/NOM"/>
          <xsl:text> </xsl:text>
          <xsl:value-of select="STUDENT_INFO/PRENOM"/>
        </span>
        <span style="font-size: 0.8rem; color: var(--text-secondary); font-weight: normal; background: rgba(168, 85, 247, 0.1); padding: 2px 8px; border-radius: 12px; border: 1px solid rgba(168, 85, 247, 0.2);">
          Candidat #<xsl:value-of select="position()"/>
        </span>
      </summary>
      <div class="details-content">
        <xsl:apply-templates select="DIPLOMA_INFO"/>
      </div>
    </details>
  </xsl:template>

  <xsl:template match="DIPLOMA_INFO">
    <div class="diploma-card">
      <div class="diploma-title">
        <span>
          <xsl:choose>
            <xsl:when test="BAC">
              <xsl:text>BAC</xsl:text>
            </xsl:when>
            <xsl:when test="BAC_2">
              <xsl:value-of select="TYPEDIPL_INFO/TYPEDIPL/LIBELLE"/>
            </xsl:when>
            <xsl:otherwise>
              <xsl:text>Diplôme</xsl:text>
            </xsl:otherwise>
          </xsl:choose>
        </span>
        <span style="font-size: 0.8rem; color: #10b981; font-weight: normal;">
          Moyenne: <strong style="font-size: 1rem;"><xsl:value-of select="BAC/MOYENNE | BAC_2/MOYENNE"/></strong>
        </span>
      </div>
      
      <xsl:if test="BAC_2">
        <div class="diploma-meta">
          Option: <strong><xsl:value-of select="OPTION_INFO/OPTION/LIBELLEOPTION"/></strong>
        </div>
      </xsl:if>
      
      <div class="diploma-meta">
        Etablissement: <strong><xsl:value-of select="ETABLISHMENT_INFO/ETABLISEMENT/NOMETAB"/></strong>
      </div>
      <div class="diploma-meta">
        Ville: <strong><xsl:value-of select="PROVINCE_INFO/PROVINCE/VILLE"/></strong>
      </div>
      <div class="diploma-meta">
        Année d'obtention: <strong><xsl:value-of select="BAC/@ANNEE_OBTENTION | BAC_2/@ANNEE_OBTENTION"/></strong>
      </div>
    </div>
  </xsl:template>

</xsl:stylesheet>
