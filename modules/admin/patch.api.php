<?php

// ---- Refuse l'accès en direct
    if ((!isset($token)) || ($token==""))
        { header("HTTP/1.0 401 Unauthorized"); exit; }

// ---- Droit d'export
    if (!GetDroit("AccesConfigBase"))
    {
        header("HTTP/1.0 401 Unauthorized"); exit;		
    }

// ----
    $ret=array();
    $ret["status"]=200;
    $ret["result"]="OK";

    $sql->show=false;



function AjoutLog($txt)
{
    return $txt;
}


    $ret["data"]=array();
    $ret["error"]=array();

// ---- Applique les patchs
    $MyOpt["tbl"]=PREFIX_TBL;

    $tabPatch=array();
    $q="SELECT * FROM ".$MyOpt["tbl"]."_config WHERE param='core'";
    $sql->Query($q);
    for($i=0; $i<$sql->rows; $i++)
    {
            $sql->GetRow($i);
            $tabPatch[$sql->data["value"]]=$sql->data["dte_creat"];
    }

    $dir = CORE_ROOT."/modules/admin/patch";
    $tdir = array_diff(scandir($dir), array('..', '.'));

    foreach ($tdir as $ii=>$d)
    {
            preg_match("/v([0-9]*)\.inc\.php/",$d,$p);
            $num=$p[1];

            if (!isset($tabPatch[$num]))
            {
                    $ok=0;
                    require($dir."/".$d);
                    if ($ok==0)
                    {
                            $ret["data"]["patch"][]=AjoutLog("Patch ".$p[1]);
                            $q="INSERT INTO ".$MyOpt["tbl"]."_config SET param='core',value='".$num."',dte_creat='".now()."'";
                            $sql->Insert($q);
                    }
                    else
                    {
                            $ret["data"]["patch"][]=AjoutLog(" ! ".$tabLang["lang_errorpatch"]." ".$p[1]);
                    }
            }
    }

// ---- Applique les patchs custom
    //$ret["data"]["patch"][]=AjoutLog($tabLang["lang_patch"]);

    $tabPatch=array();
    $q="SELECT * FROM ".$MyOpt["tbl"]."_config WHERE param='patch'";
    $sql->Query($q);
    for($i=0; $i<$sql->rows; $i++)
    {
            $sql->GetRow($i);
            $tabPatch[$sql->data["value"]]=$sql->data["dte_creat"];
    }

    $dir = APP_ROOT."/modules/admin/patch";
    $tdir = array_diff(scandir($dir), array('..', '.'));

    foreach ($tdir as $ii=>$d)
    {
            preg_match("/v([0-9]*)\.inc\.php/",$d,$p);
            $num=$p[1];

            if (!isset($tabPatch[$num]))
            {
                    $ok=0;
                    require($dir."/".$d);
                    if ($ok==0)
                    {
                            $ret["data"]["patch"][]=AjoutLog("Patch ".$num);
                            $q="INSERT INTO ".$MyOpt["tbl"]."_config SET param='patch',value='".$num."',dte_creat='".now()."'";
                            $sql->Insert($q);
                    }
                    else
                    {
                            $ret["error"]["patch"][]=AjoutLog($tabLang["lang_errorpatch"]." ".$p[1]);
                    }
            }
    }


// ---- Renvoie le log
    echo json_encode($ret);

