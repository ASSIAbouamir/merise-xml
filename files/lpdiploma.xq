<result>{
  for $lp in //Base_de_donnees/DEPATEMENT/LP
  where some $accepte in //Base_de_donnees/ACCEPTE satisfies
    $lp/@IDLP = $accepte/@IDLP 
  return 
    <LP>
      <libelle>{data($lp/@LIBELLELP)}</libelle>
      <typediplome>
        {
          for $typedipl in distinct-values(//Base_de_donnees/TYPEDIPL[@ID_TYPEDP = //Base_de_donnees/ACCEPTE[@IDLP = $lp/@IDLP]/@ID_TYPEDP])
          return
            <libelle>{data(//Base_de_donnees/TYPEDIPL[@ID_TYPEDP = $typedipl]/LIBELLE)}</libelle>
        }
        {
          for $typedipl in //Base_de_donnees/TYPEDIPL
          where some $accepte in //Base_de_donnees/ACCEPTE satisfies
            $typedipl/@ID_TYPEDP = $accepte/@ID_TYPEDP and
            $lp/@IDLP = $accepte/@IDLP
          return
            <option type="{data($typedipl/LIBELLE)}">{
              for $option in //Base_de_donnees/TYPEDIPL/OPTION
              where some $accepte in //Base_de_donnees/ACCEPTE satisfies
                $option/@ID_OPTION = $accepte/@ID_OPTION and
                $typedipl/@ID_TYPEDP = $accepte/@ID_TYPEDP and
                $lp/@IDLP = $accepte/@IDLP and
                $typedipl/@ID_TYPEDP = $option/@ID_TYPEDP
              return
                <LIBELLEOPTION>{data($option/LIBELLEOPTION)}</LIBELLEOPTION>
            }</option>
        }
      </typediplome>
    </LP>
}</result>
