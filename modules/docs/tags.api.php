<?php

// ---- Refuse l'accès en direct
if ((!isset($token)) || ($token==""))
{ ApiUnauthorized(); }

if (!GetDroit("AccesDocuments"))
{ ApiForbiden("","AccesDocuments"); }

//if (!GetDroit("ModifFormation"))
//{ header("HTTP/1.0 401 Unauthorized"); exit; }

require_once (CORE_ROOT."/class/tags.inc.php");


// ---- Variable
$id=checkVar("id","numeric");

// ----
$result=array();

if (($_SERVER['REQUEST_METHOD']=="GET") && ($id>0))
{
    $tag=new tags_conf_core($id,$sql);
    $result=$tag->export();
}
else if ($_SERVER['REQUEST_METHOD']=="GET")
{
    $c=checkVar("columns","array");
    $s=checkVar("order","array");
    $draw=checkVar("draw","numeric");
    $ts=checkVar("start","numeric");
    $tl=checkVar("length","numeric");
    $search=checkVar("search","array");
    $term=checkVar("term","varchar");
    if ($term!="")
    {
        $search=array("value"=>$term);
    }

    $order="name";
    $trie="asc";
    if ((isset($s[0]["column"])))
    {
        $order=$c[$s[0]["column"]]["data"];
    }
    if (isset($s[0]["dir"]))
    {
        $trie=($s[0]["dir"]=="asc") ? "asc" : "desc";
    }

    
    $lst=ListTagsConf($sql,"",array($order." ".$trie));

    $result["draw"]=$draw;
    $result["recordsTotal"]=count($lst);
    $result["recordsFiltered"]=count($lst);
    $result["data"]=array();

    $ii=0;
    foreach($lst as $i=>$d)
    {
        $ref=new tags_conf_core($d["id"],$sql);

        if ($ref->search($search["value"]))
        {
            $result["data"][$ii]["id"]=$ref->id;
            $result["data"][$ii]["name"]=$ref->val("name");
            $result["data"][$ii]["label"]=$ref->val("name");
            $result["data"][$ii]["scope"]=$ref->val("scope");
            $ii++;
        }
    }
    $result["recordsFiltered"]=$ii;

}
else if ($_SERVER['REQUEST_METHOD']=="POST")
{
    $data=checkVar("data","array");

    $q ="SELECT * FROM ".PREFIX_TBL."_tags AS tag WHERE tag.id_obj=? AND tag.type_obj=?";
	$sql->QueryPrep($q,array($data["oid"],$data["type"]));

	$lsttag=array();
	for($i=0; $i<$sql->rows; $i++)
	{ 
		$sql->GetRow($i);
        $lsttag[$sql->data["id_tag"]]["db"]=true;
        if ($sql->data["actif"]=="non")
        {
            $lsttag[$sql->data["id_tag"]]["del"]=true;        
            $lsttag[$sql->data["id_tag"]]["db"]=false;        
        }
    }

    foreach($data["ids"] as $k)
    {
        $lsttag[$k]["api"]=true;      
    }

    foreach($lsttag as $k=>$d)
    {
        $db=$d["db"] ?? false;
        $api=$d["api"] ?? false;
        $del=$d["del"] ?? false;

        if (($db) && ($api))
        {
           // tag already there
            $result["data"][$k]="kept";
        }
        else if ((!$db) && ($api))
        {
            if ($del)
            {
                $q ="UPDATE ".PREFIX_TBL."_tags SET actif='oui',uid_maj=?, dte_maj=? WHERE id_obj=? AND type_obj=? AND id_tag=?";
                $sql->UpdatePrep($q,array($gl_uid,now(),$data["oid"],$data["type"],$k));
                error_log($q);
                $result["data"][$k]="activated";                
            }
            else
            {
                $q ="INSERT INTO ".PREFIX_TBL."_tags SET id_obj=?, type_obj=?, id_tag=?,uid_maj=?, dte_maj=?";
                $sql->InsertPrep($q,array($data["oid"],$data["type"],$k,$gl_uid,now()));
                error_log($q);
                $result["data"][$k]="added";                
            }

        }
        else if (($db) && (!$api))
        {
            $q ="UPDATE ".PREFIX_TBL."_tags SET actif='non',uid_maj=?, dte_maj=? WHERE id_obj=? AND type_obj=? AND id_tag=?";
	        $sql->UpdatePrep($q,array($gl_uid,now(),$data["oid"],$data["type"],$k));
            error_log($q);
            $result["data"][$k]="removed";
        }
    }

}
else if ($_SERVER['REQUEST_METHOD']=="PATCH")
{


}


echo json_encode($result);
