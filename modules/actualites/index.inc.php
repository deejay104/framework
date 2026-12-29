<?
/*
    MnMs Framework
    Copyright (C) 2018 Matthieu Isorez

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation; either version 2 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/
?>

<?
// ---- Refuse l'accès en direct
	if ((!isset($token)) || ($token==""))
	  { header("HTTP/1.0 401 Unauthorized"); exit; }

// ---- Charge les dépendances
	require_once (CORE_ROOT."/class/folder.inc.php");
	require_once (CORE_ROOT."/class/document.inc.php");
	require_once (CORE_ROOT."/class/echeance.inc.php");


// ---- Variables
	$id=checkVar("id","numeric");
	$idstart=checkVar("idstart","numeric");
	$favid=checkVar("favid","numeric");
	$setfav=checkVar("setfav","numeric");
	

// ---- Avatar
	$lstdoc=ListDocument($sql,$gl_uid,"avatar");
	if (count($lstdoc)>0)
	{
		$doc=new document_core($lstdoc[0],$sql);
		$tmpl_x->assign("form_avatar",$doc->GenerePath(64,64));
	}
	else
	{
		$tmpl_x->assign("form_avatar","");
	}	
	$tmpl_x->assign("form_displayname",$myuser->Val("fullname"));

// ---- Mettre une actualité en favori
	if ($favid>0)
	{
		$query="UPDATE ".PREFIX_TBL."_actualites SET favori='".$sql->Esc($setfav)."' WHERE id='".$sql->Esc($favid)."'";
		$res = $sql->Update($query);
	}


// ---- Affiche les échéances
	$lstdte=ListEcheance($sql,$gl_uid);
		
	if (is_array($lstdte))
	{
		$nb=0;
		foreach($lstdte as $i=>$did)
		{
			$dte = new echeance_core($did,$sql,$gl_uid);

			if (($theme!="phone") || (TestDate($dte->dte_echeance)>0))
			{
				$dte->editmode="html";
				$tmpl_x->assign("form_echeance",$dte->Affiche());
				$tmpl_x->parse("corps.lst_echeance");
				$nb++;
			}
		}

		if ($nb==0)
		{
			$txt ='<div class="echeance-item success">Echéances à jour</div>';

			$tmpl_x->assign("form_echeance",$txt);
			$tmpl_x->parse("corps.lst_echeance");
		}

	}

// ---- Documents obligatoires

	$lstdoc=MandatoryPaper($gl_uid);
		
	if (is_array($lstdoc))
	{
		$nb=0;
		$showpaper=array();
		foreach($lstdoc as $i=>$did)
		{
			if (($did["read"]==0) && (!isset($showpaper[$did["paper"]])))
			{
				$showpaper[$did["paper"]]=1;
				$nb++;
				$doc = new paper_core($did["paper"],$sql);
				$tmpl_x->assign("form_mandatory_id_folder",$did["folder"]);
				$tmpl_x->assign("form_mandatory_id_paper",$did["paper"]);
				$tmpl_x->assign("form_mandatory_document_name",$doc->val("title"));
				$tmpl_x->parse("corps.aff_mandatorydocs.lst_mandatorydocs");
			}
		}
	}	

	if ($nb>0)
	{
		$tmpl_x->assign("nb_mandatory",$nb." document".(($nb>1) ? "s" : "")." en attente");
		$tmpl_x->parse("corps.aff_mandatorydocs");
	}


// ---- Derniers message des forums

	if (GetDroit("docs.document.last.read"))
	{
		$lstdoc=LastDocument();
		
		if (is_array($lstdoc))
		{
			foreach($lstdoc as $i=>$did)
			{
				$doc = new document_core($did,$sql);
				$tmpl_x->assign("form_document_link",$doc->Affiche("name","name"));
				$tmpl_x->parse("corps.aff_lastdocs.lst_lastdocs");
			}
		}	

		$tmpl_x->parse("corps.aff_lastdocs");
	}

// ---- Dernieres actualités

	if ($id>0)
	{
		$query="SELECT titre,message FROM `".PREFIX_TBL."_actualites` WHERE id='$id'";
		$res = $sql->QueryRow($query);
		$tmpl_x->assign("news_title", $res["titre"]);
		$tmpl_x->assign("news_message", $res["message"]);
	}

	$tmpl_x->assign("id", $id);
	$tmpl_x->assign("idstart", $idstart);
	
	
	
// ---- Personalisation
  	
	if (file_exists(APP_ROOT."/modules/actualites/custom.inc.php"))
	{
		$custom="";
		require(APP_ROOT."/modules/actualites/custom.inc.php");
		
		if ($custom!="")
		{
			$tmpl_x->assign("aff_custom",$custom);
		}
	}

// ---- Affecte les variables d'affichage

	$tmpl_x->parse("icone");
	$icone=$tmpl_x->text("icone");
	$tmpl_x->parse("infos");
	$infos=$tmpl_x->text("infos");
	$tmpl_x->parse("corps");
	$corps=$tmpl_x->text("corps");

?>