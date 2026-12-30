<?php
// ---------------------------------------------------------------------------------------------
//   Définitions des roles
// ---------------------------------------------------------------------------------------------

// ---- Liste des roles disponibles
$tabRolesOld=array();
$tabRolesOld["AccesConfiguration"]="admin.access";
$tabRolesOld["AccesConfigVar"]="admin.config.access";
$tabRolesOld["AccesConfigBase"]="admin.base.access";
$tabRolesOld["AccesConfigExport"]="admin.export.access";
$tabRolesOld["AccesConfigGroupes"]="admin.groupes.access";
$tabRolesOld["AccesConfigDonneesUser"]="admin.utildonnees.access";
$tabRolesOld["AccesConfigCrontab"]="admin.crontab.access";
$tabRolesOld["AccesConfigEmails"]="admin.emails.access";

$tabRolesOld["CreeGroupe"]="admin.groupes.create";
$tabRolesOld["ModifGroupe"]="admin.groupes.update";
$tabRolesOld["ModifActualite"]="actualites.actualite.update";
$tabRolesOld["ModifActualiteFavori"]="actualites.favori.update";

$tabRolesOld["SupprimeActualite"]="actualites.actualite.delete";
$tabRolesOld["SupprimeGroupe"]="admin.groupes.delete";

$tabRoles["admin.access"]="Accès au module de configuration";
$tabRoles["admin.config.access"]="Accès à la page de configuration des variables";
$tabRoles["admin.base.access"]="Accès à la page de configuration des variables";
$tabRoles["admin.export.access"]="Autorise l'import/Export de la configuration";
$tabRoles["admin.groupes.access"]="Accès à la page de configuration des groupes";
$tabRoles["admin.groupes.delete"]="Supprimer un groupe";
$tabRoles["admin.utildonnees.access"]="Accès à la page de configuration des données utilisateurs personnalisées";
$tabRoles["admin.utildonnees.delete"]="Supprime une entrée de données utilisateur";
$tabRoles["admin.utildonnees.update"]="Modifier une entrée de données utilisateur";
$tabRoles["admin.crontab.access"]="Accès à la page de gestion des taches planifiées";
$tabRoles["admin.emails.access"]="Accès à la page de gestion des template d'emails";

$tabRoles["admin.groupes.create"]="Créer un nouveau groupe";
$tabRoles["admin.groupes.update"]="Modification d'un groupe (roles et informations)";

$tabRoles["actualites.actualite.update"]="Modifier une actualite";
$tabRoles["actualites.actualite.delete"]="Suppression d'une actualite";
$tabRoles["actualites.favori.update"]="Mettre une actualite en favori";

// ---- Documents
$tabRolesOld["CreeDossier"]="docs.folder.create";
$tabRolesOld["ModifDossier"]="docs.folder.update";
$tabRolesOld["AccesDocuments"]="docs.access";
$tabRolesOld["VisuDocument"]="docs.document.all.read";
$tabRolesOld["VisuUserDocument"]="docs.document.membre.read";
$tabRolesOld["SupprimeDocument"]="docs.document.delete";
$tabRolesOld["VisuLastDocument"]="docs.document.last.read";
$tabRolesOld["ApproveDocument"]="docs.document.approve";


$tabRoles["docs.folder.create"]="Créer un nouveau dossier dans le module document";
$tabRoles["docs.folder.update"]="Modification d'un dossier dans le module document";
$tabRoles["docs.access"]="Accès au module de documents";
$tabRoles["docs.document.all.read"]="Visualisation de tous les documents";
$tabRoles["docs.document.membre.read"]="Visualisation des documents des utilisateurs";
$tabRoles["docs.document.delete"]="Autorisation de supprimer tous les documents";
$tabRoles["docs.document.last.read"]="Visualisation des derniers documents sur la page d'actualité";
$tabRoles["docs.document.approve"]="Approuver un document controlé";


