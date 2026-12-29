<?php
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
// Class Utilisateur

class user_core extends objet_core
{
	public $id=0;
	public $me="";
	public $prenom="";
	public $nom="";
	public $fullname="";
	public $virtuel="";
	public $mail="";
	public $donnees="";
	public $groupe="";
	public $role="";

	protected $table="utilisateurs";
	protected $mod="membres";
	protected $rub="detail";

	protected $fields = Array
	(
		"prenom" => Array("type" => "ucword","len"=>40 ),
		"nom" => Array("type" => "uppercase","len"=>40 ),
		"initiales" => Array("type" => "uppercase","len"=>3, "index"=>1 ),
		"password" => Array("type" => "varchar","len"=>50 ),
		"creds" => Array("type" => "varchar","len"=>64 ),
		"mail" => Array("type" => "email","len"=>104 ),
		"notification" => Array("type" => "bool", "default" => "oui", ),
		"commentaire" => Array("type" => "text", ),
		"droits" => Array("type" => "varchar","len"=>100,"show"=>"tag" ),
		"groupe" => Array("type" => "uppercase","len"=>5, "default"=>"ALL"),
		"actif" => Array("type" => "enum", "default" => "oui", "index" => "1", ),
		"virtuel" => Array("type" => "bool", "default" => "non", "index" => "1", ),
		"language" => Array("type" => "enum", "default" => "fr", "index" => "1", ),
		"aff_msg" => Array("type" => "number", "default" => "0", ),
		"aff_mail" => Array("type" => "bool", "default" => "oui", ),
		"aff_infos" => Array("type" => "bool", "default" => "oui", ),
		"dte_login" => Array("type" => "datetime"),
		"dte_resetpwd" => Array("type" => "datetime"),
		"uid_creat" => Array("type" => "number", "default" => "0"),
		"dte_creat" => Array("type" => "date", "default" => "0000-00-00"),
		"uid_maj" => Array("type" => "number", "default" => "0", ),
		"dte_maj" => Array("type" => "datetime"),
	);

	// protected $type=array(
		// "prenom"=>"ucword",
		// "nom"=>"uppercase",
		// "initiales"=>"uppercase",
		// "mail"=>"email",
		// "commentaire"=>"text",
		// "notification"=>"bool",
		// "virtuel"=>"bool",
		// "groupe"=>"uppercase",
		// "aff_jour"=>"date",
		// "dte_login"=>"datetime",
		// "language"=>"enum"
	// );

	protected $droit=array(
		"password"=>"membres.password.update",
		"creds"=>"membres.password.update",
		"prenom"=>"membres.infos.update",
		"nom"=>"membres.infos.update",
		"droits"=>"membres.droits.update",
		"dte_login"=>"ModifUserDteLogin",
		"groupe"=>"membres.groupe.update",
		"virtuel"=>"membres.virtuel.update",
		"initiales"=>array("ownerid","membres.infos.update"),
		"language"=>array("ownerid","membres.infos.update"),
		"commentaire"=>array("ownerid","membres.infos.update"),
		"mail"=>array("ownerid","membres.infos.update"),
		"aff_mail"=>array("ownerid"),
		"aff_infos"=>array("ownerid"),
	);

	protected $tabList=array(
		"language"=>array(
			"fr"=>array('fr'=>"Français",'en'=>'Anglais','ca'=>'Canadien'),
			"en"=>array('fr'=>"French",'en'=>'English','ca'=>'Canadian'),
			"ca"=>array('fr'=>"Français",'en'=>'Anglais','ca'=>'Canadien'),
		),
		"actif"=>array(
			"fr"=>array("oui"=>"Oui","non"=>"Non","off"=>"Désactivé"),
			"en"=>array("oui"=>"Yes","non"=>"No","off"=>"Disabled"),
			"ca"=>array("oui"=>"Oui","non"=>"Non","off"=>"Désactivé"),
		)
	);

