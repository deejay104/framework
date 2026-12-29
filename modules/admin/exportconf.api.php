<?php
// ---- Refuse l'accès en direct
	if ((!isset($token)) || ($token==""))
    { ApiUnauthorized(); }

// ---- Permissions d'accès
    if (!GetDroit("admin.export.access")) 
    { ApiForbiden("Forbidden access","admin.export.access");  }

  
// ---- Génére le tableau des variables
	$tabExport=array();
	$tabMyOpt=array();
	
	$MyOpt=array();
	
	$q="SELECT * FROM ".PREFIX_TBL."_config WHERE param='variable'";
	$sql->Query($q);
	for($i=0; $i<$sql->rows; $i++)
	{
		$sql->GetRow($i);
		if ($sql->data["name2"]=="")
		{
			$tabMyOpt[$sql->data["name1"]]["valeur"]=$sql->data["value"];
		}
		else
		{
			$tabMyOpt[$sql->data["name1"]][$sql->data["name2"]]=$sql->data["value"];
		}
	}

	$tabExport["param"]=$tabMyOpt;

// ---- Exporte les groupes et droits associés
	$query="SELECT * FROM ".PREFIX_TBL."_groupe";
	$sql->Query($query);
	for($i=0; $i<$sql->rows; $i++)
	{ 
		$sql->GetRow($i);
		$tabExport["group"][$sql->data["groupe"]]["description"]=$sql->data["description"];
		$tabExport["group"][$sql->data["groupe"]]["principal"]=$sql->data["principale"];
	}

	$query="SELECT * FROM ".PREFIX_TBL."_roles";
	$sql->Query($query);
	for($i=0; $i<$sql->rows; $i++)
	{ 
		$sql->GetRow($i);
		$tabExport["group"][$sql->data["groupe"]]["roles"][$sql->data["id"]]["role"]=$sql->data["role"];
		$tabExport["group"][$sql->data["groupe"]]["roles"][$sql->data["id"]]["autorise"]=$sql->data["autorise"];
	}

	echo json_encode($tabExport);
	
?>