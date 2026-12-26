<?php

// ---- Refuse l'accès en direct
if ((!isset($token)) || ($token==""))
{ header("HTTP/1.0 401 Unauthorized"); exit; }

if (!GetDroit("AccesDocuments"))
{ ApiForbiden("","AccesDocuments"); }

require_once (CORE_ROOT."/class/folder.inc.php");


// ---- Variable
$id=checkVar("id","numeric");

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
    { ApiForbiden("",$folder->val("group_write")); }

    $result["payload"]=$data;

    $q ="SELECT * FROM ".PREFIX_TBL."_doc_link AS l WHERE l.paper_id=? AND l.refid=?";
	$res=$sql->QueryRowPrep($q,array($data["id"],$data["refid"]));

    if (!is_array($res))
    {
        $q ="INSERT INTO ".PREFIX_TBL."_doc_link SET paper_id=?, refid=?,uid_creat=?, dte_creat=?,uid_maj=?, dte_maj=?";
        $id=$sql->InsertPrep($q,array($data["id"],$data["refid"],$gl_uid,now(),$gl_uid,now()));
        $result["created"]=true;
        $result["data"]["id"]=$id;              

        $q ="SELECT * FROM ".PREFIX_TBL."_doc_paper AS p WHERE p.refid=?";
        $res=$sql->QueryRowPrep($q,array($data["refid"]));
        $paper=new paper_core($res["id"],$sql);

        $result["data"]["reference"]=$paper->ref();              
        $result["data"]["version"]=$paper->val("version");              
        $result["data"]["title"]=$paper->val("title");              
    }
    else
    {
        $q ="UPDATE ".PREFIX_TBL."_doc_link SET paper_id=?, refid=?,uid_maj=?, actif='oui', dte_maj=? WHERE id=?";
        $sql->UpdatePrep($q,array($data["id"],$data["refid"],$gl_uid,now(),$res["id"]));
        $result["updated"]=true;              
        $result["data"]["id"]=$res["id"];              

        $q ="SELECT * FROM ".PREFIX_TBL."_doc_paper AS p WHERE p.refid=?";
        $res=$sql->QueryRowPrep($q,array($data["refid"]));
        $paper=new paper_core($res["id"],$sql);

        $result["data"]["reference"]=$paper->ref();              
        $result["data"]["version"]=$paper->val("version");              
        $result["data"]["title"]=$paper->val("title");              
        
    }

}
else if ($_SERVER['REQUEST_METHOD']=="DELETE")
{
    $result["deleted"]=true;
    $q ="UPDATE ".PREFIX_TBL."_doc_link SET actif='non',uid_maj=?, dte_maj=? WHERE id=?";
    $sql->UpdatePrep($q,array($gl_uid,now(),$id));
}


echo json_encode($result);