	protected $tabLang=array(
		"err_nickname"=>array(
			"fr"=>"Les initiales choisies existent déjà !",
			"en"=>"This nickname already exists",
			"ca"=>"Les initiales choisies existent déjà !",
		),
		"err_mail"=>array(
			"fr"=>"Le mail choisi existe déjà !",
			"en"=>"This email already exists",
			"ca"=>"Le mail choisi existe déjà !",
		),
		"err_name"=>array(
			"fr"=>"Le nom est vide",
			"en"=>"Name is mandatory",
			"ca"=>"Le nom est vide",
		)
	);
	
	# Constructor
	function __construct($id=0,$sql="",$me=false)
	{
		$this->id=$id;
		$this->me=$me;
		$this->prenom="";
		$this->nom="";
		$this->fullname="";
		$this->actif="oui";
		$this->virtuel="non";
		$this->mail="";

		$this->data["nom"]="";
		$this->data["prenom"]="";
		$this->data["initiales"]="";
		$this->data["mail"]="";
		$this->data["notification"]="oui";
		$this->data["commentaire"]="";
		$this->data["virtuel"]="non";
		$this->data["language"]="fr";
		$this->data["groupe"]="";
		$this->data["aff_msg"]="0";
		$this->data["dte_login"]="0000-00-00 00:00:00";

		// Données utilisateurs
		$this->donnees=array();

		// Droits utilisateurs
		$this->groupe=array();

		parent::__construct($id,$sql);

		
		// print_r($this);
	}
	
	// Charge les données utilisateurs
	function load($id)
	{
		parent::load($id);
		
		$this->id=$id;
		$this->prenom=($this->data["prenom"]!="") ? ucwords($this->data["prenom"]) : "";
		$this->nom=($this->data["nom"]!="") ? strtoupper($this->data["nom"]) : "";
		$this->virtuel=$this->data["virtuel"];
		$this->mail=isset($this->data["mail"]) ? strtolower($this->data["mail"]) : "";
		$this->fullname=AffFullName($this->prenom,$this->nom);
		$this->data["droits"]="";
	
		// Charge les droits
		$sql=$this->sql;
		$query = "SELECT groupe FROM ".$this->tbl."_droits WHERE uid='".$this->id."' ORDER BY groupe";
		$sql->Query($query);
		$this->groupe=array();
		for($i=0; $i<$sql->rows; $i++)
		{ 
			$sql->GetRow($i);
			$this->groupe[$sql->data["groupe"]]=true;
		}

		if (!isset($this->groupe["SYS"]))
		{
			$this->groupe["SYS"]=false;
		}
		
		// Charge les roles
		if ($this->me)
		{
			$this->LoadRoles();
		}
	}

	// Charge les roles
	function LoadRoles()
	{
		$this->role=array();
		$this->role[""]=true;
		$sql=$this->sql;
		$query = "SELECT roles.role, roles.autorise FROM ".$this->tbl."_roles AS roles LEFT JOIN ".$this->tbl."_droits AS droits ON droits.groupe=roles.groupe  WHERE (uid='".$this->id."' OR roles.groupe='ALL') AND roles.role IS NOT NULL ORDER BY roles.autorise";

		$sql->Query($query);
		for($i=0; $i<$sql->rows; $i++)
		{ 
			$sql->GetRow($i);
			$this->role[$sql->data["role"]]=($sql->data["autorise"]=="oui") ? true : false;
		}
	}

	function CheckDroit($role)
	{
		$mycond=parent::CheckDroit($role);

		if (GetDroit("membres.membre.all.update"))
		{
			$mycond=true;
		}

		return $mycond;
	}

	function TstDroit($role)
	{
		$this->LoadRoles();
		if ((isset($this->role[$role])) && ($this->role[$role]))
		  { return true; }
		return false;
	}

	// Charge les données complémentaires
	function LoadDonneesComp()
	{
		$sql=$this->sql;
		$query = "SELECT donnees.id,def.id AS did,def.nom,donnees.valeur FROM ".$this->tbl."_utildonneesdef AS def LEFT JOIN ".$this->tbl."_utildonnees AS donnees ON donnees.did=def.id AND (donnees.uid='$this->id' OR donnees.uid IS NULL) WHERE def.actif='oui' ORDER BY ordre, nom";
		$sql->Query($query);
		for($i=0; $i<$sql->rows; $i++)
		{ 
			$sql->GetRow($i);
			$this->donnees[$sql->data["did"]]["id"]=$sql->data["id"];
			$this->donnees[$sql->data["did"]]["nom"]=$sql->data["nom"];
			$this->donnees[$sql->data["did"]]["valeur"]=$sql->data["valeur"];
		}
	}

