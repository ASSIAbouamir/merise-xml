<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
  <xsl:output method="html" encoding="UTF-8" indent="yes"/>

  <xsl:template match="/result">
    <html>
      <head>
        <title>Options LP - Inscriptions</title>
        <link rel="stylesheet" href="../style.css"/>
        <style>
          .lp-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-top: 30px;
          }
          @media (max-width: 768px) {
            .lp-grid {
              grid-template-columns: 1fr;
            }
          }
          .option-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--card-border);
            border-radius: 6px;
            padding: 6px 12px;
            margin: 4px;
            color: var(--text-primary);
            font-size: 0.85rem;
            transition: all 0.2s;
          }
          .option-badge:hover {
            background: rgba(99, 102, 241, 0.15);
            border-color: rgba(99, 102, 241, 0.3);
            transform: translateY(-1px);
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
            <a href="result.xml">Diplômes Candidats</a>
            <a href="pxml.xml">Candidatures &amp; Responsables</a>
            <a href="../index.php">Espace Inscription</a>
            <a href="../parametrage.php">Paramétrage</a>
            <a href="lpdiploma.xml" class="active">LP &amp; Options</a>
          </div>
        </div>

        <div class="container">
          <h1 class="page-title">Diplômes et Options admis par LP</h1>
          <div class="lp-grid">
            <xsl:apply-templates select="LP"/>
          </div>
        </div>
      </body>
    </html>
  </xsl:template>

  <xsl:template match="LP">
    <div class="card-glass">
      <h2 style="font-size: 1.4rem; font-weight: 700; margin-top: 0; margin-bottom: 20px; color: #a855f7; border-bottom: 1px solid var(--card-border); padding-bottom: 10px;">
        Licence : <xsl:value-of select="libelle"/>
      </h2>
      <div style="display: flex; flex-direction: column; gap: 15px;">
        <xsl:apply-templates select="typediplome/option"/>
      </div>
    </div>
  </xsl:template>

  <xsl:template match="option">
    <div style="background: rgba(255, 255, 255, 0.02); padding: 15px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.04);">
      <h3 style="font-size: 1rem; margin-top: 0; margin-bottom: 10px; color: #6366f1; font-weight: 600;">
        Diplôme Requis: <xsl:value-of select="@type"/>
      </h3>
      <div style="display: flex; flex-wrap: wrap;">
        <xsl:apply-templates select="LIBELLEOPTION"/>
      </div>
    </div>
  </xsl:template>

  <xsl:template match="LIBELLEOPTION">
    <span class="option-badge">
      <xsl:value-of select="."/>
    </span>
  </xsl:template>

</xsl:stylesheet>
