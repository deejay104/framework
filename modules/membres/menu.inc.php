<?php
// ---- Affiche les menus
	addPageMenu($corefolder,$mod,$tabLang["lang_list"],geturl("membres","",""),"mdi-keyboard-backspace");

	if ((GetMyId($id)) || (GetDroit("membres.membre.update")))
	{ 
		$sel=false;
		if (($rub=="detail") && ($fonc=="modifier") && ($id>0))
		{
			$sel=true;
		}

		addPageMenu($corefolder,$mod,$tabLang["lang_modify"],geturl("membres","detail","fonc=modifier&id=".$id),"",$sel);
	}
	if ((GetMyId($id)) || (GetDroit("membres.password.update")))
	{
		addPageMenu($corefolder,$mod,$tabLang["lang_changepwd"],geturl("membres","chgpwd","id=".$id),"",($rub=="chgpwd") ? true : false);
	}

	// Désactive
	if ((GetDroit("membres.membre.disable")) && ($usr->actif=="oui"))
	{
		addPageMenu($corefolder,$mod,$tabLang["lang_disable"],geturl("membres","detail","id=".$id."&fonc=desactive"),"",false,"","","outline-danger");
	}
	// Active
  	if ((GetDroit("membres.membre.disable")) && ($usr->actif=="off"))
	{
		addPageMenu($corefolder,$mod,$tabLang["lang_enable"],geturl("membres","detail","id=".$id."&fonc=active"),"");
	}
	// Supprime
	if ((GetDroit("membres.membre.delete")) && ($usr->actif=="off"))
	{
		addPageMenu($corefolder,$mod,$tabLang["lang_delete"],geturl("membres","detail","id=".$id."&fonc=delete"),"",false,"","","outline-danger");
	}
	if ((GetDroit("membres.membre.delete")) && ($usr->actif=="non"))
	{
		addPageMenu($corefolder,$mod,$tabLang["lang_enable"],geturl("membres","detail","id=".$id."&fonc=active"),"");
	}

// ---- Menu custom
	if (file_exists(APP_ROOT."/modules/membres/menu.inc.php"))
	{
		require(APP_ROOT."/modules/membres/menu.inc.php");
	}

?>