	function aff($key,$typeaff="html",$formname="form_data",&$render="",$formid="",$link=true)
	{
		$ret=parent::aff($key,$typeaff,$formname,$render,$formid,$link);

		$sql=$this->sql;
		if ($render=="form")
		{
			if ($key=="droits")
			{
				$ret="";
				$sql=$this->sql;
				$query="SELECT id,groupe, description FROM ".$this->tbl."_groupe ORDER BY description";
				$sql->Query($query);
		
				for($i=0; $i<$sql->rows; $i++)
				{ 
					$sql->GetRow($i);
					if ($sql->data["groupe"]!="SYS")
					{
						$ret.="<div class='form-check form-check-success'><label class='form-check-label'><input type='checkbox' class='form-control' name='form_droits[".$sql->data["groupe"]."]' ".(((isset($this->groupe[$sql->data["groupe"]])) && ($this->groupe[$sql->data["groupe"]]>0)) ? "checked" : "")." value='".$sql->data["groupe"]."' /> ".$sql->data["description"]." (".$sql->data["groupe"].")<i class='input-helper'></i></label></div>";
					}
				}
				if (GetDroit("SYS"))
				{
					$ret.="<div class='form-check form-check-success'><label class='form-check-label'><input type='checkbox' class='form-control' name='form_droits[SYS]' ".(((isset($this->groupe["SYS"])) && ($this->groupe["SYS"])) ? "checked" : "")." value='SYS' /> Super Administrateur (SYS)<i class='input-helper'></i></label></div>";
				}
				$ret="<div class='form-group'>".$ret."</div>";
			}
			else if ($key=="groupe")
			{
				$txt=strtoupper($this->data[$key]);
				$ret="";
				$sql=$this->sql;
				$query="SELECT id,groupe, description FROM ".$this->tbl."_groupe WHERE principale='oui' ORDER BY description";
				$sql->Query($query);
		
		  	  	$ret ="<select id='".$key."' class='form-control' name=\"".$formname."[$key]\">";
				$ret.="<option value=\"\" ".(($txt=="") ? "selected" : "").">Aucun</option>";
				for($i=0; $i<$sql->rows; $i++)
				{ 
					$sql->GetRow($i);
					if ($sql->data["groupe"]!="SYS")
					{
						$ret.="<option value=\"".$sql->data["groupe"]."\" ".(($txt==$sql->data["groupe"]) ? "selected" : "").">".$sql->data["description"]."</option>";
					}
				}
				$ret.="</select>";
			}
			else if ($key=="mail")
			{
				if (($this->data["aff_mail"]=="non") && (!GetDroit("membres.infos.update")))
				{
					$ret="-";
				}
			}
		}
		else if ($render=="val")
		{
			if ($key=="fullname")
			{
				$ret=$this->fullname;
			}
			else if ($key=="mail")
			{
				if (($this->data["aff_mail"]=="non") && (!GetDroit("membres.infos.update")))
				{
					$ret="-";
				}
			}
		}
		else
		{
			if ($key=="droits")
			{
				$sql=$this->sql;
				$query="SELECT droits.groupe, groupe.description FROM ".$this->tbl."_droits AS droits LEFT JOIN ".$this->tbl."_groupe AS groupe ON droits.groupe=groupe.groupe WHERE uid='".$this->id."' GROUP BY droits.groupe ORDER BY description";
				$sql->Query($query);

				$ret="";
				for($i=0; $i<$sql->rows; $i++)
				{ 
					$sql->GetRow($i);
					if ($sql->data["groupe"]=="SYS")
					{
						$sql->data["description"]="Système";
					}
					if (($sql->data["groupe"]!="SYS") || GetDroit("SYS"))
					{
						$ret.=(($sql->data["description"]!="") ? "<div class='tagsinput'><span class='tag'>".$sql->data["description"]." (".$sql->data["groupe"].")</span></div>" : "<div class='tagsinput'><span class='tag'>".$sql->data["groupe"]."</span></div>");
					}
				}
				$ret="<span>".$ret."</span>";
			}
			else if ($key=="groupe")
			{
				$txt=strtoupper($this->data[$key]);
				
				if (($txt!="ALL") && ($txt!=""))
				{
					$sql=$this->sql;
					$query="SELECT id,groupe, description FROM ".$this->tbl."_groupe WHERE groupe='".$txt."'";
					$res=$sql->QueryRow($query);

					$ret="<a href='".geturl("membres","detail","id=".$this->id)."'>".$res["description"]."</a>";

				}
				else
				{
					$ret="<a href='".geturl("membres","detail","id=".$this->id)."'>Aucun</a>";
				}
			}
			else if (($key=="nom") && ($render!="read"))
			{
				$ret=isset($this->data[$key]) ? strtoupper($this->data[$key]) : "";
				if ($ret=="")
				{
					$ret="<i>NA</i>";
				}
				if ($this->actif!="oui")
				{
					$ret="<s>".$ret."</s>";
				}
				$ret="<a href='".geturl("membres","detail","id=".$this->id)."'>".$ret."</a>";

				if ( $this->val("virtuel")=="oui")
				{
					$ret="<i class='mdi mdi-eye-off-outline mdi-compte'></i> ".$ret;
				}

			}
			else if (($key=="prenom") && ($render!="read"))
			{
				if ($this->actif!="oui")
				{
					if ($this->data[$key])
					{
						$ret="<a href='".geturl("membres","detail","id=".$this->id)."'><s>".ucwords($this->data[$key])."</s></a>";
					}
				}

			}
			else if (($key=="fullname") && ($render!="read") && ($link))
			{
				if ($this->actif!="oui")
				{
					$ret="<a href='".geturl("membres","detail","id=".$this->id)."'><s>".$this->fullname."</s></a>";
				}
				else
				{
					$ret="<a href='".geturl("membres","detail","id=".$this->id)."'>".$this->fullname."</a>";
				}
			}
			else if ($key=="mail")
			{
				if (($this->data["aff_mail"]=="non") && (!GetDroit("membres.infos.update")))
				{
					$ret="-";
				}
			}
		}
		return $ret;
	}

