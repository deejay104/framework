<?php
// ---- Refuse l'accès en direct
	if ((!isset($token)) || ($token==""))
    { ApiUnauthorized(); }

// ---- 
	$sql->show=false;
	
	$id=checkVar("id","numeric");
	$mid=checkVar("mid","numeric");
	$fonc=checkVar("fonc","varchar");
	$type=checkVar("type","varchar");
	$fav=checkVar("fav","numeric",0);

	require_once (CORE_ROOT."/class/document.inc.php");

// ----
	$result=array();

	if (($_SERVER['REQUEST_METHOD']=="PATCH") && ($id>0))
	{
		$query="SELECT titre,message FROM `".PREFIX_TBL."_actualites` WHERE actif='oui' AND id=?";
		$res=$sql->QueryRowPrep($query,array($id));
		$result["id"]=$id;
		$result["titre"]=$res["titre"];
		$result["message"]=$res["message"];

	}
	else if ($_SERVER['REQUEST_METHOD']=="GET")
	{
		$limit=checkVar("limit","numeric",8);
		$search=checkVar("search","varchar",40);

		$q="";
		if ($search!="")
		{
			$q=" AND (titre LIKE '%".$sql->Esc($search)."%' OR message LIKE '%".$sql->Esc($search)."%') ";
		}
		
		$query="SELECT * FROM `".PREFIX_TBL."_actualites` WHERE actif='oui' AND favori='".$sql->Esc($fav)."' ".(($mid>0) ? "AND id='".$mid."'" : "")." ".(($id>0) ? "AND id<'".$id."'" : "")." ".$q." ORDER BY dte_creat DESC LIMIT 0,$limit";
		$sql->Query($query);
		$news=array();
		for($i=0; $i<$sql->rows; $i++)
		{ 
			$sql->GetRow($i);
			$news[$i]=$sql->data;
		}

		$result["lastid"]=(isset($sql->data["id"])) ? $sql->data["id"] : "0";
		$result["news"]=array();

		$idprev=0;
		foreach($news as $nid=>$d)
		{
			$resusr=new user_core($d["uid_creat"],$sql,false,false);

			// $txt=nl2br(htmlentities($d["message"],ENT_HTML5,"ISO-8859-1"));
			$txt=nl2br(($d["message"]!="") ? $d["message"] : "");
			$txt=preg_replace("/((http|https|ftp):\/\/[^ \n\r<]*)/si","<a href='$1' target='_blank'>$1</a>",$txt);
			$txt=preg_replace("/ (www\.[^ |\/]*)/si","<a href='http://$1' target='_blank'>$1</a>",$txt);

			$lstdoc=ListDocument($sql,$d["id"],"actualite");
			if (is_array($lstdoc))
			{
				$txt.="<p>";
				foreach($lstdoc as $i=>$did)
				{
					$doc = new document_core($did,$sql);
					$doc->editmode="regular";
					if ($doc->isImage())
					{
						list($w, $h) = $doc->getSize();

						if ($w>500)
						{
							$w=500;
							$h=$h*500/$w;
						}
						if ($h>400)
						{
							$h=400;
							$w=$w*400/$h;
						}
				//		list($w,$h)= $doc->newSize($w,$h);
						$result["type"]="image";
						$result["id"]=$doc->id;
						$result["width"]=$w;
						$result["height"]=$h;
						$txt.="<img src='".$MyOpt["host"]."/doc.php?id=".$doc->id."&type=image&width=".$w."&height=".$h."' class='rounded mw-100'>";
					}
					else
					{
						$txt.=$doc->Affiche();
					}
				}
				$txt.="</p>";
			}


			$result["news"][$nid]["id"]=$d["id"];
			$result["news"][$nid]["title"]=$d["titre"];
			$result["news"][$nid]["favori"]=$d["favori"];
			$result["news"][$nid]["setfav"]=(GetDroit("ModifActualiteFavori")) ? "yes" : "no";
			$result["news"][$nid]["message"]=$txt;
			$result["news"][$nid]["author"]=$resusr->Aff("fullname");
			$result["news"][$nid]["displayname"]=$resusr->Val("fullname");
			$result["news"][$nid]["date"]=DisplayDate($d["dte_creat"]);

			$lstdoc=ListDocument($sql,$d["uid_creat"],"avatar");

			if (count($lstdoc)>0)
			{
				$img=new document_core($lstdoc[0],$sql);
				$result["news"][$nid]["avatar"]=$img->GenerePath(64,64);
			}
			else
			{
				$result["news"][$nid]["avatar"]="";
			}

			if (GetDroit("actualites.actualite.delete"))
			{
				$result["news"][$nid]["delete"]="ok";
			}
			if ( (($gl_uid==$d["uid_creat"]) && (time()-strtotime($d["dte_creat"])<3600)) || (GetDroit("ModifActualite")) )
			{
				$result["news"][$nid]["edit"]="ok";
			}
		}
		$result["status"]=200;
	}

	else if (($_SERVER['REQUEST_METHOD']=="DELETE") && ($id>0))
	{
		if (GetDroit("actualites.actualite.delete"))
		{
			$td=array("actif"=>"non","uid_maj"=>$gl_uid,"dte_maj"=>now());
			$sql->EditPrep("actualites",PREFIX_TBL."_actualites",$id,$td);
			$result["action"]="deleted";
		}
		$result["status"]=200;
	}
	else if (($_SERVER['REQUEST_METHOD']=="POST") && ($type=="file") && ($_FILES['file']['name']))
	{
		// $filename = $_FILES['file']['name'];
		$doc = new document_core(0,$sql,"actualite");

		if ($id==0)
		{
			$td=array();
			$td["titre"]="Nouvelle actualité";
			$td["mail"]="draft";
			$td["uid_creat"]=$gl_uid;
			$td["dte_creat"]=now();	
			$id=$sql->EditPrep("actualites",PREFIX_TBL."_actualites",0,$td);
		}

		$r=$doc->Save($id,$_FILES["file"]["name"],$_FILES["file"]["tmp_name"],$_FILES["file"]["size"],"local");
		$result["id"]=$id;
		$result["status"]=200;
		if ($r!="")
		{
			ApiError(500,"Server Error","",$r);
		}
		$doc->editmode="regular";

		if ($doc->isImage())
		{
			list($w, $h) = $doc->getSize();
			if ($w>1280)
			{
				$w=1280;
			}
			if ($h>800)
			{
				$h=800;
			}
			list($w,$h)= $doc->newSize($w,$h);
			$doc->Resize($w,$h);
			$result["type"]="image";
			$result["docid"]=$doc->id;
			$result["width"]=$w;
			$result["height"]=$h;
			$result["link"]="<img src='".$MyOpt["host"]."/doc.php?id=".$doc->id."&type=image&width=".$w."&height=".$h."'>";
		}
		else
		{
			$result["type"]="file";
			$result["docid"]=$doc->id;
			$result["link"]=$doc->Affiche();
		}
		
	}
	else if ($_SERVER['REQUEST_METHOD']=="POST")
	{
		$form_titre=checkVar("titre","varchar");
		$form_message=checkVar("message","text");

		if (($form_message!="") || ($id>0))
		{
			$td=array(
				"titre"=>$form_titre,
				"message"=>$form_message,
				"uid_maj"=>$gl_uid,
				"dte_maj"=>now()
				);		

			if ($id>0)
			{
				$query="SELECT mail,uid_creat FROM `".PREFIX_TBL."_actualites` WHERE id='".$id."'";
				$res = $sql->QueryRow($query);
				if ($res["mail"]=="draft")
				{
					$td["mail"]="non";
				}

				if ( (GetDroit("ModifActualite")) || ( ($gl_uid==$res["uid_creat"]) && ((time()-strtotime($res["dte_creat"])<3600) || ($res["mail"]=="draft")) ) )
				{
					$sql->EditPrep("actualites",PREFIX_TBL."_actualites",$id,$td);
				}
			}
			else
			{
				$td["uid_creat"]=$gl_uid;
				$td["dte_creat"]=now();	
				$id=$sql->EditPrep("actualites",PREFIX_TBL."_actualites",0,$td);
			}

			$result["id"]=$id;
			$result["status"]=201;
			$result["title"]=$form_titre;
			$result["favori"]=0;
			$result["setfav"]=(GetDroit("ModifActualiteFavori")) ? "yes" : "no";
			$result["message"]=$form_message;
			$result["author"]=$myuser->Aff("fullname");
			$result["displayname"]=$myuser->Val("fullname");
			$result["date"]=DisplayDate(now());
			$lstdoc=ListDocument($sql,$gl_uid,"avatar");

			if (count($lstdoc)>0)
			{
				$img=new document_core($lstdoc[0],$sql);
				$result["avatar"]=$img->GenerePath(64,64);
			}
			else
			{
				$result["avatar"]="";
			}

			if (GetDroit("actualites.actualite.delete"))
			{
				$result["delete"]="ok";
			}

			$result["edit"]="ok";

		}
		else
		{
			ApiError(400,"Bad Request","","Empty message");
		}
	}


	echo json_encode($result);	
?>