<?php
// ---- Refuse l'accès en direct
	if ((!isset($token)) || ($token==""))
    { ApiUnauthorized(); }

// ---- 
	$sql->show=false;
	
	$id=checkVar("id","numeric");
	$data=checkVar("data","array");
	$fonc=checkVar("fonc","varchar",10);

	require_once (CORE_ROOT."/class/folder.inc.php");

// ----
	$result=array();

	if ($id==0)
	{
		ApiBadRequest("","Missing ID");
	}

	$paper=new paper_core($id,$sql);
	$folder=new folder_core($paper->val("id_folder"),$sql);

// ---- Check permission
	if (!GetDroit($folder->val("group_write")))
	{ ApiForbiden("",$folder->val("group_write")); }


// ---- Duplicate paper
	if ($fonc=="duplicate")
	{
		$newpaper=new paper_core(0,$sql);

		$newpaper->valid("id_folder",$paper->val("id_folder"));
		$newpaper->valid("title",$paper->val("title"));
		$newpaper->valid("refid",$paper->val("refid"));
		$newpaper->valid("version",$paper->val("version")+1);
		$newpaper->valid("controlled",$paper->val("controlled"));
		$newpaper->valid("nature",$paper->val("nature"));
		$newpaper->valid("status","draft");
		$newpaper->valid("mandatory",$paper->val("mandatory"));
		$newpaper->Save();

		$lst=$paper->docs();

		foreach($lst as $i)
		{
			$doc=new paper_docs_core($i,$sql);
			$newdoc=new paper_docs_core(0,$sql);
			$newdoc->valid("id_paper",$newpaper->id);
			$newdoc->valid("id_doc",$doc->val("id_doc"));
			$newdoc->valid("name",$doc->val("name"));
			$newdoc->Save();
		}

		$lst=$paper->linkedto();
		foreach($lst as $i=>$d)
		{
			$link=new paper_link_core(0,$sql);
			$link->valid("paper_id",$newpaper->id);
			$link->valid("refid",$d["refid"]);
			$link->Save();
		}


		$result["id"]=$newpaper->id;
		$result["oldid"]=$id;
		$result["status"]="ok";
		$result["action"]="duplicate";

		echo json_encode($result);	
		exit;		
	}


// ---- Check approval
	if ( ($fonc=="approve") && ($paper->val("uid_approved")==0)  && ($paper->val("uid_checked")==$gl_uid) )
	{
		ApiBadRequest("","Same reviewer and approver");
	}


// ---- update data

	if (is_array($data))
	{
		foreach($data as $k=>$v)
		{
			$paper->valid($k,$v);
		}
	}

	if (($paper->val("refid")==0) && ($paper->val("controlled")=="oui") )
	{  
		$refid=$paper->getNextID();
		$paper->valid("refid",$refid); 
	}


	if (($paper->val("status")=="open") && ($paper->val("controlled")=="oui") )
	{  
		$paper->valid("status","draft"); 
	}
	if ( ($fonc=="submit") && ($paper->val("uid_checked")==0) )
	{  
		$paper->valid("status","submitted"); 
		$paper->valid("uid_checked",$gl_uid); 
		$paper->valid("dte_checked",now()); 
		$result["action"]="submit";
	}
	if ( ($fonc=="approve") && (GetDroit("docs.document.approve")) && ($paper->val("uid_approved")==0)  && ($paper->val("uid_checked")!=$gl_uid) )
	{
		$paper->valid("status","approved"); 
		$paper->valid("uid_approved",$gl_uid); 
		$paper->valid("dte_approved",now());

		$paper->ArchiveOlder();
		$result["action"]="approve";
	}

	$paper->Save();

	$result["id"]=$id;
	$result["status"]="ok";

	echo json_encode($result);	
?>