	function val($key)
	{
		global $MyOpt;

		$ret=parent::val($key);

		if ($key=="fullname")
		{
			$ret=$this->fullname;
		}
		
		return $ret;
	}

	// Affiche les données complémentaires
	function AffDonneesComp($i,$render="html")
	{
		// Défini les droits de modification des utilisateurs
		$mycond=false;
		
		// Le user a le droit de modifier toutes ses données
		if (GetMyId($this->id))
		  { $mycond=true; }

	  // Si on a le droit de modif on autorise
		if (GetDroit("membres.donnees.update"))
		  { $mycond=true; }
		  
		// Si l'utilisateur a le droit de tout modifier alors on force
		if (GetDroit("membres.membre.all.update"))
		  { $mycond=true; }

	  // Si on a pas le droit on repasse en visu
		if ((!$mycond) && ($render!="val"))
		  { $render="html"; }
 	
		if ($render=="form")
		{
			$ret="<label>".$this->donnees[$i]["nom"]."</label><input name='form_donnees[".$i."]' class='form-control' value='".$this->donnees[$i]["valeur"]."'></br>";
		}
		else
		{
			$ret="<label>".$this->donnees[$i]["nom"]."</label>".$this->donnees[$i]["valeur"]."</br>";
  	  	}
		return $ret;
	}

	function SaveDonneesComp($tabd)
	{ 
		global $gl_uid;
		
		$sql=$this->sql;
		foreach($this->donnees as $did=>$d)
		{
			if (isset($tabd[$did]))
			{
				$this->donnees[$did]["valeur"]=$tabd[$did];
				$td=array("valeur"=>$this->donnees[$did]["valeur"], "uid"=>$this->id, "did"=>$did);
				$sql->Edit("user",$this->tbl."_utildonnees",$d["id"],$td);
			}
		}
	}
	
