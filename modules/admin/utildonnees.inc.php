<?php
// ---- Vérifie le droit d'accès
	if (!GetDroit("admin.utildonnees.access")) 
	{ FatalError($tabLang["lang_accessdenied"]." (admin.utildonnees.access)"); }

// ---- Affiche le menu
	$aff_menu="";
	require_once(CORE_ROOT."/modules/".$mod."/menu.inc.php");
	$tmpl_x->assign("aff_menu",$aff_menu);

// ---- Variables
	$id=checkVar("id","numeric");
	$form_nom=checkVar("form_nom","array");
	$form_type=checkVar("form_type","array");
	
// ---- Sauvegarde
	if (($fonc==$tabLang["lang_save"]) && (GetDroit("admin.utildonnees.update")))
	{
		if (is_array($form_nom))
		{
			foreach($form_nom as $id=>$n)
			{
				if ($n!="")
				{
					$sql->Edit("user",PREFIX_TBL."_utildonneesdef",$id,array("nom"=>$n,"type"=>$form_type[$id]));
				}
			}
		}
	}
	
// ---- Supprime
	if (($fonc=="delete") && (GetDroit("admin.utildonnees.delete")))
	{
		if ($id>0)
		{
			$sql->Edit("user",PREFIX_TBL."_utildonneesdef",$id,array("actif"=>"non"));			
		}
	}

// ---- Charge les définitions
	$query="SELECT * FROM ".PREFIX_TBL."_utildonneesdef WHERE actif='oui' ORDER BY ordre";
	$sql->Query($query);

	for($i=0; $i<$sql->rows; $i++)
	{
		$sql->GetRow($i);
		$tmpl_x->assign("form_id",$sql->data["id"]);
		$tmpl_x->assign("form_ordre",$sql->data["ordre"]);
		$tmpl_x->assign("form_nom",$sql->data["nom"]);
		$tmpl_x->assign("select_type_".$sql->data["type"],"selected");
		$tmpl_x->parse("corps.lst_donnees");
		$tmpl_x->parse("corps.lst_sort");
	}
	
// ---- Affecte les variables d'affichage
	$tmpl_x->parse("icone");
	$icone=$tmpl_x->text("icone");
	$tmpl_x->parse("infos");
	$infos=$tmpl_x->text("infos");
	$tmpl_x->parse("corps");
	$corps=$tmpl_x->text("corps");

	
?>