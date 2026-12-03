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
	require_once (APP_ROOT."/class/projects.inc.php");
	if (!GetDroit("AccesProjets")) { FatalError("Accès non autorisé (AccesProjets)"); }

// ---- V�rifie les variables
	$order=checkVar("order","varchar");
	$trie=checkVar("trie","varchar");
	
// ---- Charge le template
	$tmpl_x = new XTemplate (MyRep("index.htm"));
	$tmpl_x->assign("path_module",$corefolder."/".$module."/".$mod);
	$tmpl_x->assign("aff_mod",$mod);

// ---- Affiche le menu
	$aff_menu="";
	if (file_exists(CORE_ROOT."/modules/".$mod."/menu.inc.php"))
	{
		require(CORE_ROOT."/modules/".$mod."/menu.inc.php");
	}
	$tmpl_x->assign("aff_menu",$aff_menu);

// ---- Affecte les variables d'affichage
	$tmpl_x->parse("icone");
	$icone=$tmpl_x->text("icone");
	$tmpl_x->parse("infos");
	$infos=$tmpl_x->text("infos");
	$tmpl_x->parse("corps");
	$corps=$tmpl_x->text("corps");

?>