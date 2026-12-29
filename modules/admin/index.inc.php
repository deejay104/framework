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

	if (GetDroit("admin.config.access"))
	{
	  	$affrub="config";
	}
	else if (GetDroit("admin.base.access"))
	{
	  	$affrub="base";
	}
	else if (GetDroit("admin.groupes.access"))
	{
	  	$affrub="groupes";
	}
	else if (GetDroit("admin.echeances.access"))
	{
	  	$affrub="echeances";
	}
	else if (GetDroit("admin.utildonnees.access"))
	{
	  	$affrub="utildonnees";
	}
	else if (GetDroit("admin.crontab.access"))
	{
	  	$affrub="crontab";
	}
	else
	{
	// ---- Affiche le menu
		$tmpl_x = new XTemplate (MyRep("config.htm"));
		$tmpl_x->assign("path_module",$corefolder."/".$module."/".$mod);

		$aff_menu="";
		require_once(CORE_ROOT."/modules/".$mod."/menu.inc.php");
		$infos=$aff_menu;
		
		$tmpl_x->parse("icone");
		$icone=$tmpl_x->text("icone");

		$corps="Module de configuration";
	}
	
?>