	function SaveDroits($tabDroits)
	{
		global $gl_uid;
		$sql=$this->sql;
		// Charge les enregistrements
		$query = "SELECT * FROM ".$this->tbl."_groupe";
		$sql->Query($query);
		$tabgrp=array();
		for($i=0; $i<$sql->rows; $i++)
		{ 
			$sql->GetRow($i);
			if (($sql->data["groupe"]!="SYS") || (GetDroit("SYS")))
			{
				$tabgrp[$sql->data["groupe"]]["bd"]=$sql->data["id"];
				$tabgrp[$sql->data["groupe"]]["new"]=0;
				$tabgrp[$sql->data["groupe"]]["old"]=0;
			}
		}

		$tabgrp["SYS"]["bd"]=0;
		$tabgrp["SYS"]["new"]=0;
		$tabgrp["SYS"]["old"]=0;

		
		// Charge les nouvelles valeurs
		if (is_array($tabDroits))
		{
			foreach($tabDroits as $g=>$d)
			{
				if (($g!="SYS") || (GetDroit("SYS")))
				{
					$tabgrp[$g]["new"]=1;
				}
			}
		}
		if ($this->data["groupe"]!="")
		{
			$tabgrp[$this->data["groupe"]]["new"]=1;
		}
		// Charge les anciennnes
		if (is_array($this->groupe))
		{
			foreach($this->groupe as $g=>$id)
			{
				if (($g!="SYS") || (GetDroit("SYS")))
				{
					$tabgrp[$g]["old"]=$id;
				}
			}
		}

		// Vérifie la différence
		foreach($tabgrp as $grp=>$v)
		{
			if (($v["new"]==1) && ($v["old"]>0))
			{
				// On ne fait rien
			}
			else if (($v["new"]==0) && ($v["old"]>0))
			{
				// Suppression du groupe
				$this->DelGroupe($grp);
			}
			else if (($v["new"]==1) && ($v["old"]==0))
			{
				// Ajout du groupe
				$this->AddGroupe($grp);
			}
		}
		
		return "";
	}


			
	function Valid($key,$v,$ret=false)
	{ global $lang;
		if (!isset($this->fields[$key]))
		{
			return "";
		}

		if (!is_array($v))
		{
			$v=stripslashes(parent::Valid($key,$v,true));
		}			

		if ($key=="initiales")
		  {
			if ($v=="")
			{ 
				$this->data["initiales"]=substr($this->data["prenom"],0,1).substr($this->data["nom"],0,1).substr($this->data["nom"],-1,1);
				$vv=$this->data["initiales"];
			}
			else
			{
			  	$vv=$v;
			}
			$sql=$this->sql;
			$query = "SELECT COUNT(*) AS nb FROM ".$this->tbl."_utilisateurs WHERE initiales='".$vv."' AND id<>'".$this->id."' AND actif='oui'";
			$res = $sql->QueryRow($query);
			if (($res["nb"]>0) && ($ret==false) && ($v!=""))
			{
				return $this->tabLang["err_nickname"][$lang];
			}
			else if ($res["nb"]>0)
			{
			  	$vv="";
			}
			else
			{
			  	$vv=strtolower($vv);
			}
		}
		else if ($key=="mail")
		{
		  	$vv=$v;
			$sql=$this->sql;
			$query = "SELECT COUNT(*) AS nb FROM ".$this->tbl."_utilisateurs WHERE mail='".$vv."' AND id<>'".$this->id."' AND actif='oui'";
			$res = $sql->QueryRow($query);
			if (($res["nb"]>0) && ($ret==false) && ($v!=""))
			{
				return $this->tabLang["err_mail"][$lang];
			}
			else if ($res["nb"]>0)
			{
			  	$vv="";
			}
			else
			{
			  	$vv=strtolower($vv);
			}
		}
		else if ($key=="prenom")
		{	
			$vv=preg_replace("/ /","-",$v);
			$vv=strtolower($vv);
		}
		else if ($key=="nom")
		{
		  	if ($v=="")
		  	  {
		  	  	return $this->tabLang["err_name"][$lang];
			  }
			$vv=strtolower($v);
		}
		else if ($key=="groupe")
		{
			$vv=strtoupper($v);
		}
		else if (isset($this->fields[$key]))
		{
			$vv=$v;
		}

		if (!is_array($vv))
		{
			if ( (!is_numeric($key)) && ("($vv)"!="(**none**)") && ($ret==false))
			{
				if (isset($this->fields[$key]))
				{
					$this->data[$key]=$vv;
				}
			}
			else if ($ret==true)
			{ 
				return $vv;
			}
		}
		else
		{
			return "";
		}
	}

	
	# Save Password
	function SavePassword($pwd)
	{
		$sql=$this->sql;
		$this->data["creds"]=password_hash($pwd, PASSWORD_BCRYPT, array('cost' => 12));
		$sql->EditPrep("user",$this->tbl."_utilisateurs",$this->id,array("creds"=>$this->data["creds"]));		
		return "";
	}
	
