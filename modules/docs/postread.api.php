<?php
// ---- Refuse l'accès en direct
	if ((!isset($token)) || ($token==""))
	{ ApiUnauthorized(); }

// ---- 
	$sql->show=false;
	
	$id=checkVar("id","numeric");

	require_once (CORE_ROOT."/class/document.inc.php");
	require_once (CORE_ROOT."/class/folder.inc.php");

// ----
	$result=array();

	if ($id==0)
	{
		ApiBadRequest("","Missing ID");
	}

	$paper=new paper_core($id,$sql);
	$folder=new folder_core($paper->val("id_folder"),$sql);

	if (!GetDroit($folder->val("group_read")))
	{ ApiForbiden("",$folder->val("group_read")); }
  
	$read=new paper_read_core(0,$sql);
	$read->valid("id_paper",$id);
	$read->valid("uid",$gl_uid);
	$read->valid("dte_read",now());
	$read->Save();

	$result["id"]=$id;
	$result["status"]="signed";

	echo json_encode($result);	
?>