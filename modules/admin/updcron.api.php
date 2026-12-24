<?
// ---- Refuse l'accès en direct
	if ((!isset($token)) || ($token==""))
    { ApiUnauthorized(); }

// ---- Permissions d'accès
    if (!GetDroit("AccesConfigCrontab")) 
    { ApiForbiden("Forbidden access","AccesConfigCrontab");  }


// ---- Vérifie les paramètres
	$res=array();
	$id=checkVar("id","numeric");
	if ($id==0)
	{
		ApiBadRequest("","id not provided");
	}


	if (!isset($_GET["var"]))
	{
		ApiBadRequest("","var not provided");
	}
	$var=$_GET["var"];

	if (!isset($_GET["val"]))
	{
		ApiBadRequest("","val not provided");
	}
	$val=$_GET["val"];

	$res["status"]=500;

	if ($var=="schedule")
	{
		// $val=preg_replace("/[ ]+/","+",substr($val,0,10));
		// $val=preg_replace("/[^0-9]*j/","*1440",$val);
		// $val=preg_replace("/[^0-9]*h/","*60",$val);
		// $val=preg_replace("/[^0-9]*m/","",$val);

		$val=CalcTemps(substr($val,0,10));
		error_log("\$sched=".$val.";");

		// eval("\$sched=".$val.";");
		
		$q="UPDATE ".$MyOpt["tbl"]."_cron SET schedule='".$val."' WHERE id='".$id."'";
		$sql->Update($q);
		$res["status"]=200;
		$res["value"]=AffTemps($val,"full");
	}
	else if ($var=="actif")
	{
		if ($val=="oui")
		{
			$val="non";
			$q="UPDATE ".$MyOpt["tbl"]."_cron SET actif='$val' WHERE id='".$id."'";
			$sql->Update($q);
			$res["status"]=200;
			$res["value"]=$val;
		}
		else if ($val=="non")
		{
			$val="oui";
			$q="UPDATE ".$MyOpt["tbl"]."_cron SET actif='$val' WHERE id='".$id."'";
			$sql->Update($q);
			$res["status"]=200;
			$res["value"]=$val;
		}
	}
	
	echo json_encode($res);

?>