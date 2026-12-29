<?
// ---- Refuse l'accès en direct
	if ((!isset($token)) || ($token==""))
    { ApiUnauthorized(); }

// ---- Permissions d'accès
    if (!GetDroit("admin.donnees.update")) 
    { ApiForbiden("Forbidden access","admin.donnees.update");  }

// ----
	if (is_array($_POST['id']))
		{
				$i = 1;
				foreach ($_POST['id'] as $varid)
				{
					if (is_numeric($varid))
					{
						$q="UPDATE ".PREFIX_TBL."_utildonneesdef SET ordre='".$i."' WHERE id='".$varid."'";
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