<?php
	function verifyCredentials($myusr,$mypwd)
	{
		global $sql,$MyOpt;


		$ret["type"]="password";
		$ret["myusr"]=$myusr;
		$ret["status"]=500;
		$ret["uid"]=0;
		$ret["code"]="none";

		$query = "SELECT id,prenom,nom,mail,creds FROM ".PREFIX_TBL."_utilisateurs WHERE ((mail=? AND mail<>'') OR (initiales=? AND initiales<>'')) AND actif='oui' AND virtuel='non'";
		$res = $sql->QueryRowPrep($query,array($myusr,$myusr));

		if ((isset($res["id"])) && ($res["id"]>0) && (password_verify($mypwd,$res["creds"])))
		{
			$ret["status"]=200;
			$ret["code"]="password";
			$ret["uid"]=$res["id"];

			$myid=0;
			if ( (isset($MyOpt["sessionTokenExpire"])) && ($MyOpt["sessionTokenExpire"]>0) )
			{
				$t_expire=($MyOpt["sessionTokenExpire"]>0) ? $MyOpt["sessionTokenExpire"] : 7;
				generateRefreshToken($res["id"],$t_expire);
			}

			$token=generateJWT($res["id"]);
			$s_expire=((isset($MyOpt["sessionExpire"])) && ($MyOpt["sessionExpire"]>0)) ? $MyOpt["sessionExpire"] : 600;
			setcookie('t_session', $token, [
				'expires'  => time() + $s_expire,
				'path'     => '/',
				'httponly'  => true,      // JS n'en a pas besoin non plus
				'secure'   => true,
				'samesite' => 'Lax',     // ← Lax et non Strict, sinon le cookie
			]);                           //   ne part pas quand on arrive d'un
										//   lien externe (ex: email, Google)
			
			$query="UPDATE ".PREFIX_TBL."_utilisateurs SET dte_login='".now()."' WHERE id='".$res["id"]."'";
			$sql->Update($query);

			$ret["message"]="Access granted";
		}

		else
		{
			$ret["status"]=401;
			$ret["code"]="rejected";
			$ret["message"]="Bad password";
		}

		$query="INSERT INTO ".PREFIX_TBL."_login SET username='".$sql->Esc($res["prenom"])." ".$sql->Esc($res["nom"])."',srcip='".getip()."',status='".$ret["code"]."',dte_maj='".now()."',header='".substr($sql->Esc($_SERVER["HTTP_USER_AGENT"]),0,200)."',type='".json_encode($ret)."'";
		$sql->Insert($query);

		return $ret;
	}

	function verifyRefreshToken($token)
	{
		global $sql,$MyOpt;


		$ret["type"]="token";
		$ret["status"]=500;
		$ret["uid"]=0;
		$ret["code"]="none";

		$gl_uid=verifyToken($token,"token",false);

		if ($gl_uid>0)
		{
			$ret["status"]=200;
			$ret["code"]="token";
			$ret["uid"]=$gl_uid;

			if ($MyOpt["sessionTokenExpire"]>0)
			{
				$t_expire=((isset($MyOpt["sessionTokenExpire"])) && ($MyOpt["sessionTokenExpire"]>0)) ? $MyOpt["sessionTokenExpire"] : 7;
				if (generateRefreshToken($ret["uid"],$t_expire))
				{
					verifyToken($token,"token",true);
				}
			}

			$ret["token"]=generateJWT($gl_uid);
			$s_expire=((isset($MyOpt["sessionExpire"])) && ($MyOpt["sessionExpire"]>0)) ? $MyOpt["sessionExpire"] : 600;

			setcookie('t_session', $ret["token"], [
				'expires'  => time() + $s_expire,
				'path'     => '/',
				'httponly'  => true,    // JS n'en a pas besoin non plus
				'secure'   => true,
				'samesite' => 'Lax',    // ← Lax et non Strict, sinon le cookie
			]);                         //   ne part pas quand on arrive d'un
										//   lien externe (ex: email, Google)

			$query="UPDATE ".PREFIX_TBL."_utilisateurs SET dte_login='".now()."' WHERE id=?";
			$sql->UpdatePrep($query,array($ret["uid"]));

			$ret["message"]="Access granted";

			$query = "SELECT prenom,nom FROM ".PREFIX_TBL."_utilisateurs WHERE id=?";
			$res = $sql->QueryRowPrep($query,array($ret["uid"]));
			$username=addslashes($res["prenom"])." ".addslashes($res["nom"]);
		}
		else
		{
			$ret["status"]=401;
			$ret["code"]="rejected";
			$ret["message"]="Bad token";
			$username="unkown";
		}

		$query="INSERT INTO ".PREFIX_TBL."_login SET username='".$sql->Esc($username)."',srcip='".getip()."',status='".$sql->Esc($ret["code"])."',dte_maj='".now()."',header='".substr($sql->Esc($_SERVER["HTTP_USER_AGENT"]),0,200)."',type='".json_encode($ret)."'";
		$sql->Insert($query);

		return $ret;
	}


?>