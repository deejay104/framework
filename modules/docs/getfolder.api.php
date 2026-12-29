<?php
// ---- Refuse l'accès en direct
	if ((!isset($token)) || ($token==""))
	{ ApiUnauthorized(); }

// ---- Permissions d'accès
	if (!GetDroit("docs.access")) 
	{ ApiForbiden("Forbidden access","docs.access");  }


// ---- List all papers from a folder
	require_once (CORE_ROOT."/class/folder.inc.php");

	$id=checkVar("id","numeric");

	$folder=new folder_core($id,$sql);

	if (!GetDroit($folder->val("group_read")))
    { ApiForbiden("Forbidden access",$folder->val("group_read"));  }
  	
	$result=array();
	$result=$folder->export();

	echo json_encode($result);	
?>