	# Check Password
	function CheckPassword($pwd)
	{
		return password_verify($pwd,$this->data["creds"]);
	}
	
	
	function AddGroupe($grp) {
		global $gl_uid;
		$sql=$this->sql;
		$grp=trim($grp);
		
		if (($grp!="") && (($grp!="SYS") || (($grp=="SYS") && (GetDroit("SYS")))))
		{	

			$query ="SELECT id FROM ".$this->tbl."_droits WHERE uid='".$this->id."' AND groupe='".$grp."'";
			$res=$sql->QueryRow($query);
	
			if ((!isset($res["id"])) || ($res["id"]==0))
			{
				$query ="INSERT INTO ".$this->tbl."_droits SET groupe='".$grp."',uid='".$this->id."',uid_creat='".$gl_uid."',dte_creat='".now()."'";
				$sql->Insert($query);
			}
		}
	}

	function DelGroupe($grp) {
		$sql=$this->sql;
		$query="DELETE FROM ".$this->tbl."_droits WHERE uid='".$this->id."' AND groupe='".$grp."'";
		$sql->Delete($query);
	}

	function RazGroupe() {
		$sql=$this->sql;
		$query="DELETE FROM ".$this->tbl."_droits WHERE uid='".$this->id."'";
		$sql->Delete($query);
	}

	function Desactive(){
		global $gl_uid;
		$sql=$this->sql;
		$this->actif="off";
		$sql->Edit("user",$this->tbl."_utilisateurs",$this->id,array("actif"=>'off', "uid_maj"=>$gl_uid, "dte_maj"=>now()));
	}

	function Active(){
		global $gl_uid;
		$sql=$this->sql;
		$this->actif="oui";
		$sql->Edit("user",$this->tbl."_utilisateurs",$this->id,array("actif"=>'oui', "uid_maj"=>$gl_uid, "dte_maj"=>now()));
	}
	
}



// *********************************************************************************************************


function ListActiveUsers($sql,$order="",$tabtype=array(),$type="",$typeall="")
{
	global $MyOpt;
 
	$lstuser=array();

	if ($order=="std")
	{
		$order=(($MyOpt["globalTrie"]=="nom") ? "nom,prenom" : "prenom,nom");
	}

	$query ="SELECT id ";

	// $tabtype restreind l'affichage aux membres qui possède l'un des roles de la liste
	if ((is_array($tabtype)) && (count($tabtype)>0))
	{
		$lsttype="";
		$s="";
		foreach($tabtype as $i=>$t)
		{
			$lsttype.=$s."'".$t."'";
			$s=",";
		}
		
		$query.=", (SELECT COUNT(*) FROM ".PREFIX_TBL."_droits AS droits LEFT JOIN ".PREFIX_TBL."_roles AS roles ON droits.groupe=roles.groupe OR roles.groupe='ALL' WHERE roles.role IN (".$lsttype.") AND droits.uid=usr.id) AS nb ";
	}

	$query.="FROM ".PREFIX_TBL."_utilisateurs AS usr ";

	$query.="WHERE (";
	$query.="actif='oui'";
	if ((GetDroit("membres.disabled.read")) && ($MyOpt["showDesactive"]=="on"))
	{
		$query.=" OR actif='off' ";
	}
	if ((GetDroit("membres.deleted.read")) && ($MyOpt["showSupprime"]=="on"))
	{
		$query.="OR actif='non' ";
	}
	if (($type=="all") || ($typeall=="all"))
	{
		$query.="OR 1=1";
	}
	$query.=") ";

	if ($type=="virtuel")
	{
		$query.=" AND virtuel='oui'";
	}
	else if ($type=="all")
	{
		// Toutes la liste
	}
	else if ($type=="both")
	{
		// Virtuel et non virtuel
	}
	else
	{
		$query.=" AND virtuel='non'";
	}

	if ($order!="")
	{
		$query.=" ORDER BY ".$order;
	}

	$sql->Query($query);

	for($i=0; $i<$sql->rows; $i++)
	{ 
		$sql->GetRow($i);
		if ( ((isset($sql->data["nb"])) && ($sql->data["nb"]>0)) || (!is_array($tabtype)) || (count($tabtype)==0))
		{
			$lstuser[$i]=$sql->data["id"];
		}
	}
	return $lstuser;
}

