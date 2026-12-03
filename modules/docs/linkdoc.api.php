<?php

// ---- Refuse l'accès en direct
if ((!isset($token)) || ($token==""))
{ header("HTTP/1.0 401 Unauthorized"); exit; }


require_once (CORE_ROOT."/class/folder.inc.php");


// ---- Variable
$id=checkVar("id","numeric");

/*
$refid=checkVar("refid","numeric");

$paper=new paper_core($id,$sql);
$folder=new folder_core($paper->val("id_folder"),$sql);

// ---- Check permission
if (!GetDroit($folder->val("group_write")))
  { header("HTTP/1.0 401 Unauthorized"); exit; }
*/

// ----
$result=array();

if (($_SERVER['REQUEST_METHOD']=="GET") && ($id>0))
{
    // list linked paper for a paper_id
}
else if (($_SERVER['REQUEST_METHOD']=="GET") && ($refid>0))
{
    // list linked paper for a refid

}
else if ($_SERVER['REQUEST_METHOD']=="POST")
{
  
    $data=checkVar("data","array");

    if (!isset($data["id"]))
    { header("HTTP/1.0 400 no id"); exit; }
    if (!isset($data["refid"]))
    { header("HTTP/1.0 400 no refid"); exit; }

    $paper=new paper_core($data["id"],$sql);
    $folder=new folder_core($paper->val("id_folder"),$sql);

    // ---- Check permission
    if (!GetDroit($folder->val("group_write")))
    { header("HTTP/1.0 401 Unauthorized"); exit; }

    $result["payload"]=$data;

    $q ="SELECT * FROM ".PREFIX_TBL."_doc_link AS l WHERE l.paper_id='".$data["id"]."' AND l.refid='".$data["refid"]."'";
	$res=$sql->QueryRow($q);

    if (!is_array($res))
    {
        $q ="INSERT INTO ".PREFIX_TBL."_doc_link SET paper_id='".$data["id"]."', refid='".$data["refid"]."',uid_creat='".$gl_uid."', dte_creat='".now()."',uid_maj='".$gl_uid."', dte_maj='".now()."'";
        $id=$sql->Insert($q);
        $result["created"]=true;
        $result["data"]["id"]=$id;              

        $q ="SELECT * FROM ".PREFIX_TBL."_doc_paper AS p WHERE p.refid='".$data["refid"]."'";
        $res=$sql->QueryRow($q);
        $paper=new paper_core($res["id"],$sql);

        $result["data"]["reference"]=$paper->ref();              
        $result["data"]["version"]=$paper->val("version");              
        $result["data"]["title"]=$paper->val("title");              
    }
    else
    {
        $q ="UPDATE ".PREFIX_TBL."_doc_link SET paper_id='".$data["id"]."', refid='".$data["refid"]."',uid_maj='".$gl_uid."', actif='oui', dte_maj='".now()."' WHERE id='".$res["id"]."'";
        $sql->Update($q);
        $result["updated"]=true;              
        $result["data"]["id"]=$res["id"];              

        $q ="SELECT * FROM ".PREFIX_TBL."_doc_paper AS p WHERE p.refid='".$data["refid"]."'";
        $res=$sql->QueryRow($q);
        $paper=new paper_core($res["id"],$sql);

        $result["data"]["reference"]=$paper->ref();              
        $result["data"]["version"]=$paper->val("version");              
        $result["data"]["title"]=$paper->val("title");              
        
    }

}
else if ($_SERVER['REQUEST_METHOD']=="DELETE")
{
    $result["deleted"]=true;
    $q ="UPDATE ".PREFIX_TBL."_doc_link SET actif='non',uid_maj='".$gl_uid."', dte_maj='".now()."' WHERE id='".$id."'";
    $sql->Update($q);
}


echo json_encode($result);
