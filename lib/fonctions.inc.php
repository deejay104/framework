<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require CORE_ROOT."/external/phpmailer/src/Exception.php";
require CORE_ROOT."/external/phpmailer/src/PHPMailer.php";
require CORE_ROOT."/external/phpmailer/src/SMTP.php";


// ---------------------------------------------------------------------------------------------
//   Fonctions
// ---------------------------------------------------------------------------------------------

function GetModule($mod)
  { global $MyOpt;
	if ( (isset($MyOpt["module"][$mod])) && ($MyOpt["module"][$mod]=="on") )
	  { return true; }
	else
	  { return false; }
  }

function MyRep($file,$mymod="",$custom=true)
{
	global $mod,$theme;
	if ($mymod=="")
	{
		$mymod=$mod;
	}

	$myfile=substr($file,0,strrpos($file,"."));
	$myext=substr($file,strrpos($file,".")+1,strlen($file)-strrpos($file,".")-1);

	if ($mymod!="")
	{
		if ($custom)
		{
			if (file_exists(APP_ROOT."/modules/$mymod/tmpl/$myfile.$theme.$myext"))
			{ return APP_ROOT."/modules/$mymod/tmpl/$myfile.$theme.$myext"; }
			else if (file_exists(APP_ROOT."/modules/$mymod/tmpl/$file"))
			{ return APP_ROOT."/modules/$mymod/tmpl/$file"; }
			else if (file_exists(APP_ROOT."/modules/$mymod/$file"))
			{ return APP_ROOT."/modules/$mymod/$file"; }
			else if (file_exists(APP_ROOT."/modules/$mymod/lang/$file"))
			{ return APP_ROOT."/modules/$mymod/lang/$file"; }
		}


		if (file_exists(CORE_ROOT."/modules/$mymod/tmpl/$myfile.$theme.$myext"))
		{ return CORE_ROOT."/modules/$mymod/tmpl/$myfile.$theme.$myext"; }
		else if (file_exists(CORE_ROOT."/modules/$mymod/tmpl/$file"))
		{ return CORE_ROOT."/modules/$mymod/tmpl/$file"; }
		else if (file_exists(CORE_ROOT."/modules/$mymod/$file"))
		{ return CORE_ROOT."/modules/$mymod/$file"; }
		else if (file_exists(CORE_ROOT."/modules/$mymod/lang/$file"))
		{ return CORE_ROOT."/modules/$mymod/lang/$file"; }
		
	}

	return "";
  }

function geturl($mod,$rub,$param="")
{
	global $MyOpt;
	$url="";
	if ($MyOpt["shorturl"]=="on")
	{
		$url=$MyOpt["host"]."/".$mod.(($rub!="") ? "/".$rub : "").(($param!="") ? "?".$param : "");
	}
	else
	{
		$url=$MyOpt["host"]."/index.php?mod=".$mod.(($rub!="") ? "&rub=".$rub : "").(($param!="") ? "&".$param : "");
	}
	return $url;
}

function geturlapi($mod,$rub,$fonc,$param="")
{
	global $MyOpt;
	$url="";
	if ($MyOpt["shorturl"]=="on")
	{
		$url=$MyOpt["host"]."/api/v1/".$mod."/".$rub.(($fonc!="") ? "/".$fonc : "").(($param!="") ? "?".$param : "");
	}
	else
	{
		$url="api.php?mod=".$mod."&rub=".$rub.(($fonc!="") ? "&fonc=".$fonc : "").(($param!="") ? "&".$param : "");
	}
	return $url;
}


function getip()
{
	global $MyOpt;
	$ip="";

	if (isset($_SERVER[$MyOpt["ipfield"]]))
	{
		$ip=$_SERVER[$MyOpt["ipfield"]];
	}
	return $ip;
}

function addPageMenu($path,$mod,$title,$url,$img,$selected=false,$confirm="",$onclick="",$class="")
{
	global $tmpl_prg,$module,$MyOpt;
	
	
	if ($confirm!="")
	{
		$tmpl_prg->assign("pagemenu_url","#");
		$tmpl_prg->assign("pagemenu_confirm","OnClick=\"ConfirmeClick('".$url."','".$confirm."')\"");
	}
	else if ($onclick!="")
	{
		$tmpl_prg->assign("pagemenu_url","#");
		$tmpl_prg->assign("pagemenu_confirm","OnClick=\"".$onclick."\"");
	}
	else
	{
		$tmpl_prg->assign("pagemenu_url",$url);
		$tmpl_prg->assign("pagemenu_confirm","");
	}
	
	
	$tmpl_prg->assign("pagemenu_name",$title);
	if ($img!="")
	{
		$tmpl_prg->assign("pagemenu_image",$img);
	}
	else
	{
		$tmpl_prg->assign("pagemenu_image","");
	}

	if ($class)
	{
		$tmpl_prg->assign("pagemenu_class","btn-".$class);
	}
	else if ($selected)
	{
		$tmpl_prg->assign("pagemenu_class","btn-primary");
	}
	else
	{
		$tmpl_prg->assign("pagemenu_class","btn-outline-primary");
	}

	$tmpl_prg->parse("main.lst_pagemenu");
}

function addSubMenu($path,$title,$url,$img="",$selected=false,$confirm="",$onclick="")
{
	global $tmpl_prg,$module,$mod,$MyOpt,$corefolder;
	
	if ($confirm!="")
	{
		$tmpl_prg->assign("submenu_url","#");
		$tmpl_prg->assign("submenu_confirm","OnClick=\"ConfirmeClick('".$url."','".$confirm."')\"");
	}
	else if ($onclick!="")
	{
		$tmpl_prg->assign("submenu_url","#");
		$tmpl_prg->assign("submenu_confirm","OnClick=\"".$onclick."\"");
	}
	else
	{
		$tmpl_prg->assign("submenu_url",$url);
		$tmpl_prg->assign("submenu_confirm","");
	}
	
	$tmpl_prg->assign("submenu_name",$title);

	if ($selected)
	{
		$tmpl_prg->assign("submenu_class","class='pageTitleSelected'");
	}
	else
	{
		$tmpl_prg->assign("submenu_class","");
	}

	if ($img!="")
	{
		$tmpl_prg->assign("submenu_image",$MyOpt["host"]."/".(($path!="") ? $path."/" : "").$module."/".$mod."/img/".$img);
	}
	else
	{
		$tmpl_prg->assign("submenu_image",$MyOpt["host"]."/".$corefolder."/static/images/icn32_extend.png");
	}

	$tmpl_prg->parse("main.aff_submenu.lst_submenu");
}
function affSubMenu()
{
	global $tmpl_prg;
	$tmpl_prg->parse("main.aff_submenu");
}


function checkVar($var,$type="varchar",$len=256,$default="")
{
	global $_REQUEST,$tabPost;

	$tabPost[$var]="ok";

	if (!is_numeric($len))
	{
		$len=256;
	}
	
	if (!isset($_REQUEST[$var]))
	{
		$content=file_get_contents('php://input');

		if ($content!="")
		{
			$data=json_decode($content,true);
			if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
			   $v=$default;
			}
		}
		if (isset($data[$var]))
		{
			$v=$data[$var];
		}
		else if (isset($data["data"][$var]))
		{
			$v=$data["data"][$var];
		}
		else
		{
			$v=$default;
		}
	}
	else
	{
		$v=$_REQUEST[$var];
	}

	// Un tableau reçu à la place d'une valeur simple (email[]=...) provoque une erreur PHP
	if (($type!="array") && (is_array($v)))
	{
		$v=(is_array($default)) ? "" : $default;
	}

	if ($type=="numeric")
	{
		if (is_numeric($v))
		{
			return $v;
		}
		else if (is_numeric($default))
		{
			return $default;
		}
		else
		{
			return 0;
		}
	}
	else if ($type=="varchar")
	{
		return substr($v,0,$len);
	}
	else if ($type=="token")
	{
		$v=preg_replace("/[^a-z0-9]*/","",$v);
		return substr($v,0,$len);
	}
	else if ($type=="uuid")
	{
		// 655d2981-0b41-4da5-b31c-f7c2266ccf89
		// Le premier contrôle refuse tout autre caractère avant ou après l'uuid (apostrophe, espace...)
		if ((preg_match("/^[A-Za-z0-9_-]+$/D",$v)) && (preg_match("/[a-z0-9]+-[a-z0-9]{4}-[a-z0-9]{4}-[a-z0-9]{4}-[a-z0-9]+/",$v)))
		{
			return substr($v,0,40);
		}
	}
	else if ($type=="date")
	{
		// Uniquement les caractères d'une date, avec ou sans heure (2026-12-24T10:30:00+01:00)
		if (!preg_match("/^[0-9TZ :.+\/-]+$/D",$v))
		{
			return "0000-00-00";
		}
		else if (preg_match("/[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}/",$v))
		{
			return $v;
		}
		else if (preg_match("/[0-9]{2}\/[0-9]{2}\/[0-9]{4}/",$v))
		{
			return $v;
		}
		else
		{
			return "0000-00-00";
		}
	}
	else if ($type=="bool")
	{
		if ((is_string($v)) && (strtolower(trim($v))=="false"))
		{
			return false;
		}
		return (bool)$v;
	}
	else if ($type=="array")
	{
		if (is_array($v))
		{
			return $v;
		}
		else
		{
			return array();
		}
	}
	else if ($type=="text")
	{
		return strip_tags($v);
	}
}