function ListUsers($sql,$fields=array(),$crit=array(),$perm=array(),$order=array("prenom","nom"))
{
	global $MyOpt;
 
	$lstuser=array();

	$query ="SELECT id ";

	if (count($fields)>0)
	{
		$query.=",".implode(",",$fields);
	}
	if ((is_array($perm)) && (count($perm)>0))
	{
		$type="";
		$s="";
		foreach($perm as $i=>$t)
		{
			$type.=$s."'".$t."'";
			$s=",";
		}
		$query.=", (SELECT COUNT(*) FROM ".PREFIX_TBL."_droits AS droits LEFT JOIN ".PREFIX_TBL."_roles AS roles ON droits.groupe=roles.groupe OR roles.groupe='ALL' WHERE roles.role IN (".$type.") AND droits.uid=usr.id) AS nb ";
	}

	$query.=" FROM ".PREFIX_TBL."_utilisateurs AS usr ";

	$query.="WHERE (";
	$query.="actif='oui'";
	if ((GetDroit("membres.disabled.read")) && ($MyOpt["showDesactive"]=="on"))
	{
		$query.=" OR actif='off' ";
	}
	if ((GetDroit("membres.deleted.read")) && ($MyOpt["showSupprime"]=="on"))
	{
		$query.="OR actif='non' ";
	}
	$query.=") ";

	if ((is_array($crit)) && (count($crit)>0))
	{
		foreach($crit as $c=>$v)
		{
			$query.=" AND ".$c."='".$v."'";
		}
	}
	
	if ($order!="")
	{
		$query.=" ORDER BY ".implode(",",$order);
	}

	$sql->Query($query);

	for($i=0; $i<$sql->rows; $i++)
	{ 
		$sql->GetRow($i);

		if ( ((isset($sql->data["nb"])) && ($sql->data["nb"]>0)) || (!is_array($perm)) || (count($perm)==0))
		{
			$lstuser[$i]["id"]=$sql->data["id"];
			foreach($fields as $n)
			{
				$lstuser[$i][$n]=$sql->data[$n];
			}
		}
	}
	return $lstuser;
}

function ListActiveMails($sql)
{
	global $MyOpt;
	$lstuser=array();
	$query="SELECT id FROM ".PREFIX_TBL."_utilisateurs WHERE actif='oui' AND virtuel='non' AND mail<>'' AND notification='oui'";
	$sql->Query($query);
	
	for($i=0; $i<$sql->rows; $i++)
	{ 
		$sql->GetRow($i);
		$lstuser[$i]=$sql->data["id"];
	}
	return $lstuser;
}

