<?
// ---- Refuse l'accès en direct
	if ((!isset($token)) || ($token==""))
    { ApiUnauthorized(); }

// ---- Permissions d'accès
    if (!GetDroit("admin.emails.access")) 
    { ApiForbiden("Forbidden access","admin.emails.access");  }

// ---- Vérifie les paramètres
	$id=checkVar("id","numeric");
	$fonc=checkVar("fonc","varchar");

// ---- Récupère les infos
	$ret=array();
	$ret["type"]=$fonc;

	if (($fonc=="get") && ($id>0))
	{
		$query = "SELECT * FROM ".PREFIX_TBL."_mailtmpl WHERE id=?";
		$res=$sql->QueryRowPrep($query,array($id));

		if ($res["id"]>0)
		{
			$ret["id"]=$id;
			$ret["titre"]=$res["titre"];
			$ret["balise"]=$res["balise"];
			$ret["corps"]=$res["corps"];
			$ret["result"]="OK";
		}
	}
	
	else if (($fonc=="post") && ($id>0))
	{
		$titre=checkVar("titre","varchar");
		$corps=checkVar("corps","varchar");

		$td=array();
		$td["titre"]=$titre;
		$td["corps"]=$corps;
		$td["uid_maj"]=$gl_uid;
		$td["dte_maj"]=now();
		$sql->EditPrep("mailtmpl",PREFIX_TBL."_mailtmpl",$id,$td);

		$ret["result"]="OK";
	}
	
// ---- Renvoie le résultat
	echo json_encode($ret);
?>