function GetDroit($droit)
{
	global $myuser;

	if (trim($droit)=="")
	  { return true; }
	else if (trim($droit)=="ALL")
	  { return true; }
	else if ((isset($myuser->role[$droit])) && ($myuser->role[$droit]))
	  { return true; }
	else if ((isset($myuser->groupe["SYS"])) && ($myuser->groupe["SYS"]))
	  { return true; }
	elseif ((isset($myuser->groupe[$droit])) && ($myuser->groupe[$droit]))
	  { return true; }
	else
	  { return false; }
}

// Test si un ID correspond à l'utilisateur ou un de ses enfants
function GetMyId($id)
{
	global $myuser;

  	if ($id==$myuser->id)
  	  { return true; }

  	return false;
}

function myPrint($txt)
{ global $gl_mode,$gl_myprint_txt;
	if ($gl_mode=="batch")
	{
		$gl_myprint_txt.=$txt."\n";
	}
	else
	{
		$gl_myprint_txt.=$txt."<br />";
	}
}

// ---- Token management

function base64url_encode(string $data): string {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function generateJWT(int $userId): string 
{
	global $MyOpt;

	$s_expire=((isset($MyOpt["sessionExpire"])) && ($MyOpt["sessionExpire"]>0)) ? $MyOpt["sessionExpire"] : 600;

    // JWT simplifié — en production, utilise firebase/php-jwt
    $header  = base64url_encode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
    $payload = base64url_encode(json_encode([
        'sub' => $userId,
        'iat' => time(),
        'exp' => time() + $s_expire,
    ]));

	$signature = base64url_encode(
        hash_hmac('sha256', "$header.$payload", $MyOpt["jwtsecret"], true)
    );


    return "$header.$payload.$signature";
}
 

function verifyJWT($token)
{
	global $sql,$MyOpt;


	$ses=explode(".",$token);

	$b64_header=(isset($ses[0])) ? $ses[0] : "";
	$b64_payload=(isset($ses[1])) ? $ses[1] : "";
	$b64_sign=(isset($ses[2])) ? $ses[2] :"";

	$my_sign = base64url_encode(
        hash_hmac('sha256', "$b64_header.$b64_payload", $MyOpt["jwtsecret"], true)
    );


	$data=array(
		"uid"=>0,
		"status"=>401,
		"message"=>"Bad signature",
	);

	if ($my_sign==$b64_sign)
	{
		$payload=json_decode(base64_decode($b64_payload),true);
		$data["uid"]=(isset($payload["sub"])) ? $payload["sub"] : 0;
		$data["status"]=200;
		$data["message"]="Token accepted";
		$data["expire"]=(isset($payload["exp"])) ? $payload["exp"] : 0;
	}

	return $data;
}

function generateRefreshToken($gl_uid,$expire)
{
	$refreshTokenRaw=generateToken($gl_uid,$expire*60*24,"token");
	$expiresAt = date('Y-m-d H:i:s', strtotime('+'.$expire.' days'));
	
	setcookie('t_auth', $refreshTokenRaw, [
        'expires'  => strtotime($expiresAt),
        'path'     => '/api/v1/admin/auth',    // Restreint aux endpoints d'auth seulement
        'httponly'  => true,           			// ← Très important !
        'secure'   => true,
        'samesite' => 'Strict',
    ]);

	return ($refreshTokenRaw!="") ? true : false;
}

function generateToken($gl_uid,$expire,$base)
{
	global $sql,$MyOpt;

	$TokenRaw  = bin2hex(random_bytes(32));
	$TokenHash = hash('sha256', $TokenRaw);

	$expiresAt = date('Y-m-d H:i:s', strtotime('+'.$expire.' minutes'));
    $deviceInfo = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
	$client_ip=$_SERVER[$MyOpt["ipfield"]];

	$query="INSERT INTO ".PREFIX_TBL."_".$base." SET uid=".$gl_uid.", token='".$TokenHash."', uid_creat='".$gl_uid."',uid_maj='".$gl_uid."',dte_creat='".now()."',dte_maj='".now()."', dte_expire='".$expiresAt."', client_ip='".$client_ip."'";
	$myid=$sql->Insert($query);

	return $TokenRaw;
}

function verifyToken($token,$base,$expire=false)
{
	global $sql,$MyOpt;

	$query="SELECT id,uid FROM ".PREFIX_TBL."_".$base." WHERE token='".hash('sha256', $token)."' AND actif='oui' AND dte_expire>'".now()."'";
	$res = $sql->QueryRow($query);

	if ((isset($res["id"])) && ($res["id"]>0))
	{
		if ($expire)
		{
			$query="UPDATE ".PREFIX_TBL."_".$base." SET actif='non', dte_maj='".now()."' WHERE id='".$res["id"]."'";
			$sql->Update($query);	
		}

		return $res["uid"];
	}
	else
	{
		return -1;
	}
}

function clearSessionCookie(): void {
    setcookie('t_session', '', [
        'expires'  => 1,
        'path'     => '/',
        'httponly'  => true,
        'secure'   => true,
        'samesite' => 'Strict',
    ]);
}

function clearRefreshCookie(): void {
	global $MyOpt,$gl_uid;

	if (isset($_COOKIE["t_auth"]))
	{

		$token=$_COOKIE["t_auth"];
		$query="SELECT id FROM ".PREFIX_TBL."_token WHERE token='".hash('sha256', $token)."'";
		$res = $sql->QueryRow($query);

		if ((isset($res["id"])) && ($res["id"]>0))
		{
			$query="UPDATE ".PREFIX_TBL."_token SET actif='non' WHERE token='".hash('sha256', $token)."', uid_maj='".$gl_uid."',dte_maj='".now()."'";
			$sql->Update($query);
		}
	}

	setcookie('t_auth', '', [
        'expires'  => 1,
        'path'     => '/api/v1/admin/auth',
        'httponly'  => true,
        'secure'   => true,
        'samesite' => 'Strict',
    ]);

}


// Charge un template
function LoadTemplate($tmpl,$mymod="",$custom=true)
{ global $tabLang;
	$t=MyRep($tmpl.".html",$mymod,$custom);
	if (file_exists($t))
	{
		$v=2;
	}
	else
	{
		$v=1;
		$t=MyRep($tmpl.".htm",$mymod,$custom);
		if (!file_exists($t))
		{
			$t=MyRep("empty.htm","default");
		}
	}


	$tmpl = new XTemplate ($t);

	if ($v==2)
	{
		$tmpl->tag_start_delim="{%";
		$tmpl->tag_end_delim="%}";
	}

	foreach ($tabLang as $key=>$val)
	{
		$tmpl->assign($key, $val);
	}

	return $tmpl;
}

function getInt($var)
{
	return is_numeric($var) ? (int) $var : 0;
}
function getDecimal($var)
{
	$var= ($var=="") ? "0.00" : $var;
	return is_numeric($var) ? $var : "0.00";
}



// Affiche un temps en minute en heures/minutes
function AffTemps($tps=0,$short="yes") {
	$tps=getInt($tps);
	$th=floor(abs($tps)/60);
	$tm=abs($tps)-$th*60;
	$tm=substr("00",0,2-strlen($tm)).$tm;

	if (($th>0) && ($short=="full"))
	{
		if ($th>24)
		{
			$td=floor(abs($tps)/(24*60));
			$th=floor((abs($tps)-$td*24*60)/60);
			$tm=$tps-$td*24*60-$th*60;

			$th=substr("00",0,2-strlen($th)).$th;
			$tm=substr("00",0,2-strlen($tm)).$tm;

			return (($tps<0) ? "-" : "").$td."j ".$th."h ".$tm;
		}
		else
		{
			return (($tps<0) ? "-" : "").$th."h ".$tm;
		}
	}
	else if (($th>0) || ($short=="no"))
	  { return (($tps<0) ? "-" : "").$th."h ".$tm; }
	else
	  { return (($tps<0) ? "-" : "").$tm."min"; }
}

// Transforme un temps en minute
function CalcTemps($tps,$short=true)
{
	if ( (preg_match("/^([0-9][0-9])([0-9][0-9])$/",$tps,$m)) && ($short) )
	{
		$t=$m[1]*60+$m[2];
	}
	else if (preg_match("/^([0-9]?[0-9]):([0-9][0-9])$/",$tps,$m))
	{
		$t=$m[1]*60+$m[2];
	}
	else if (preg_match("/^([0-9]*?[0-9])h[ ]?([0-9]?[0-9])$/",$tps,$m))
	{
		$t=$m[1]*60+$m[2];
	}
	else if (preg_match("/^([0-9]?[0-9])j[ ]?([0-9]?[0-9]?)h?[ ]?([0-9]?[0-9]?)$/",$tps,$m))
	{
		$t=$m[1]*60*24+$m[2]*60+$m[3];
	}
	else if (preg_match("/^([0-9]*?[0-9])h$/",$tps,$m))
	{
		$t=$m[1]*60;
	}
	else if (preg_match("/^([0-9]*?[0-9])m(in)?$/",$tps,$m))
	{
		$t=$m[1];
	}
	else if (is_numeric($tps))
	{
		$t=$tps;
	}
	else
	{
		$t=0;
	}
	
	return $t;
}


// Transforme une date en format SQL
function date2sql($date) {
	if (preg_match("/^[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}$/",$date))
	  { return $date; }

  $d = preg_replace('/^([0-9]{1,2})\/([0-9]{1,2})\/([0-9]{2,4})$/','\\3-\\2-\\1', $date);
  if ($d == $date) { $d = preg_replace('/^([0-9]{1,2})-([0-9]{1,2})-([0-9]{2,4})$/','\\3-\\2-\\1', $date); }
  if ($d == $date) { $d = preg_replace('/^([0-9]{1,2}).([0-9]{1,2}).([0-9]{2,4})$/','\\3-\\2-\\1', $date); }
  if ($d == $date) { $d = preg_replace('/^([0-9]{2,4})\/([0-9]{1,2})\/([0-9]{1,2})$/','\\1-\\2-\\3', $date); }
  if ($d == $date) { $d = preg_replace('/^([0-9]{2,4}).([0-9]{1,2}).([0-9]{1,2})$/','\\1-\\2-\\3', $date); }
  if ($d == $date) { $d = preg_replace('/^([0-9]{4})-([0-9]{1,2})-([0-9]{1,2}) ?([0-9:]*)?$/','\\1-\\2-\\3', $date); }
  if ($d == $date) { $d = preg_replace('/^([0-9]{1,2})\/([0-9]{1,2})\/([0-9]{2,4}) ?([0-9:]*)?$/','\\3-\\2-\\1', $date); }
  if (($d == $date) && ($date != '')) { $d = "nok"; }
  return $d;
}

function extractDate($date)
{
	return date("Y-m-d",strtotime($date));
}

// Transforme une date SQL en date jj/mm/aaaa
function sql2date($date,$aff="") {
	if ($aff=="jour")
	  { return preg_replace('/^([0-9]{2,4})-([0-9]{1,2})-([0-9]{1,2}) ?[^$]*$/','\\3/\\2/\\1', $date); }
	else if ($aff=="nosec")
	  { return preg_replace('/^([0-9]{2,4})-([0-9]{1,2})-([0-9]{1,2}) ([0-9]*):([0-9]*):([0-9 ]*)$/','\\3/\\2/\\1 \\4:\\5', $date); }
	else if ($aff=="heure")
	  {
			$h=preg_replace('/^([0-9]{2,4})-([0-9]{1,2})-([0-9]{1,2}) ([0-9]{1,2}):?([0-9]{1,2})?:?([0-9]{1,2})?$/','\\4', $date);
			$m=preg_replace('/^([0-9]{2,4})-([0-9]{1,2})-([0-9]{1,2}) ([0-9]{1,2}):?([0-9]{1,2})?:?([0-9]{1,2})?$/','\\5', $date);
	  	return $h.(($m!="") ? ":$m" : ":00");
	  }
	else
	  { return preg_replace('/^([0-9]{2,4})-([0-9]{1,2})-([0-9]{1,2})([0-9: ]*)$/','\\3/\\2/\\1\\4', $date); }
}

// Transforme une date SQL en heure hh:mm
function sql2time($date,$aff="") {
	if ($aff=="nosec")
	  { return preg_replace('/^([0-9]{2,4})-([0-9]{1,2})-([0-9]{1,2}) ([0-9]*):([0-9]*):([0-9]*)$/','\\4:\\5', $date); }
	else
	  { return preg_replace('/^([0-9]{2,4})-([0-9]{1,2})-([0-9]{1,2}) ([0-9]*):([0-9]*):([0-9]*)$/','\\4:\\5:\\6', $date); }
}


// Calcul le nombre de secondes entre deux dates
function date_diff_txt($date1, $date2)
{
	if (($date2=="") || ($date1==""))
	{ 
		return 0;
	}
	$s = strtotime($date2)-strtotime($date1);
	return $s;
}

// Calcul le nombre de jours entre deux dates
function date_diff_day($date1, $date2)
{
	if (($date2=="") || ($date1==""))
	{ 
		return 0;
	}
	$s = floor((strtotime($date2)-strtotime($date1))/(3600*24));
	return $s;
}


// Ajoute un nombre de jour à une date
function CalcDate($dte, $n)
{
		return date("Y-m-d",mktime(0, 0, 0, date("n",strtotime($dte)), date("j",strtotime($dte))+$n, date("Y",strtotime($dte))));
}	


function CheckSearch($tab,$search)
{
	// Check if a value is contain in an array
	foreach($tab as $i=>$d)
	{
		if (preg_match("/".$search."/i",$d))	
		{
			return true;
		}
	}
	return false;
}



// ---------------------------------------------------------------------

// Envoie un email à partir d'un template en base
function SendMailFromFile($from,$to,$tabcc,$subject="",$tabvar=array(),$name="",$files="",$dest="mail")
{ global $sql,$mod,$MyOpt,$gl_uid;
	$q="SELECT * FROM ".PREFIX_TBL."_mailtmpl WHERE nom='".$name."'";
	$res=$sql->QueryRow($q);

	if ((isset($res["id"])) && ($res["id"]>0))
	{
	}
	else
	{
		error_log("No template found");
		return false;
	}
	
	if ($res["titre"]!="")
	{
		$subject=$res["titre"];
	}

	if ($subject=="")
	{
		$subject="Notification";
	}

	$mail=$res["corps"];
	foreach($tabvar as $p=>$d)
	{
		$mail=str_replace("{".$p."}",$d,$mail);
	}
	
	if ($dest=="actualite")
	{
		$t=array(
			"titre"=>addslashes($subject),
			"message"=>addslashes($mail),
			"mail" =>"non",
			"uid_creat"=>$gl_uid,
			"dte_creat"=>now(),
			"uid_maj"=>$gl_uid,
			"dte_maj"=>now(),
		);

		$sql->EditPrep("actualites",PREFIX_TBL."_actualites",0,$t);

		return true;
	}
	else
	{
		$mail.="\n\n-Email envoyé à partir du site ".$MyOpt["site_title"]."-";
		$mail=nl2br($mail);
		return MyMail($from,$to,$tabcc,$subject,$mail,"",$files);
	}
}

// ---------------------------------------------------------------------


// Envoie d'un email
function MyMail($from,$to,$tabcc,$subject,$message,$headers="",$files="")
{ global $MyOpt;

	if (is_array($from))
	{
		$me=$from["name"];
		$fromadd=$from["mail"];
		$txtfrom=$from["mail"];
	}
	else
	{
		if ($from=="") { $from = $MyOpt["from_email"]; }

		preg_match("/^([^@]*)@([^$]*)$/",$from,$t);
		$me=$t[0];
		$fromadd=$from;
		$txtfrom=$from;
	}

	$txtcc="";
	if ((is_array($tabcc)) && (count($tabcc)>0))
	{
		$txtcc=implode(",",$tabcc);
	}

	if ($MyOpt["sendmail"]!="on") { myPrint("From:".$txtfrom." - To:".$to." - Cc:".$txtcc." - Subject:".$subject); return false; }

	//Create a new PHPMailer instance
	$mail = new PHPMailer;
	$mail->SMTPDebug = 0;

	if ($MyOpt["mail"]["smtp"]=="on")
	{
		// Set PHPMailer to use SMTP transport
		$mail->isSMTP();

		$mail->SMTPOptions = array(
			'ssl' => array(
				'verify_peer' => false,
				'verify_peer_name' => false,
				'allow_self_signed' => true
			)
		);

		//Set the hostname of the mail server
		$mail->Host = $MyOpt["mail"]["host"];
		//Set the SMTP port number - likely to be 25, 465 or 587
		$mail->Port = $MyOpt["mail"]["port"];

		if ($MyOpt["mail"]["ssl"]=="on")
		{
			$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
		}
		else if ($MyOpt["mail"]["ssl"]=="tls")
		{
			$mail->SMTPSecure = 'tls';
		}

		// Do not close connection to SMTP
		$mail->SMTPKeepAlive = true;
		//Whether to use SMTP authentication
		$mail->SMTPAuth = false;
		if ($MyOpt["mail"]["username"]!="")
		{
			$mail->SMTPAuth = true;
			//Username to use for SMTP authentication
			$mail->Username = $MyOpt["mail"]["username"];
			//Password to use for SMTP authentication
			$mail->Password = $MyOpt["mail"]["password"];
		}

	}
	else
	{
		$mail->isSendmail();
	}

	//Set who the message is to be sent from
	$mail->setFrom($MyOpt["from_email"], $me);
	//Set an alternative reply-to address
	$mail->addReplyTo($fromadd, "");
	//Set who the message is to be sent to
	$mail->addAddress($to);

	if ((is_array($tabcc)) && (count($tabcc)>0))
	{
		foreach($tabcc as $i=>$m)
		{
			$mail->addCC($m);
		}
	}
	
	//Set the subject line
	$mail->CharSet = 'UTF-8';
	$mail->Subject = $subject;

	$mail->msgHTML($message);
	$mail->AltBody = strip_tags($message);

	if (is_array($files))
	{
		foreach($files as $i=>$d)
		{
			if ($d["type"]=="text")
			{
				$mail->AddStringAttachment($d["data"],$d["nom"]);
			}
			else if ($d["type"]=="file")
			{
				$mail->AddAttachment($d["data"],$d["nom"]);
			}
		}
	}

	//send the message, check for errors
	return $mail->send();
}


function SendMail($From,$To,$Cc,$Subject,$Text,$Html,$AttmFiles)
{
	affInformation("*Fonction SendMail supprimée*","warning");
}



// ---------------------------------------------------------------------



/* **** Fonction d'affichage d'un tableau ****

	$tab	Tableau contenant l'ensemble des entrées à afficher, chaque ligne est constituée d'un tableau
		par ex $tab[0]["nom"]="Produit 1"; $tab[0]["statut"]="OK"; $tab[0]["id"]="104"; $tab[0]["type"]="P";
		       $tab[1]["nom"]="Produit 2"; $tab[1]["statut"]="NOK"; $tab[1]["id"]="97"; $tab[1]["type"]="P";
		       ...
	$varaff	Tableau ou liste (séparé par des virgules) des champs à afficher
		par ex $varaff="nom,statut";
	
	$varlar	Tableau ou liste (séparé par des virgules) de la largeur de chaque colonne
		par ex $varlar="350,50";
	
	$order	Nom du champs sur lequel va être trié la sortie (default sélectionne le résultat de la fonction AffProduit)
		par ex $order="nom";
	
	$vartitre Tableau ou liste (séparé par des virgules) indiquant le nom à afficher en haut de chaque colonne
		par ex $vartitre="Produit,Statut";

	$valign	Alignement du texte dans les cellules (top, middle, bottom)
	
	$sens	Sens pour le trie des colonnes 'i' -> normal, 'd' -> inversé

	$skey	Si 'yes' test l'appuye de touche pour le raccourcis clavier

	Les exemples donnerait la sortie suivante :
		Produit		Statut

		Produit1	OK
		Produit2	NOK
*/


function AfficheTableau($tabValeur,$tabTitre=array(),$order="",$trie="",$url="",$start=0,$limit=-1,$nbline=0,$showicon="",$id="")
  {global $mod,$rub,$MyOpt,$tabLang;
	// $ret ="\n<table id='mytable' class='tableauAff' width'100%'>\n";
	$idtbl=($id!="") ? $id : uniqid("tbl_");
	$ret ="\n";
	$ret.="<div class='table-responsive'><table id='".$idtbl."' class='table table-hover'>\n";

	$ret.="<thead><tr>";
	$nb=1;

	if (is_array($order))
	{
		$taborder=$order;
	}
	else
	{
		$taborder=array();
		$taborder[$order]=(($trie=="d") ? "asc" : "desc");
	}
	
	$page=$_SERVER["SCRIPT_NAME"]."?mod=$mod&rub=$rub";

	if (!is_array($tabTitre))
	{
	  	$tabTitre=array();
	  	foreach($tabValeur[0] as $name=>$t)
	  	{
	  	  	$tabTitre[$name]["aff"]=$name;
	  	}
	}
	$affsub=0;
	$sub="<tr>";
	$subb="<tr>";
	$affsubb=0;
  	foreach($tabTitre as $name=>$v)
	{
		if (!isset($v["align"]))
		{
			$tabTitre[$name]["align"]="center";
			$v["align"]="center";
		}
		if (!isset($v["mobile"]))
		{
			$tabTitre[$name]["mobile"]="";
			$v["mobile"]="";
		}
		if (!isset($v["width"]))
		{
			$v["width"]=0;
		}

		if ($v["aff"]=="<line>")
		{
			if ((!isset($v["width"])) || (!is_numeric($v["width"])))
			{
				$v["width"]=1;
			}
			$ret.="<th style='width:".$v["width"]."px; border-left: 1px solid black;'".(($v["mobile"]=="no") ? " class='noMobile'" :"").">";
			$sub.="<th style='border-left: 1px solid black;'".(($v["mobile"]=="no") ? " class='noMobile'" :"")."></th>";
			$subb.="<th style='border-left: 1px solid black;'".(($v["mobile"]=="no") ? " class='noMobile'" :"")."></th>";
		}
		else
		{
			$ret.="<th ".(($v["width"]>0) ? "width='".$v["width"]."'" : "")." ".(($v["align"]!="") ? " align='".$v["align"]."'" : "").(($v["mobile"]=="no") ? " class='noMobile'" :"").">";
			// $ret.="<b><a href='$page&order=$name&trie=d".(($url!="") ? "&$url" : "")."&ts=0'>".$v["aff"]."</a></b>";
			$ret.=$v["aff"];
			$sub.="<th align='".$v["align"].(($v["mobile"]=="no") ? " class='noMobile'" :"")."'>".((isset($v["sub"])) ? $v["sub"] : "")."</th>";
			$subb.="<th align='".$v["align"].(($v["mobile"]=="no") ? " class='noMobile'" :"")."'>".((isset($v["bottom"])) ? $v["bottom"] : "")."</th>";
		}
		if (isset($v["sub"]))
		{
			$affsub=1;
		}
		if (isset($v["bottom"]))
		{
			$affsubb=1;
		}
		
		$ret.="</th>";
		$nb++;
	}
	$ret.="</tr></thead>\n";
	$sub.="</tr>";
	$subb.="</tr>";

	if ($affsub==1)
	{
		$ret.=$sub;
	}

	$ret.="<tbody>\n";
	
	if (is_array($tabValeur))
	  {
		$ii=0;

		foreach($tabValeur as $i=>$val)
		{ 
			$ret.="<tr";
			$ret.=(($showicon!="") ? " class='action'" : "");
			$ret.=">";
	
			foreach($tabTitre as $name=>$v)
			{
				if (!isset($val[$name]["val"]))
				{
					$val[$name]["val"]="";
				}
				if (!isset($val[$name]["color"]))
				{
					$val[$name]["color"]="";
				}
				if ((!isset($val[$name]["aff"])) || ($val[$name]["aff"]==""))
				{
					$val[$name]["aff"]=$val[$name]["val"];
				}
				if (!isset($val[$name]["align"]))
				{
					$val[$name]["align"]="";
				}
	

				if ("*".$val[$name]["val"]=="*<line>")
				{
					// echo "'".$val[$name]["val"]."'";
					$ret.="<td style='border-left: 1px solid black;'".(($v["mobile"]=="no") ? " class='noMobile'" :"")."></td>";
				}
				else
				{
					$ret.="<td data-sort='".str_replace("'","_",$val[$name]["val"])."' ";
					$ret.="class='".(($val[$name]["align"]!="") ? "dt-".$val[$name]["align"] : "").(($v["mobile"]=="no") ? " noMobile" :"")."' ";
					$ret.=(($val[$name]["color"]!="") ? " style='background-color:#".$val[$name]["color"].";'" : "").">";
					$ret.=$val[$name]["aff"];
					$ret.="</td>";
				}
			}
			$ret.="</tr>\n";
			$ii=$ii+1;
		}
	}
	
	if ($affsubb==1)
	{
		$ret.="<tfoot>";
		$ret.=$subb;
		$ret.="</tfoot>";
	}
	$ret.="</tbody>\n";
	$ret.="</table></div>\n";

	$ret.="<script type='text/javascript' src='".$MyOpt["host"]."/core/external/jquery/datatables.v3.js'></script>";

	$ret.="<script>";
	$ret.="$(document).ready(function() {";
	$ret.="$('#".$idtbl."').DataTable({";

	if ($limit<0)
	{
		$limit=count($tabValeur);
	}

// $limit.',10, 25, 50, 75, 100
	$lstLimit="";
	$tabLimit=array(10,25,50,75,100);
	$s="";
	$ok=0;
	foreach($tabLimit as $i=>$l)
	{
		if (($limit<$l) && ($ok==0))
		{
			$lstLimit.=$s.$limit;
			$s=",";
			$ok=1;
		}
		$lstLimit.=$s.$l;
		$s=",";
	}
	if ($limit>100)
	{
		$lstLimit.=$s.$limit;
	}

	// $ret.='    "language": { ';
	// $ret.='       "paginate": { "first":"Début","last":"Fin","next":"Suivant","previous":"Précédent" },';
	// $ret.='       "search": "Rechercher:",';
	// $ret.='       "lengthMenu":     "Affiche _MENU_ ligne(s)",';
	// $ret.='   	  "loadingRecords": "Chargement...",';
	// $ret.='       "processing":     "Mise en page...",';
	// $ret.='       "emptyTable":     "Pas de donnée disponible",';
	// $ret.='       "info":           "Affiche les lignes de _START_ à _END_ sur _TOTAL_",';
 	// $ret.='       "infoEmpty":      "Affiche 0 ligne",';
	// $ret.='       "infoFiltered":   "(filtered from _MAX_ total entries)",';
	// $ret.='    },';
	// $ret.='    "pageLength": '.$limit.',';
	// $ret.='    "lengthMenu": [ '.$lstLimit.' ],';


	$ret.='    "language": { ';
	$ret.='       "paginate": { "first":"'.$tabLang["lang_tab_first"].'","last":"'.$tabLang["lang_tab_last"].'","next":"'.$tabLang["lang_tab_next"].'","previous":"'.$tabLang["lang_tab_previous"].'" },';
	$ret.='       "search": "'.$tabLang["lang_tab_search"].':",';
	$ret.='       "lengthMenu":     "'.$tabLang["lang_tab_lengthmenu"].'",';
	$ret.='   	  "loadingRecords": "'.$tabLang["lang_tab_loading"].'...",';
	$ret.='       "processing":     "'.$tabLang["lang_tab_processing"].'...",';
	$ret.='       "emptyTable":     "'.$tabLang["lang_tab_emptytable"].'",';
	$ret.='       "info":           "'.$tabLang["lang_tab_info"].'",';
 	$ret.='       "infoEmpty":      "'.$tabLang["lang_tab_infoempty"].'",';
 	$ret.='       "zeroRecords":      "'.$tabLang["lang_tab_zerorecord"].'",';
	$ret.='       "infoFiltered":   "('.$tabLang["lang_tab_infofiltered"].')",';
	$ret.='    },';
	$ret.='    "pageLength": '.$limit.',';
	$ret.='    "lengthMenu": [ '.$lstLimit.' ],';



	$ret.='    "columns": [';
	$o="";
	$i=0;
	$o='   "order": [';
	foreach($tabTitre as $name=>$t)
	{
		$ret.='{ "name": "'.$name.'"},';
		if (isset($taborder[$name]))
		{
			$o.='["'.$i.'","'.$taborder[$name].'"],';
			// ["'.$i.'", "'.(($trie=="d") ? "asc" : "desc").'" ]]';
		}
		$i=$i+1;
	}
	$o.="]";
	$ret.='],';
	$ret.=$o;

	$ret.="})"; 
	$ret.="});";
	$ret.="$(document).ready(function() { $('#".$idtbl."').css('opacity',1); });"; 
	$ret.="</script>";

	return $ret;
  }

function TrieVal ($a, $b)
{
	global $order;
	if (!isset($a[$order]["val"]))
	{
		return 1;
	}
	if (!isset($b[$order]["val"]))
	{
		return 1;
	}

	if (strtolower($a[$order]["val"]) == strtolower($b[$order]["val"]))
	  { return 0; }
	else if (strtolower($a[$order]["val"]) < strtolower($b[$order]["val"]))
	  { return -1; }
	else
	  { return 1; }
//	return (strtolower($a[$order]["val"]) < strtolower($b[$order]["val"])) ? -1 : 1;
}
function TrieValInv ($a, $b)
  { global $order;
//	return (strtolower($a[$order]["val"]) < strtolower($b[$order]["val"])) ? 1 : -1;
	if (strtolower($a[$order]["val"]) == strtolower($b[$order]["val"]))
	  { return ""; }
	else if (strtolower($a[$order]["val"]) < strtolower($b[$order]["val"]))
	  { return 1; }
	else
	  { return -1; }
  }


/* **** Fonction d'affichage d'un tableau avec filtre ****

*/

function AfficheTableauRemote($tabTitre,$url,$order="",$trie="d",$search=true,$nbline=25,$idtbl="")
{
	global $mod,$rub,$MyOpt,$tabLang;

	if ($idtbl=="")
	{
		$idtbl=uniqid("tbl_");
	}
	$ret ="\n<div class='table-responsive'><table id='".$idtbl."' class='table table-hover '>\n";

	$ret.="<thead><tr>";

	if (!is_array($tabTitre))
	{
	  	$tabTitre=array();
	  	foreach($tabValeur[0] as $name=>$t)
	  	{
	  	  	$tabTitre[$name]["aff"]=$name;
	  	}
	}

  	foreach($tabTitre as $name=>$v)
	{
		if (!isset($v["align"]))
		{
			$tabTitre[$name]["align"]="center";
			$v["align"]="center";
		}
		if (!isset($v["mobile"]))
		{
			$tabTitre[$name]["mobile"]="";
			$v["mobile"]="";
		}

		if ($name==$order)
		{
			$ret.="<th width='".$v["width"]."'".(($v["align"]!="") ? " align='".$v["align"]."'" : "").(($v["mobile"]=="no") ? " class='noMobile'" :"").">";
			$ret.=$v["aff"];
		}
		else if ($v["aff"]=="<line>")
		{
			if ((!isset($v["width"])) || (!is_numeric($v["width"])))
			{
				$v["width"]=1;
			}
			$ret.="<th style='width:".$v["width"]."px; border-left: 1px solid black;'".(($v["mobile"]=="no") ? " class='noMobile'" :"").">";
		}
		else
		{
			$ret.="<th ".((isset($v["width"])) ? "width='".$v["width"]."'" : "").(($v["align"]!="") ? " align='".$v["align"]."'" : "").(($v["mobile"]=="no") ? " class='noMobile'" :"").">";
			$ret.=$v["aff"];
		}
		if (isset($v["sub"]))
		{
			$affsub=1;
		}
		if (isset($v["bottom"]))
		{
			$affsubb=1;
		}
		
		$ret.="</th>";
	}
	$ret.="</tr></thead>\n";


	$ret.="<tbody>\n";

	$ret.="</tbody>\n";
	$ret.="</table></div>\n";

	$ret.="<script type='text/javascript' src='".$MyOpt["host"]."/core/external/jquery/datatables.v3.js'></script>";

	$ret.="<script>";
	$ret.='$(document).ready(function() {';
	$ret.='  $("#'.$idtbl.'").DataTable({';
	if (!$search)
	{
		$ret.='"searching": false,';
	}

	$limit=$nbline;

	// $limit.',10, 25, 50, 75, 100
	$lstLimit="";
	$tabLimit=array(10,25,50,75,100);
	$s="";
	$ok=0;
	foreach($tabLimit as $i=>$l)
	{
		if (($limit<$l) && ($ok==0))
		{
			$lstLimit.=$s.$limit;
			$s=",";
			$ok=1;
		}
		$lstLimit.=$s.$l;
		$s=",";
	}
	if ($limit>100)
	{
		$lstLimit.=$s.$limit;
	}
	
	$ret.='    "language": { ';
	$ret.='       "paginate": { "first":"'.$tabLang["lang_tab_first"].'","last":"'.$tabLang["lang_tab_last"].'","next":"'.$tabLang["lang_tab_next"].'","previous":"'.$tabLang["lang_tab_previous"].'" },';
	$ret.='       "search": "'.$tabLang["lang_tab_search"].':",';
	$ret.='       "lengthMenu":     "Affiche _MENU_ ligne(s)",';
	$ret.='   	  "loadingRecords": "'.$tabLang["lang_tab_loading"].'...",';
	$ret.='       "processing":     "'.$tabLang["lang_tab_processing"].'...",';
	$ret.='       "emptyTable":     "'.$tabLang["lang_tab_emptytable"].'",';
	$ret.='       "info":           "'.$tabLang["lang_tab_info"].'",';
 	$ret.='       "infoEmpty":      "'.$tabLang["lang_tab_infoempty"].'",';
 	$ret.='       "zeroRecords":      "'.$tabLang["lang_tab_zerorecord"].'",';
	$ret.='       "infoFiltered":   "('.$tabLang["lang_tab_infofiltered"].')",';
	$ret.='    },';
	$ret.='    "pageLength": '.$limit.',';
	$ret.='    "lengthMenu": [ '.$lstLimit.' ],';
	$ret.='    "processing": true,';
    $ret.='    "serverSide": true,';
    $ret.='    "ajax": "'.$url.'",'."\n";

	
	$align="";
	$columns="";
	$columnDefs="";
	$ordercol="";
	$i=0;
	foreach($tabTitre as $name=>$t)
	{
		$columns.='{ "data": "'.$name.'"},';
		if (($name==$order) && ($trie!="none"))
		{
			$ordercol.='[ '.$i.', "'.(($trie=="d") ? "asc" : "desc").'" ]';
		}

		$columnDefs.='{"targets":'.$i.', "render": function ( data, type, row, meta ) { if ((row._link) && (row._link.'.$name.')) { return row._link.'.$name.'; } else { return data; } }, '.(((isset($t["calign"])) && ($t["calign"]=="right")) ? '"className": "dt-right",' : '').' '.(((isset($t["order"])) && ($t["order"]=="no")) ? '"orderable": false,' : '').'},';
		$i=$i+1;
	}


	$ret.='    "columns": ['.$columns.' ],'."\n";

	$ret.='   "order": ['.$ordercol.'],'."\n";
	$ret.='   "columnDefs":['.$columnDefs.'],'."\n";

	$ret.='   });';
	$ret.='});';
	$ret.="</script>";

	return $ret;
}

function AfficheTableauFiltre($tabValeur,$tabTitre="",$order="",$trie="",$url="",$start=0,$limit=0,$nbline=0,$affsearch=false,$sort=true,$showicon="")
{
	global $mod,$rub,$tabsearch,$MyOpt;
	$ls="";
	if (is_array($tabsearch))
	{
		foreach ($tabsearch as $v=>$d)
		{
			if ($d!="")
			{
				$ls.="&tabsearch[".$v."]=".$d;
			}
		}
	}

	$ret ="\n<div class='table-responsive'><table class='table table-hover datatable'>\n";

	$ret.="<tr class='t-header'>";
	$nb=1;
	
	$page=$MyOpt["host"]."/".$mod."/".$rub;

	if (!is_array($tabTitre))
	{
	  	$tabTitre=array();
	  	foreach($tabValeur[0] as $name=>$t)
		{
	  	  	$tabTitre[$name]["aff"]=$name;
	  	}
	}

	$sub="<tr>";
	$affsub=0;
	$subb="<tr>";
	$affsubb=0;
	$search="<tr>";

  	foreach($tabTitre as $name=>$v)
	{
		if (!isset($v["align"]))
		{
			$tabTitre[$name]["align"]="center";
			$v["align"]="center";
		}
		if (!isset($v["width"]))
		{
			$tabTitre[$name]["width"]=1;
			$v["width"]=1;
		}
		if (!isset($v["mobile"]))
		{
			$tabTitre[$name]["mobile"]="";
			$v["mobile"]="";
		}
		
		if ($name==$order)
		{
			$ret.="<th width='".$v["width"]."'".(($v["align"]!="") ? " align='".$v["align"]."'" : "").(($v["mobile"]=="no") ? " class='noMobile'" :"").">";
			if ($sort)
			{
				$ret.="<b><a href='".$page."?order=$name&trie=".(($trie=="d") ? "i" : "d").(($url!="") ? "&$url" : "")."&ts=0".$ls."'>".$v["aff"]."</a></b>";
			}
			else
			{
				$ret.="<b>".$v["aff"]."</b>";
			}
		  	$ret.=" <i class='mdi mdi-arrow-".(($trie=="d") ? "up" : "down")."'></i><input type='hidden' name='trie' value='".$trie."'><input type='hidden' name='order' value='".$order."'>";
			$sub.="<th align='".$v["align"]."'>".((isset($v["sub"])) ? $v["sub"] : "").(($v["mobile"]=="no") ? " class='noMobile'" :"")."</th>";
			$subb.="<th align='".$v["align"]."'>".((isset($v["bottom"])) ? $v["bottom"] : "").(($v["mobile"]=="no") ? " class='noMobile'" :"")."</th>";
			$search.="<th><input type='text' class='form-control'  name='tabsearch[".$name."]' value='".((isset($tabsearch[$name])) ? $tabsearch[$name] : '').(($v["mobile"]=="no") ? " class='noMobile'" :"")."' OnChange='document.getElementById(\"form_tableau\").submit();'></th>";
		}
		else if ($v["aff"]=="<line>")
		{
			$ret.="<th style='width:".$v["width"]."px; border-right: ".$v["width"]."px solid black; '>";
			$sub.="<th style='border-right: 1px solid black;'></th>";
			$subb.="<th style='border-right: 1px solid black;'></th>";
			$search.="<th style='border-right: 1px solid black;'></th>";
		}
		else
		{
			$ret.="<th width='".$v["width"]."'".(($v["align"]!="") ? " align='".$v["align"]."'" : "").(($v["mobile"]=="no") ? " class='noMobile'" :"").">";
			if ($sort)
			{
				$ret.="<b><a href='".$page."?order=$name&trie=d".(($url!="") ? "&$url" : "")."&ts=0".$ls."'>".$v["aff"]."</a></b>";
			}
			else
			{
				$ret.="<b>".$v["aff"]."</b>";
			}
			$sub.="<th align='".$v["align"]."'>".((isset($v["sub"])) ? $v["sub"] : "").(($v["mobile"]=="no") ? " class='noMobile'" :"")."</th>";
			$subb.="<th align='".$v["align"]."'>".((isset($v["bottom"])) ? $v["bottom"] : "").(($v["mobile"]=="no") ? " class='noMobile'" :"")."</th>";
			$search.="<th><input type='text' class='form-control'  name='tabsearch[".$name."]' value='".((isset($tabsearch[$name])) ? $tabsearch[$name] : '').(($v["mobile"]=="no") ? " class='noMobile'" :"")."' OnChange='document.getElementById(\"form_tableau\").submit();'></th>";
		}
		if (isset($v["sub"]))
		{
			$affsub=1;
		}
		if (isset($v["subb"]))
		{
			$affsubb=1;
		}
		$ret.="</th>";
		$nb++;
	  }
	
	$ret.="</tr>\n";
	$sub.="</tr>";
	$subb.="</tr>";
	$search.="</tr>";

	if ($affsub==1)
	{
		$ret.=$sub;
	}
	
	if ($affsearch)
	{
		$ret.=$search;
	}

	if (is_array($tabValeur))
	{
		$ii=0;
	
		if ($limit=="")
		  { $limit=count($tabValeur); }

		foreach($tabValeur as $i=>$val)
		  { 
				$ret.="<tr";
				if ($showicon!="")
				{
					$ret.=" class='action'";
				}
				$ret.=">";

				foreach($tabTitre as $name=>$v)
				  {
					if ($val[$name]["val"]=="<line>")
					  {
						$ret.="<td style='border-right: ".$v["width"]."px solid black;'></td>";
					  }
					else
					  {
						$ret.="<td ".(((isset($val[$name]["align"])) && ($val[$name]["align"]!="")) ? " class='dt-".$val[$name]["align"]."'" : "").(($v["mobile"]=="no") ? " class='noMobile'" :"").">".(((!isset($val[$name]["aff"])) || ($val[$name]["aff"]=="")) ? $val[$name]["val"] : $val[$name]["aff"])."</td>";
					  }
				  }
				$ret.="</tr>\n";
			  }
			$ii=$ii+1;
//		  }
	  }

	if ($affsubb==1)
	{
		$ret.=$subb;
	}
	$ret.="</table></div>\n";

	// Affiche la liste des pages
	$nbtot=($nbline>0) ? $nbline : count($tabValeur);
	if ($nbtot>$limit)
	  {
		$lstpage="";
		$ii=1;
  	  	$t=0;
		$nbp=20;
		
		for($i=0; $i<$nbtot; $i=$i+$limit)
		  {
		  	if (($i<=$start) && ($i>$start-$limit))
		  	  {
		  	  	$lstpage.="<a href='$page&order=$order".(($trie!="") ? "&trie=$trie" : "").(($url!="") ? "&$url" : "")."&ts=$i".$ls."'>[$ii]</a> ";
		  	  	$t=0;
		  	  }
			else if ( (($i>$start-$nbp*$limit/2) && ($i<$start+$nbp*$limit/2)) || ($i>$nbtot-$limit) || ($i==0))
		  	  {
		  	  	$lstpage.="<a href='$page&order=$order".(($trie!="") ? "&trie=$trie" : "").(($url!="") ? "&$url" : "")."&ts=$i".$ls."'>$ii</a> ";
		  	  	$t=0;
		  	  }
		  	else if ($t==0)
		  	  {
		  	  	$lstpage.=" ... ";
				$t=1;
		  	  }
		  	$ii=$ii+1;
		  }

		$ret.="Pages : $lstpage<br />\n";
	  }


	return $ret;
  }	
  
  

function TrieProduit ($a, $b)
  {
	$a["nom_produit"]=preg_replace("/<[^>]*>/i","",$a["nom_produit"]);
	$b["nom_produit"]=preg_replace("/<[^>]*>/i","",$b["nom_produit"]);

	if (strtolower($a["nom_produit"]) == strtolower($b["nom_produit"]))
	  {
		$a["nom_produit2"]=preg_replace("/<[^>]*>/i","",$a["nom_produit2"]);
		$b["nom_produit2"]=preg_replace("/<[^>]*>/i","",$b["nom_produit2"]);
		if (strtolower($a["nom_produit2"]) == strtolower($b["nom_produit2"])) { return 0; }
		return (strtolower($a["nom_produit2"]) < strtolower($b["nom_produit2"])) ? -1 : 1;
	  }
	return (strtolower($a["nom_produit"]) < strtolower($b["nom_produit"])) ? -1 : 1;
  }

function TrieProduit2 ($a, $b)
  {
	$a["nom_produit"]=preg_replace("/<[^>]*>/i","",$a["nom_produit"]);
	$b["nom_produit"]=preg_replace("/<[^>]*>/i","",$b["nom_produit"]);

	if (strtolower($a["nom_produit"]) == strtolower($b["nom_produit"]))
	  {
		$a["nom_produit2"]=preg_replace("/<[^>]*>/i","",$a["nom_produit2"]);
		$b["nom_produit2"]=preg_replace("/<[^>]*>/i","",$b["nom_produit2"]);
		if (strtolower($a["nom_produit2"]) == strtolower($b["nom_produit2"])) { return 0; }
		return (strtolower($a["nom_produit2"]) < strtolower($b["nom_produit2"])) ? 1 : -1;
	  }
	return (strtolower($a["nom_produit"]) < strtolower($b["nom_produit"])) ? 1 : -1;
  }


// Calcul un dégradé de couleur
function CalcColor($color,$pour,$fcolor="FFFFFF")
  {
	$color2=str_replace('#','',$color);

	$rr=hexdec(substr($color2, 0, 2))*((100-$pour)/100)+hexdec(substr($fcolor, 0, 2))*($pour/100);
	if ($rr>254) { $rr=255; }
	$rr=strtoupper(dechex($rr));
	$rr=substr("00",0,2-strlen($rr)).$rr;

	$vv=hexdec(substr($color2, 2, 2))*((100-$pour)/100)+hexdec(substr($fcolor, 2, 2))*($pour/100);
	if ($vv>254) { $vv=255; }
	$vv=strtoupper(dechex($vv));
	$vv=substr("00",0,2-strlen($vv)).$vv;

	$bb=hexdec(substr($color2, 4, 2))*((100-$pour)/100)+hexdec(substr($fcolor, 4, 2))*($pour/100);
	if ($bb>254) { $bb=255; }
	$bb=strtoupper(dechex($bb));
	$bb=substr("00",0,2-strlen($bb)).$bb;

	$color2=$rr.$vv.$bb;
	return $color2;
  }


/* **** Complète une chaine de caractères ****

	$txt	Chaine à compléter
	$nb	Nb de caractères que doit comporter la chaine
	$car	Caractère de remplissage  
*/
function CompleteTxt($txt,$nb,$car)
  {
	$n=$nb-strlen($txt);
	if ($n<0) { $n=0; }
	$ret="";
	for ($i=0;$i<$nb;$i++) { $ret.=$car; }
	return substr($ret,0,$n).$txt;
  }

function InvCompleteTxt($txt,$car)
  {
	$n=-1;
	for ($i=0;$i<strlen($txt);$i++) { if ((substr($txt,$i,1)!=$car) && ($n==-1)) { $n=$i; } }
	return substr($txt,$n,strlen($txt)-$n);
  }


/* **** Return a chain with the first letter in uppercase ****
	$txt	Chain
*/

function UpperFirstLetter($txt)
  {
  	$t=strtoupper(substr($txt,0,1)).substr($txt,1,strlen($txt)-1);
  	return $t;
  }

function FatalError($txt,$msg="")
{ global $MyOpt,$tmpl_prg,$theme;
  	if (isset($tmpl_prg))
  	{
		$tmpl_prg->assign("style_url", $MyOpt["host"]."/".GenereStyle("default"));
		$tmpl_prg->assign("infos","$txt");
		$tmpl_prg->assign("error_message","<p>".$txt."</p><p>".$msg."</p>");
		$tmpl_prg->parse("main.aff_fatalerror");
		$tmpl_prg->parse("main");
		echo $tmpl_prg->text("main");
	}
	else
	{
		ApiUnauthorized($txt,$msg);
	}
	exit;			 
}

// API Errors

/*
ApiError(500,"Server Error","","");

ApiBadRequest("","");
ApiUnauthorized("","");
ApiForbiden("","");
ApiInternalError("","");
*/


function ApiError($code=500,$errorcode="Server Error",$error="",$msg="")
{
	header("HTTP/1.0 ".$code." ".$errorcode);

	$ret=array(
		"status"=>$code,
		"error"=>($error=="") ? $errorcode : $error,
		"message"=>$msg,
	);
	echo json_encode($ret);
	exit;			 
}

function ApiBadRequest($txt="Bad Request",$msg="")
{
	ApiError(400,"Bad Request",$txt,$msg);
}
function ApiUnauthorized($txt="Unauthorized access",$msg="Unauthorized")
{ 
	ApiError(401,"Unauthorized",$txt,$msg);
}
function ApiForbiden($txt="Forbidden access",$msg="Forbidden")
{
	ApiError(403,"Forbidden",$txt,$msg);
}

function ApiInternalError($txt="Internal Server Error",$msg="")
{ 
	ApiError(500,"Internal Server Error",$txt,$msg);
}


// Affiche une valeur au format xxx,yy
function AffMontant($val)
{
  	global $MyOpt;
	if (!is_numeric($val))
	{
		$val=0;
	}
  	preg_match("/([\-0-9]*)\.?([0-9]*)/i",round($val,2),$m);
	$ret=$m[1].",".$m[2].substr("00",0,2-strlen($m[2]));
	
	$ret=$ret." ".$MyOpt["devise"];
	
	return $ret;
}

// Duplique une chaine de caractères
function Duplique($txt,$nb)
  {
	$ret="";
	for($i=0;$i<$nb;$i++)
	  { $ret.=$txt; }
	return $ret;
  }

// Affiche la taille d'un fichier en human reading
function CalcSize($s)
{
	if ($s<1024)
	{
		return $s." octets";
	}
	else if ($s<1024*1024)
	{
		return floor($s/1024)." ko";
	}
	else if ($s<1024*1024*1024)
	{
		return floor($s/1024/1024)." Mo";
	}
	else if ($s<1024*1024*1024*1024)
	{
		return floor($s/1024/1024/1024)." Go";
	}
}

// Affiche les 4 premières lignes d'un texte

/*
Truc mavchin<BR>chose et companie<BR>1<BR>
2<BR>3<BR>4<BR>
5&gt;<BR>6<BR>
7<BR>8<BR>
9<BR>

**

Truc mavchin<BR>chose et companie<BR>1<BR>
2<BR>3<BR>4<BR>
5&gt;<BR>6<BR>
7<BR>8<BR>
9<BR>


*/

function GetFirstLine($txt,$nb=4)
  {
  	$p=0;
  	$i=0;

	$txt=preg_replace("/<br ?\/?>/i","<br/>",$txt);
	$txt=preg_replace("/<br\/><br\/>/","<br/>",$txt);
	$txt=preg_replace("/<br\/><br\/>/","<br/>",$txt);
	$txt=preg_replace("/\r|\n/i","",$txt);

	while($i<$nb)
	  {
		$p0=strpos($txt,"<br/>",$p);
		if ($p0>0)
		  {
			$p=$p0+1;
		  }
		else
		  {
			$p=strlen($txt);
		  	$i=$nb+1;
		  }
		$i=$i+1;
	  }
	if ($p==strlen($txt))
	  { return $txt; }
	else
	  { return substr($txt,0,$p-1)."<br/>..."; }
}


// Convertie une couleur en RGB
function ConvertColor2RGB($col,$add=0)
{
  	$r=hexdec(substr($col,0,2));
  	$r=($r+$add>255) ? 255 : $r+$add;
  	$g=hexdec(substr($col,2,2));
  	$g=($g+$add>255) ? 255 : $g+$add;
  	$b=hexdec(substr($col,4,2));
  	$b=($b+$add>255) ? 255 : $b+$add;
  	return "rgb($r, $g, $b)";
}



// Affiche une date
function DisplayDate($dte)
{ global $tabLang;
	$d=time()-strtotime($dte);
	$mid=time()-strtotime(date("Y-m-d 23:59:59",time()-3600*24));

	$h=floor($d/3600);
	$m=floor(($d-$h*3600)/60);
	$s=$d-$h*3600-$m*60;

	if (($s<2) && ($m==0) && ($h==0))
	  {
			return $tabLang["core_since"].$s." ".$tabLang["core_second"].$tabLang["core_ago"];
	  }
	else if (($s<60) && ($m==0) && ($h==0))
	  {
			return $tabLang["core_since"].$s." ".$tabLang["core_seconds"].$tabLang["core_ago"];
	  }
	else if (($m<2) && ($h==0))
	  {
			return $tabLang["core_since"]."1 ".$tabLang["core_minute"].$tabLang["core_ago"];
	  }
	else if (($m<60) && ($h==0))
	  {
			return $tabLang["core_since"].$m." ".$tabLang["core_minutes"].$tabLang["core_ago"];
	  }
	else if (($h<2) && ($m==0))
	  {
			return $tabLang["core_since"]."1 ".$tabLang["core_hour"].$tabLang["core_ago"];
	  }
	else if (($h<2) && ($m<2))
	  {
			return $tabLang["core_since"]."1 ".$tabLang["core_hour"]." et 1 ".$tabLang["core_minute"].$tabLang["core_ago"];
	  }
	else if ($h<2)
	  {
			return $tabLang["core_since"]."1 ".$tabLang["core_hour"]." et ".$m." ".$tabLang["core_minutes"].$tabLang["core_ago"];
	  }
	else if (($d<$mid) && ($h<2))
	  {
			return $tabLang["core_since"]."1 ".$tabLang["core_hour"]." et ".$m." ".$tabLang["core_minutes"].$tabLang["core_ago"];
	  }
	else if ($d<$mid)
	  {
			return $tabLang["core_since"].$h." ".$tabLang["core_hours"]." ".$tabLang["core_and"]." ".$m." ".$tabLang["core_minutes"].$tabLang["core_ago"];
	  }
	else if (($d<$mid+3600*34) && ($d>$mid))
	  {
			return $tabLang["core_yesterday"]." ".sql2time($dte,"no");
	  }
	else
	  {
			return $tabLang["core_the"]." ".sql2date($dte,"jour")." ".$tabLang["core_at"]." ".sql2time($dte,"no");
	  }	


}

// Affiche une date SQL avec une couleur
function AffDate($dte)
{
	if ($dte!="0000-00-00")
	{
		$ret=sql2date($dte);
		if (date_diff_txt($dte,date("Y-m-d"))>0)
		{
			$ret="<b class='danger'>".$ret."</b>";
		}
		else if (date_diff_txt($dte,date("Y-m-d"))>-30*24*3600)
		{
			$ret="<b class='warning'>".$ret."</b>";
		}
	}
	else
	{	
		$ret="-";
	}
	return $ret;
}

function TestDate($dte)
{
	// Ex EcheanceDate
	$ret=0;

	if (date_diff_txt(date("Y-m-d"),$dte)<0)
	{
		$ret=2;
	}
	else if (date_diff_txt(date("Y-m-d"),$dte)<30*24*3600)
	{
		$ret=1;
	}
	return $ret;
}


// Affiche un temps en minute en heure:minute
function AffHeures($min){
	$t=$min;
	$h=floor($t/60);
	$m=$t-$h*60;
	$m=substr("00",0,2-strlen($m)).$m;

	$ret=$h."h $m";
	return $ret;
}

// Affiche un téléphone
function AffTelephone($txt)
{
	$number = preg_replace('/[^0-9+]/', '', $txt);

	// Cas 1 : commence par +33
    if (preg_match('/^\+33([1-9][0-9]{8})$/', $number, $matches)) {
        return '+33' . $matches[1];
    }

    // Cas 2 : commence par 0033
    if (preg_match('/^0033([1-9][0-9]{8})$/', $number, $matches)) {
        return '+33' . $matches[1];
    }

    // Cas 3 : format national (0X XX XX XX XX)
    if (preg_match('/^0([1-9][0-9]{8})$/', $number, $matches)) {
        return '+33' . $matches[1];
    }

	return "-";
}


// Génère le fichier des variables
function GenereVariables($tab)
{
	global $sql;

	$ret="";
	$conffile="../static/cache/config/variables.inc.php";

	if (!is_dir("../static/cache/config"))
	{
		mkdir("../static/cache/config");
	}
	if (!file_exists($conffile))
	{
		error_log("Create variable file");
		$ret.="Création du fichier";
		$fd=fopen($conffile,"w");
		fwrite($fd,"<?php\n?>");
		fclose($fd);
	}

	$tab["version"]["valeur"]=time();

	if(is_writable($conffile))
	{
		$fd=fopen($conffile,"w");
		fwrite($fd,"<?php\n");
		foreach($tab as $nom=>$d)
		{
			if (is_array($d))
			{
				foreach($d as $var=>$dd)
				{
					if ($var=="valeur")
					{
						fwrite($fd,"\$MyOpt[\"".$nom."\"]=\"".$dd."\";\n");
						$name1=$nom;
						$name2="";
					}
					else
					{
						fwrite($fd,"\$MyOpt[\"".$nom."\"][\"".$var."\"]=\"".$dd."\";\n");
						$name1=$nom;
						$name2=$var;
					}
					
					$query="SELECT id FROM ".PREFIX_TBL."_config WHERE param='variable' AND name1='".$name1."' AND name2='".$name2."'";
					$res=$sql->QueryRow($query);

					if ( (isset($res["id"])) && ($res["id"]>0) )
					{
						$query="UPDATE ".PREFIX_TBL."_config SET value='".addslashes($dd)."', dte_creat='".now()."' WHERE id='".$res["id"]."'";
						$sql->Update($query);
					}
					else
					{
						$query="INSERT INTO ".PREFIX_TBL."_config SET param='variable', name1='".$name1."', name2='".$name2."', value='".addslashes($dd)."', dte_creat='".now()."'";
						$ret=$sql->Insert($query);
					}
				}
			}
		}
	
		fwrite($fd,"?>\n");
		fclose($fd);
		$ret.="Enregistrement effectué";
	}
	else
	{
		$ret.="Accès refusé. Fichier : ".$conffile;
	}
	return $ret;
}

function GenereFichierVariables($tab)
{
	$ret="";
	$conffile="../config/variables.inc.php";
	$conffile="../static/cache/config/variables.inc.php";
	if (!is_dir("../static/cache/config"))
	{
		mkdir("../static/cache/config");
	}
	if (!file_exists($conffile))
	{
		$ret.="Création du fichier<br />";
		error_log("Create variables file");
		$fd=fopen($conffile,"w");
		fclose($fd);
	}

	$tab["version"]=time();
	if(is_writable($conffile))
	{
		$fd=fopen($conffile,"w");
		fwrite($fd,"<?php\n");
		foreach($tab as $nom=>$d)
		{
			if (is_array($d))
			{
				foreach($d as $var=>$dd)
				{
					fwrite($fd,"\$MyOpt[\"".$nom."\"][\"".$var."\"]=\"".$dd."\";\n");
				}
			}
			else
			{
				fwrite($fd,"\$MyOpt[\"".$nom."\"]=\"".$d."\";\n");
			}
		}
		
		fwrite($fd,"?>\n");
		fclose($fd);
		$ret.="Enregistrement effectué";
	}
	else
	{
		$ret.="Accès refusé. Fichier : ".$conffile;
	}
	return $ret;
}

function UpdateVariables($tab)
{
	$MyOpt=array();
	
	foreach($tab as $nom=>$d)
	{
		if (is_array($d))
		{
			foreach($d as $var=>$dd)
			{
				if ($var=="valeur")
				{
					$MyOpt[$nom]=$dd;
				}
				else
				{
					$MyOpt[$nom][$var]=$dd;
				}
			}
		}
	}
	return $MyOpt;
}

function now()
{
	return date("Y-m-d H:i:s");
}


// Calcul de la distance entre 2 points
function getDistance($lat1, $lon1, $lat2, $lon2, $unit="K") {

  $theta = $lon1 - $lon2;
  $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
  $dist = acos($dist);
  $dist = rad2deg($dist);
  $miles = $dist * 60 * 1.1515;
  $unit = strtoupper($unit);

  if ($unit == "K") {
    return ($miles * 1.609344);
  } else if ($unit == "N") {
      return ($miles * 0.8684);
    } else {
        return $miles;
      }
}

// Calcul du cap pour aller d'un point à un autre
function getBearing($lat1, $lon1, $lat2, $lon2) {
  //difference in longitudinal coordinates
  $dLon = deg2rad($lon2) - deg2rad($lon1);

  //difference in the phi of latitudinal coordinates
  $dPhi = log(tan(deg2rad($lat2) / 2 + pi() / 4) / tan(deg2rad($lat1) / 2 + pi() / 4));

  //we need to recalculate $dLon if it is greater than pi
  if(abs($dLon) > pi()) {
    if($dLon > 0) {
      $dLon = (2 * pi() - $dLon) * -1;
    }
    else {
      $dLon = 2 * pi() + $dLon;
    }
  }
  //return the angle, normalized
  //return (rad2deg(atan2(round($dLon,6), round($dPhi,6))) + 360) % 360;
  return round(rad2deg(atan2($dLon, $dPhi))+360,0) % 360;
}

function getCompassDirection( $bearing )
{
  static $cardinals = array( 'N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW', 'N' );
  return $cardinals[round( $bearing / 45 )];
}


function affInformation($txt,$type)
{
	global $tmpl_prg;

	if ($txt!="")
	{
		$tmpl_prg->assign("msg_infos", $txt);
		$tmpl_prg->assign("msg_type", $type);
		$tmpl_prg->parse("main.aff_infos");
	}
}

function GenereStyle($name)
{
	global $MyOpt,$core_version,$myrev;
	
	if (!is_numeric($MyOpt["version"]))
	{
		$MyOpt["version"]=0;
	}

	$sfile="static/cache/style/".$name.".".$MyOpt["version"].".".$myrev.".".$core_version.".css";
	if (file_exists(APP_ROOT."/".$sfile))
	{
		return $sfile;
	}
	
	if (!is_dir(APP_ROOT."/static/cache/style"))
	{
		mkdir(APP_ROOT."/static/cache/style");
	}

	// Feuille de style framework
	$tmpl_style = new XTemplate (CORE_ROOT."/modules/default/tmpl/".$name.".css");
	foreach($MyOpt["styleColor"] as $n=>$c)
	{
		$tmpl_style->assign($n,$c);
	}
	$tmpl_style->parse("main");
	$s=$tmpl_style->text("main");

	// Feuille de style custom
	if (file_exists(APP_ROOT."/modules/default/tmpl/".$name.".css"))
	{
		$tmpl_style = new XTemplate (APP_ROOT."/modules/default/tmpl/".$name.".css");
		foreach($MyOpt["styleColor"] as $n=>$c)
		{
			$tmpl_style->assign($n,$c);
		}
		$tmpl_style->parse("main");
		$s.="\n\n".$tmpl_style->text("main");
	}
	
	// $s=Purge($s);
	
	$fd=fopen(APP_ROOT."/".$sfile,"w");
	fwrite($fd,$s);
	fclose($fd);
	return $sfile;
}

// Compresse un fichier
function Purge($txt)
{
	$p=array();
	$r=array();
	$p[]="/ [ ]*/";	$r[]=" ";
	$p[]="/:[ ]*/";	$r[]=":";
	$p[]="/;[ ]*/";	$r[]=";";
	$p[]="/{[ ]*/";	$r[]="{";
	$p[]="/\t/";	$r[]="";
	$p[]="/\r/";	$r[]="";
	$p[]="/\n/";	$r[]="";
	
	$txt=preg_replace($p,$r,$txt);

	return $txt;
}

/**
 * Masque une adresse e-mail pour affichage public.
 * 
 * matthieu@les-mnms.net  → ma******@le*******.net
 * jean.dupont@gmail.com  → je********@gm***.com
 * a@b.co                 → a@b.co  (trop court, on garde tel quel)
 */
function maskMail(string $mail): string
{
    if (!str_contains($mail, '@')) return $mail;

    [$local, $domain] = explode('@', $mail, 2);

    $dotPos = strrpos($domain, '.');
    if ($dotPos === false) return $mail;

    $domainName = substr($domain, 0, $dotPos);
    $tld        = substr($domain, $dotPos);      // .net, .com, .fr

    $local      = maskPart($local, 2);
    $domainName = maskPart($domainName, 2);

    return $local . '@' . $domainName . $tld;
}

/**
 * Masque un numéro de téléphone pour affichage public.
 *
 * 0689888666   → 06••••••66
 * 06 89 88 86 66 → 06 •• •• •• 66
 * +33689888666 → +336••••••66
 */
function maskPhone(string $phone): string
{
    $digits = preg_replace('/\D/', '', $phone);
    $len    = strlen($digits);

    if ($len < 6) return $phone;           // trop court, on ne touche pas

    $show = 2;                              // chiffres visibles début / fin
    $maskDigits = str_repeat('•', $len - $show * 2);

    $masked = substr($digits, 0, $show) . $maskDigits . substr($digits, -$show);

    return $masked;
}

/**
 * Masque un fragment en ne gardant que les $keep premiers caractères visibles.
 */
function maskPart(string $str, int $keep): string
{
    $len = mb_strlen($str);
    if ($len <= $keep) return $str;

    return mb_substr($str, 0, $keep) . str_repeat('•', $len - $keep);
}

function initDatabase($sql)
{
	global $tmpl_prg,$MyOpt,$mysqluser;

	// Vérifie si la table config existe
	$q="SHOW TABLES";
	$sql->Query($q);

	$ok=0;
	if ($sql->rows>0)
	{
		for($i=0; $i<$sql->rows; $i++)
		{
			$sql->GetRow($i);
			if ($sql->data["Tables_in_".$db]==PREFIX_TBL."_config")
			{
				$ok=1;
			}
		}
	}

	if ($ok==0)
	{
		$module="modules";
		$tmpl_prg = LoadTemplate("init","default");
		$tmpl_prg->assign("corefolder", $MyOpt["host"]."/".$corefolder);
		$tmpl_prg->assign("rootfolder", $MyOpt["host"]);

		if (($mysqluser=="") || (PREFIX_TBL==""))
		{
			$tmpl_prg->parse("main.configdb");
		}
		else
		{
			$tmpl_prg->parse("main.createdb");
		}

		$tmpl_prg->parse("main");
		echo $tmpl_prg->text("main");
		exit;
	}
	
}