// ---- Users
$tabRolesOld["AccesMembres"]="membres.membre.list";
$tabRolesOld["AccesMembre"]="membres.membre.read";
$tabRolesOld["AccesMembresVirtuel"]="membres.virtuel.read";
$tabRolesOld["CreeUser"]="membres.membre.create";
$tabRolesOld["ModifUser"]="membres.membre.update";
$tabRolesOld["ModifUserAll"]="membres.membre.all.update";
$tabRolesOld["ModifUserInfos"]="membres.infos.update";
$tabRolesOld["ModifUserDonnees"]="membres.donnees.update";
$tabRolesOld["ModifUserPassword"]="membres.password.update";
$tabRolesOld["ModifUserDroits"]="membres.droits.update";
$tabRolesOld["ModifUserVirtuel"]="membres.virtuel.update";
$tabRolesOld["ModifUserGroupe"]="membres.groupe.update";
$tabRolesOld["ModifUserDocument"]="membres.document.update";
$tabRolesOld["ModifUserEcheance"]="membres.echeance.update";
$tabRolesOld["VisuUserEcheance"]="membres.echeance.read";
$tabRolesOld["SupprimeUtilDonnees"]="admin.utildonnees.delete";
$tabRolesOld["ModifUtilDonnees"]="admin.utildonnees.update";
$tabRolesOld["DesactiveUser"]="membres.membre.disable";
$tabRolesOld["ListeUserSupprime"]="membres.deleted.read";
$tabRolesOld["ListeUserDesactive"]="membres.disabled.read";
$tabRolesOld["SupprimeUser"]="membres.membre.delete";


$tabRoles["membres.membre.list"]="Accès à la liste des membres";
$tabRoles["membres.membre.read"]="Accès au détail d'un membre";
$tabRoles["membres.virtuel.read"]="Accès à la liste des membres virtuels";
$tabRoles["membres.membre.create"]="Créer un nouveau membre";
$tabRoles["membres.membre.update"]="Ouvre la modification des informations des utilisateurs";
$tabRoles["membres.membre.all.update"]="Modification de toutes les entrées d'un utilisateur";
$tabRoles["membres.infos.update"]="Modification des informations générales d'un utilisateur";
$tabRoles["membres.donnees.update"]="Modification des données complémentaires des utilisateurs";
$tabRoles["membres.password.update"]="Modifier les mots de passe des utilisateurs";
$tabRoles["membres.droits.update"]="Modifier les droits des utilisateurs";
$tabRoles["membres.virtuel.update"]="Modifier le champs utilisateur virtuel";
$tabRoles["membres.groupe.update"]="Modifier le groupe principal d'un utilisateur";
$tabRoles["membres.document.update"]="Modifier les documents d'un utilisateur";
$tabRoles["membres.echeance.update"]="Modifier les echances d'un utilisateur";
$tabRoles["membres.echeance.read"]="Voir les echances d'un utilisateur";
$tabRoles["membres.membre.disable"]="Désactiver un membre";
$tabRoles["membres.deleted.read"]="Autorise l'affichage des membres supprimés";
$tabRoles["membres.disabled.read"]="Autorise l'affichage des membres désactivés";
$tabRoles["membres.membre.delete"]="Supprimer un membre";



// ---- Améliorations

$tabRolesOld["AccesAmeliorations"]="ameliorations.amelioration.list";
$tabRolesOld["AccesAmelioration"]="ameliorations.amelioration.read";
$tabRolesOld["CreeAmelioration"]="ameliorations.amelioration.create";
$tabRolesOld["CreeAmeliorationCommentaire"]="ameliorations.commentaire.create";
$tabRolesOld["ModifAmelioration"]="ameliorations.amelioration.update";
$tabRolesOld["ModifAmeliorationStatus"]="ameliorations.status.update";
$tabRolesOld["SupprimeAmelioration"]="ameliorations.amelioration.delete";
$tabRolesOld["NotifAmelioration"]="ameliorations.membre.notify";

$tabRoles["ameliorations.amelioration.list"]="Accès à la liste des améliorations";
$tabRoles["ameliorations.amelioration.read"]="Accès aux fiche d'amélioration";
$tabRoles["ameliorations.amelioration.create"]="Créer une fiche d'amélioration";
$tabRoles["ameliorations.commentaire.create"]="Créer une réponse à une amélioration";
$tabRoles["ameliorations.amelioration.update"]="Modifier une fiche d'amélioration";
$tabRoles["ameliorations.status.update"]="Modifier le status d'une amélioration";
$tabRoles["ameliorations.amelioration.delete"]="Supprimer un membre";
$tabRoles["ameliorations.membre.notify"]="Membre à notifier lors de la modification d'une amélioration";


// ---- Echéances
$tabRolesOld["AccesConfigEcheances"]="admin.echeances.access";
$tabRolesOld["NotifEcheance"]="membres.echeance.notify";

$tabRoles["admin.echeances.access"]="Accès à la gestion des échéances";
$tabRoles["membres.echeance.notify"]="Personne à mettre en copie des notifications d'échéance";

?>
