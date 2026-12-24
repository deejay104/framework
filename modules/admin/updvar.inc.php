<?
// ---- Refuse l'accès en direct
	if ((!isset($token)) || ($token==""))
    { ApiUnauthorized(); }

// ---- Permissions d'accès
    if (!GetDroit("ModifUtilDonnees")) 
    { ApiForbiden("Forbidden access","ModifUtilDonnees");  }

// ----
	if (is_array($_POST['id']))
		{
				$i = 1;
				foreach ($_POST['id'] as $varid)
				{
					if (is_numeric($varid))
					{
						$q="UPDATE ".$MyOpt["tbl"]."_utildonneesdef SET ordre='".$i."' WHERE id='".$varid."'";
						$sql->Update($q);
					}
	
					$i++;
				}
		}
		else
		{
			echo("No data provided.");
		}
	}

?>