function AffListeMembres($sql,$form_uid,$name,$type="",$sexe="",$order="std",$virtuel="non",$tabrole=array(),$AffNone="")
{
	global $MyOpt;
	if ($order=="std")
	  { $order=(($MyOpt["globalTrie"]=="nom") ? "nom,prenom" : "prenom,nom"); }

	$query ="SELECT id,prenom,nom ";
	if ((is_array($tabrole)) && (count($tabrole)>0))
	{
		$type="";
		$s="";
		foreach($tabrole as $i=>$t)
		{
			$type.=$s."'".$t."'";
			$s=",";
		}
		
		$query.=", (SELECT COUNT(*) FROM ".PREFIX_TBL."_droits AS droits LEFT JOIN ".PREFIX_TBL."_roles AS roles ON droits.groupe=roles.groupe OR roles.groupe='ALL' WHERE roles.role IN (".$type.") AND droits.uid=usr.id) AS nb ";
	}

	$query.="FROM ".PREFIX_TBL."_utilisateurs AS usr ";
	$query.="WHERE actif='oui' ";
	$query.=(($virtuel=="non") ? "AND virtuel='non' " : "");
	// $query.=(($type!="") ? "AND type='$type' " : "");
	$query.=(($sexe!="") ? "AND sexe='$sexe' " : "");

	$query.=(($order!="") ? " ORDER BY $order" : "");

	$sql->Query($query);
	$lstuser ="<select id='".$name."' name='".$name."' class='form-control form-input'>";

	if ($AffNone!="")
	{
		$lstuser.="<option value=\"0\">".$AffNone."</option>";
	}
	for($i=0; $i<$sql->rows; $i++)
	{
		$sql->GetRow($i);

		if ( ((isset($sql->data["nb"])) && ($sql->data["nb"]>0)) || (!is_array($tabrole)) || (count($tabrole)==0))
		{
			$fullname=AffFullName($sql->data["prenom"],$sql->data["nom"]);
			$lstuser.="<option value=\"".$sql->data["id"]."\" ".(($form_uid==$sql->data["id"]) ? "selected" : "").">".$fullname."</option>";
		}
	}
	$lstuser.="</select>";
	return $lstuser;
}




function AffFullname($prenom,$nom)
{
	global $MyOpt;

	if (!isset($nom))
	{
		$nom="";
	}
	if (!isset($prenom))
	{
		$prenom="";
	}

	$fullname="";
	$nom=strtoupper($nom);
	$prenom=preg_replace("/-/"," ",$prenom);
	$prenom=ucwords($prenom);
	$prenom=preg_replace("/ /","-",$prenom);

	if ($MyOpt["globalTrie"]=="nom")
	{
		$fullname=$nom;
		$fullname.=(($prenom!="") && ($nom!=""))?" ":"";
		$fullname.=$prenom;
		$fullname.=(($prenom=="")&&($nom==""))?"N/A":"";
	}		
	else
	{
		$fullname=$prenom;
		$fullname.=(($prenom!="") && ($nom!=""))?" ":"";
		$fullname.=$nom;
		$fullname.=(($prenom=="")&&($nom==""))?"N/A":"";
	}		
	return $fullname;
}



class groupe_core extends objet_core
{
	# Constructor
	protected $table="groupe";
	protected $mod="";
	protected $rub="";

	protected $fields=array
	(
		"groupe" => Array("type" => "varchar", "len" => "5", "index"=>1),
		"description" => Array("type" => "varchar", "len"=>200 ),
		"principale" => Array("type" => "bool", "default" => "non", "index" => "1", ),
	);

	function __construct($id=0,$sql="",$grp="")
	{
		parent::__construct($id,$sql);
		if ($grp!="")
		{
			$this->loadgrp($grp);
		}
	}
	
	// Charge les données utilisateurs
	function loadgrp($grp)
	{
		$sql=$this->sql;
		$query = "SELECT * FROM ".$this->tbl."_groupe WHERE groupe='".$grp."'";
		$res = $sql->QueryRow($query);
		if (!is_array($res))
		{
			return 0;
		}

		
		$this->id=$res["id"];
		
		$this->load($this->id);
	}
	
	function ListUsers()
	{
		$sql=$this->sql;
		$query="SELECT uid FROM ".$this->tbl."_droits WHERE groupe='".$this->data["groupe"]."'";
		$sql->Query($query);

		$lstuser=array();
		for($i=0; $i<$sql->rows; $i++)
		{ 
			$sql->GetRow($i);
			$lstuser[$i]=$sql->data["uid"];
		}
		return $lstuser;
		
	}
}
 
?>