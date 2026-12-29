<?php

// ---- Refuse l'accès en direct
	if ((!isset($token)) || ($token==""))
	{ ApiUnauthorized(); }

	if (!GetDroit("membres.membre.list"))
	{ ApiForbiden("","membres.membre.list"); }
	
	
// ---- Charge les librairies
	require_once (CORE_ROOT."/class/document.inc.php");

// ---- List all papers from a folder

	$id=checkVar("id","numeric");
	$crit=checkVar("crit","varchar",50);
	$limit=checkVar("limit","numeric");

	
	$lstusr=ListActiveUsers($sql,"std","","non");

	$result=array();
	$result["status"]=200;
	$result["crit"]=$crit;
	$result["data"]=array();

	$k=0;
	foreach($lstusr as $i=>$d)
	{
		if (($limit>0) && ($k>=$limit))
		{
			break;
		}

		$usr = new user_core($d,$sql,false);

		if ($crit!="")
		{
			$okcrit=false;
			if (preg_match("/".$crit."/i",$usr->fullname))
			{
				$okcrit=true;
			}
		}
		else
		{
			$okcrit=true;
		}

	
		if ($okcrit)
		{
			$result["data"][$k]["id"]=$usr->id;
			$result["data"][$k]["fullname"]=$usr->fullname;
			$result["data"][$k]["surname"]=$usr->val("prenom");
			$result["data"][$k]["name"]=$usr->val("nom");
			$result["data"][$k]["mail"]=$usr->val("mail");

			$lstdoc=ListDocument($sql,$id,"avatar");
			if (count($lstdoc)>0)
			{
				$doc=new document_core($lstdoc[0],$sql);
				$result["data"][$k]["avatar"]=$doc->GenerePath(64,64);
			}
			else
			{
				$result["data"][$k]["avatar"]="";
			}

			$k++;
		}
	}
	
	echo json_encode($result);	
?>