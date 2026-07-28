<ALL_STUDENT_DIPLOMAS>{
  for $student in //Base_de_donnees/CANDIDAT
  let $student_id := $student/@IDENTIFIANT
  return 
    <STUDENT_DIPLOMAS>{
      <STUDENT_INFO>{
        $student/NOM,
        $student/PRENOM
      }</STUDENT_INFO>,
      for $diploma in //Base_de_donnees/*[self::BAC or self::BAC_2]
      where $diploma/@IDENTIFIANT = $student_id
      return 
        <DIPLOMA_INFO>{
          $diploma,
          <TYPEDIPL_INFO>{
            //Base_de_donnees/TYPEDIPL[@ID_TYPEDP = $diploma/@ID_TYPEDP]
          }</TYPEDIPL_INFO>,
          <OPTION_INFO>{
            //Base_de_donnees/TYPEDIPL/OPTION[@ID_OPTION = $diploma/@ID_OPTION]
          }</OPTION_INFO>,
          <ETABLISHMENT_INFO>{
            //Base_de_donnees/ETABLISEMENT[@IDETAB = $diploma/@IDETAB]
          }</ETABLISHMENT_INFO>,
          <PROVINCE_INFO>{
            //Base_de_donnees/REGION/PROVINCE[@ID_PROVINCE = $diploma/@ID_PROVINCE]
          }</PROVINCE_INFO>
        }</DIPLOMA_INFO>
    }</STUDENT_DIPLOMAS>
}</ALL_STUDENT_DIPLOMAS>
