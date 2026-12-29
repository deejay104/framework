<?
// ---- Refuse l'accès en direct
	if ((!isset($token)) || ($token==""))
    { ApiUnauthorized(); }

// ---- Permissions d'accès
    if (!GetDroit("admin.crontab.access")) 
    { ApiForbiden("Forbidden access","admin.crontab.access");  }


// ---- Vérifie les paramètres
	$res=array();
	$id=checkVar("id","numeric");
	if ($id==0)
	{
		ApiBadRequest("","id not provided");
	}

	$var=checkVar("var","varchar");
	if ($var=="")
	{
		ApiBadRequest("","var not provided");
	}

	$val=checkVar("val","varchar");
	if ($val=="")
	{
		ApiBadRequest("","val not provided");
	}

	$res["status"]=500;
	$res["var"]=$var;

	if ($var=="schedule")
	{
		// $val=preg_replace("/[ ]+/","+",substr($val,0,10));
		// $val=preg_replace("/[^0-9]*j/","*1440",$val);
		// $val=preg_replace("/[^0-9]*h/","*60",$val);
		// $val=preg_replace("/[^0-9]*m/","",$val);

		$val=CalcTemps(substr($val,0,10));
		error_log("\$sched=".$val.";");

		// eval("\$sched=".$val.";");
		
		$q="UPDATE ".PREFIX_TBL."_cron SET schedule=? WHERE id=?";
		$sql->UpdatePrep($q,array($val,$id));
		$res["status"]=200;
		$res["value"]=AffTemps($val,"full");
	}
	else if ($var=="actif")
	{
		if ($val=="oui")
		{
			$val="non";
			$q="UPDATE ".PREFIX_TBL."_cron SET actif=? WHERE id=?";
			$sql->UpdatePrep($q,array($val,$id));
			$res["status"]=200;
			$res["value"]=$val;
		}
		else if ($val=="non")
		{
			$val="oui";
			$q="UPDATE ".PREFIX_TBL."_cron SET actif=? WHERE id=?";
			$sql->UpdatePrep($q,array($val,$id));
			$res["status"]=200;
			$res["value"]=$val;
		}
	}
	
	echo json_encode($res);

?>