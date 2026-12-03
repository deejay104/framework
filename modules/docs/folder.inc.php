<?php
/*
    SoceIt v2.0
    Copyright (C) 2021 Matthieu Isorez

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

<?php

	if (!GetDroit("AccesDocuments"))
	  { FatalError("Accès non autorisé (AccesDocuments)"); }

	$id=checkVar("id","numeric");
	$idtag=checkVar("idtag","numeric");
	$paper=checkVar("paper","numeric");
	$crit=checkVar("crit","varchar",50);

// --- Load folder's permission
	require_once (CORE_ROOT."/class/folder.inc.php");
	require_once (CORE_ROOT."/class/tags.inc.php");

	$folder=new folder_core($id,$sql);

	if (!GetDroit($folder->val("group_read")))
	  { FatalError("Accès non autorisé (".$folder->val("group_read").")"); }


// ---- Affiche les bouttons

	$tmpl_x->assign("id",$id);
	$tmpl_x->assign("idtag",$idtag);
	$tmpl_x->assign("paper",$paper);
	$tmpl_x->assign("crit",$crit);
	$tmpl_x->assign("form_today",date("Y-m-d"));
	
	if ($idtag>0)
	{
		$tag=new tags_conf_core($idtag,$sql);
		$tmpl_x->assign("folder_name",'<span class="tagchip" style="--tag: '.$tag->val("color").';"><span class="tagchip-label">'.$tag->val("name").'</span></span>');
	}
	else
	{
		$tmpl_x->assign("folder_name",$folder->val("title"));	
	}

	if (GetDroit($folder->val("group_write")))
	{
		$tmpl_x->parse("corps.edit");
		$tmpl_x->parse("corps.createdoc");
		$tmpl_x->parse("corps.adddoc");
		$tmpl_x->parse("corps.approve");
		$tmpl_x->parse("corps.writer");
	}
	else
	{
		$tmpl_x->parse("corps.noedit");
	}


// ---- Affecte les variables d'affichage
	$tmpl_x->parse("icone");
	$icone=$tmpl_x->text("icone");
	$tmpl_x->parse("infos");
	$infos=$tmpl_x->text("infos");
	$tmpl_x->parse("corps");
	$corps=$tmpl_x->text("corps");

?>