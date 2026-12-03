# Guide de test — Flat Archive 0.3.0-beta.3

> **Bêta — essais uniquement.** Logiciel fourni en l’état, sans garantie, dans les limites du droit applicable. Utilisez une instance de test et des données fictives ou anonymisées ; effectuez une sauvegarde avant installation et vérifiez les archives produites. Les limitations de responsabilité ne suppriment pas les droits impératifs. [FR/EN](BETA_WARNING.md).

[English](BETA_TESTING.en.md) · [README](../README.fr.md)

**Version à tester : 0.3.0-beta.3 — build 2026120203.** Guide révisé le **3 décembre 2026**. Cette bêta ajoute les sous-sections natives, la pseudonymisation des participants, la réduction des allocations mémoire lors de la finalisation HTML, la libération de la session et la durée de génération affichée.

## Préparer votre environnement

Utilisez une instance de test, des comptes fictifs et des données synthétiques ou anonymisées. Conservez une sauvegarde de l’instance avant toute installation ou mise à jour. Notez les versions exactes de Moodle, PHP, du plugin, le thème, le format du cours et les plugins impliqués. Le minimum déclaré est Moodle 4.4 ; la matrice automatisée est détaillée dans le workflow du dépôt.

Téléchargez **[local_flatarchive-0.3.0-beta.3.zip](https://github.com/edunover/moodle-local_flatarchive/releases/download/v0.3.0-beta.3/local_flatarchive-0.3.0-beta.3.zip)** depuis la [publication bêta.3](https://github.com/edunover/moodle-local_flatarchive/releases/tag/v0.3.0-beta.3), et non les archives « Source code ». Aucun compte GitHub n’est nécessaire. Installez le paquet avec l’installateur habituel de Moodle, sans désinstaller le plugin. Le build **2026120203** remplace aussi les versions de test locales bêta.3, fix.1 et fix.2. Vérifiez ce build dans le pied de page d’une nouvelle archive ; une archive antérieure ne change pas après la mise à jour.

Les archives peuvent contenir des données personnelles. Ne joignez jamais une archive réelle, des noms d’étudiants, notes, remises, mots de passe, jetons ou clés de session à une issue publique. Ne publiez pas une archive sur le domaine authentifié de Moodle.

## Parcours spécifiques à la bêta.3

Effectuez les tests ci-dessous avec **0.3.0-beta.3 (2026120203)**, y compris les contrôles des anciens correctifs. Il n’est pas demandé de réinstaller la bêta.2.

Pour chaque identifiant, consignez **Réussi / Échec / Non testé / Non applicable**, avec un motif pour les deux derniers statuts. Une fonction absente de votre version de Moodle est « Non applicable » ; un test non effectué n’est pas validé. Utilisez uniquement des comptes fictifs et des données synthétiques pour ces parcours.

| Identifiant | Parcours | Environnement nécessaire |
|---|---|---|
| [B3-01](#b3-01) | Installation ou mise à jour et contrôle du build | Une instance Moodle de test |
| [B3-02](#b3-02) | Sous-sections : export complet et partiel | Sous-sections natives disponibles et activées |
| [B3-03](#b3-03) | Pseudonymes cohérents dans les résultats | Comptes fictifs avec réponses et notes |
| [B3-04](#b3-04) | Noms dans les textes/fichiers et anonymat natif | Réponse signée et pièce jointe fictives |
| [B3-05](#b3-05) | Cours volumineux et complétude des rapports | Jeu de données synthétique, idéalement 1 001 participants |
| [B3-06](#b3-06) | Navigation pendant l’export et le téléchargement | Export assez long, deux onglets de la même session |
| [B3-07](#b3-07) | Taille, durée et changement de langue | Export terminé ; langues FR/EN si installées |
| [B3-08](#b3-08) | Téléchargements répétés, session et expiration | Deux sessions distinctes ; suivi après une heure |
| [B3-09](#b3-09) | Consultation hors ligne du résultat | ZIP extrait intégralement |

<a id="b3-01"></a>
### B3-01 — Installer et identifier la version testée

1. Notez la version actuelle du plugin et le style CSS enregistré, puis installez le ZIP officiel de la bêta.3 sur votre instance de test. Pour une mise à jour depuis la bêta.2 ou un build préparatoire, ne désinstallez pas le plugin.
2. Terminez la mise à jour Moodle et ouvrez Flat Archive depuis un cours accessible.
3. Générez une petite archive avec une Page native et Paramètres, puis vérifiez son pied de page.

**Résultat attendu :** installation terminée, cours et CSS conservés, accès au plugin ; le pied de page de la nouvelle archive indique **0.3.0-beta.3 (2026120203)** et la maturité Bêta. Une archive créée avant la mise à jour conserve son ancien pied de page.

**À transmettre :** installation neuve ou mise à jour, version de départ, build constaté et résultat.

<a id="b3-02"></a>
### B3-02 — Sélectionner les sous-sections natives

**Préparation :** une activité avant et après une sous-section contenant deux activités natives. Si les sous-sections natives ne sont pas disponibles, indiquez « Non applicable » sans installer de plugin tiers pour ce test.

1. Dans la sélection Flat Archive, cochez la sous-section entière et les activités voisines, puis exportez.
2. Recommencez en ne sélectionnant qu’une activité de cette sous-section.
3. Répétez avec Paramètres activé puis désactivé ; ouvrez les liens produits dans chaque archive.

**Résultat attendu :** l’ordre du cours est conservé, chaque activité choisie apparaît une seule fois, les activités exclues n’apparaissent pas et les liens ouvrent le bon contenu. Désactiver Paramètres exclut les pages de paramètres du cours, des sections et des activités. Les droits d’accès restent applicables.

**À transmettre :** version Moodle, format de cours, sélection exacte et éventuels doublons, omissions ou liens cassés.

<a id="b3-03"></a>
### B3-03 — Vérifier les pseudonymes entre activités et rapports

**Préparation :** deux comptes fictifs ayant des réponses identifiables dans un Devoir, un Sondage et un Test, avec des notes. Utilisez un compte exportateur autorisé à consulter ces résultats et les participants.

1. Sélectionnez ces activités et les options Notes/Rapports, en décochant Participants.
2. Repérez la réponse du même compte fictif dans les trois activités et le carnet de notes.
3. Recommencez en cochant Participants. Dans un essai complémentaire, donnez le même nom complet aux deux comptes pour tester les homonymes dans les résultats attribués à chaque utilisateur.

**Résultat attendu :** sans Participants, sa page et son lien sont absents ; les identités des résultats utilisent des noms de type `flatarchive_anon_0001`. Une personne conserve le même pseudonyme **dans une archive**, et deux comptes homonymes ont des pseudonymes distincts dans leurs résultats. Avec Participants, les noms consultables selon les droits Moodle sont présents. Les pseudonymes ne sont pas tenus de rester identiques entre deux exports distincts ; leur numéro n’est pas l’identifiant Moodle.

**À transmettre :** activités et rapports vérifiés, options sélectionnées, cohérence des pseudonymes ; uniquement des exemples fictifs.

<a id="b3-04"></a>
### B3-04 — Vérifier les mentions, les fichiers et l’anonymat existant

1. Placez le nom complet d’un participant fictif dans une réponse et dans le nom d’une pièce jointe, puis exportez avec Participants décoché.
2. Vérifiez le remplacement de cette mention dans la page générée et du nom du fichier dans l’archive ; ouvrez la pièce jointe depuis le lien exporté.
3. Si vous disposez d’un Feedback anonyme et d’un Devoir en correction anonyme, exportez-les avec et sans Participants. Comparez au contenu autorisé pour le même compte dans Moodle.

**Résultat attendu :** les noms complets reconnus sont remplacés et les liens vers les fichiers renommés fonctionnent. Pour une mention libre commune à deux homonymes, le plugin ne doit pas l’attribuer arbitrairement au pseudonyme de l’un d’eux. Les protections natives d’anonymat restent respectées selon les droits du compte exportateur.

**Limite à contrôler :** le contenu interne des pièces jointes reste inchangé. Signatures abrégées, adresses et autres indices peuvent subsister ; ce réglage ne garantit pas une anonymisation complète avant diffusion.

<a id="b3-05"></a>
### B3-05 — Exporter un cours volumineux sans perdre les dernières lignes

**Préparation :** un cours de test avec de nombreux comptes synthétiques, idéalement 1 001, et des résultats enregistrés. Notez le nombre réel de participants et le nombre de résultats accessibles avec votre rôle et vos groupes. Un volume inférieur reste utile : indiquez-le.

1. Exportez uniquement Paramètres, sans activité, pour établir un point de comparaison.
2. Exportez uniquement Participants, toujours sans activité.
3. Ajoutez progressivement Notes, Rapports et des activités avec des résultats, puis refaites un export avec Participants décoché pour vérifier aussi le mode pseudonyme.
4. Dans les archives, comparez les effectifs et résultats avec le périmètre Moodle autorisé. Vérifiez explicitement le dernier participant et les dernières lignes de chaque grand rapport, ainsi que leurs liens.

**Résultat attendu :** une archive complète est produite dans les ressources disponibles ; aucun résultat n’est silencieusement tronqué. Les effectifs peuvent différer entre l’annuaire Participants et les rapports selon les inscriptions actives, les groupes et les droits : comparez chaque page à son propre périmètre.

**À transmettre :** nombre de participants, activités/résultats, options, durée, taille ZIP, versions Moodle/PHP et limites de mémoire/temps si connues. En cas d’échec, indiquez l’étape exacte et l’erreur nettoyée. Le plugin demande les ressources supplémentaires Moodle et 300 secondes ; cela ne supprime pas les limites de l’hébergeur ni ne garantit tous les volumes.

<a id="b3-06"></a>
### B3-06 — Continuer à naviguer dans la même session

1. Ouvrez deux onglets Moodle du même navigateur et du même compte, dans **la même session habituelle**. Vérifiez que le tableau de bord répond avant le test.
2. Dans le premier onglet, lancez l’export long de B3-05. Pendant sa génération, ouvrez le tableau de bord ou un autre cours dans le second onglet.
3. Après génération, recommencez pendant le téléchargement d’un ZIP assez volumineux pour observer le transfert.

**Résultat attendu :** le second onglet n’attend plus la fin de la génération ou du téléchargement pour répondre à cause du verrou de session Flat Archive. Une charge serveur importante peut encore ralentir les pages. Un export instantané ne permet pas de conclure : indiquez « Non testé » pour la concurrence.

**À transmettre :** navigation pendant génération et pendant transfert évaluées séparément, temps d’attente observé et fin éventuelle de l’attente exactement au moment où l’export se termine. Si le site ralentit, comparez aussi avec une session privée ou un autre compte pour distinguer verrou de session et charge générale.

<a id="b3-07"></a>
### B3-07 — Afficher et conserver le temps de génération

1. Générez une archive et notez approximativement le temps écoulé jusqu’à la confirmation, sans inclure le transfert du ZIP.
2. Sur « Archive générée », relevez la taille et le **temps de génération** du message de succès. Le titre principal doit rester court ; le temps est dans le message.
3. Actualisez la page, changez sa langue en français/anglais si ces langues sont installées, puis téléchargez de nouveau le ZIP.

**Résultat attendu :** taille et durée sont affichées. La durée correspond à la génération et à la compression, pas à l’attente sur la page ni au temps de téléchargement. Elle est arrondie à la seconde supérieure et peut différer du chronométrage du navigateur à cause des étapes réseau. Après actualisation/changement de langue, la même durée et le même ZIP sont conservés ; seuls les libellés et la présentation de la durée changent. La langue du contenu déjà archivé reste celle de l’export.

**À transmettre :** message affiché avant/après, durée approximative mesurée et éventuel problème de langue ou de nouvelle génération.

<a id="b3-08"></a>
### B3-08 — Conserver les protections du téléchargement

1. Téléchargez deux fois la même archive dans l’heure suivant la fin de génération et depuis la même session. Comparez les fichiers (empreinte SHA-256 si vous disposez d’un outil).
2. Dans une fenêtre privée, authentifiez-vous séparément avec le même compte, puis ouvrez le lien de confirmation de cette archive. Ne publiez pas ce lien dans votre retour.
3. Dans la session d’origine, réessayez après plus d’une heure suivant la fin de génération, sans relancer d’export. Cette étape peut être vérifiée plus tard et doit être indiquée séparément.

**Résultat attendu :** les téléchargements autorisés donnent le même ZIP ; une autre session ne peut pas récupérer l’archive, même avec le même compte. Après expiration, l’ancien lien est refusé. Actualiser, changer de langue ou télécharger ne prolonge pas l’échéance. L’expiration de l’accès n’implique pas l’effacement immédiat du fichier temporaire sur le serveur.

<a id="b3-09"></a>
### B3-09 — Consulter le résultat hors ligne

1. Extrayez entièrement une archive des parcours précédents, puis coupez la connexion et ouvrez `index.html`.
2. Parcourez les sous-sections exportées, activités, paramètres, notes et rapports choisis ; vérifiez les retours à l’index.
3. Ouvrez les images et pièces jointes locales, notamment celles renommées en mode pseudonyme. Vérifiez le style institutionnel et quelques formules courantes si le cours en contient.

**Résultat attendu :** seuls `index.html` et `resources/` sont à la racine ; les pages, styles et fichiers locaux fonctionnent sans Moodle. Le contenu reste statique et les activités ne sont pas rejouables. Les destinations externes et médias distants peuvent nécessiter Internet. Une chaîne de traduction en doubles crochets ou un lien local cassé est à signaler.

## Non-régression à vérifier avec la bêta.3

Ces cas proviennent de signalements antérieurs, mais **tous se testent avec le build 2026120203**. Ils ne constituent pas un parcours d’installation de la bêta.2.

| Cas | Manipulation sur la bêta.3 | Résultat attendu |
|---|---|---|
| R-01 — Leçon, #1 | Exportez une Leçon sans description, avec puis sans Paramètres. Réutilisez un jeu de reproduction avec description `NULL` si disponible, sans modifier directement une base de production. | Aucun échec lié à une description vide ou `NULL`. |
| R-02 — Restrictions, #2 | Exportez les paramètres de sections et activités ayant plusieurs conditions ET/OU. | Conditions lisibles et regroupements conservés, sans exception de type. |
| R-03 — Base de données, #3 | Exportez une activité vide puis avec fiches, avec modèles de liste/fiche et CSS vides ; réutilisez le cas `NULL` si disponible. Répétez avec/sans Paramètres. | Export terminé ; affichage de secours lisible et liens locaux fonctionnels. |
| R-04 — Catégories, #4 | Exportez les paramètres d’un cours placé dans des catégories imbriquées. | Chemin complet de la racine à la catégorie du cours. |
| R-05 — Composition/Compilatio, #5 | Sur un site déjà équipé de Compilatio, exportez un Test avec une Composition, une réponse et une pièce jointe, Compilatio activé. Sans cette configuration, marquez le cas Compilatio « Non applicable » et vérifiez la Composition native. | Pas d’erreur sur l’identifiant d’utilisation 0 ; réponses, fichiers et commentaires autorisés conservés ; réglages Compilatio inchangés. Ses rapports/scores ne sont pas exportés. |
| R-06 — LaTeX, #6 | Exportez les formules en ligne/en bloc d’une Page, d’une zone Texte et média et d’une description, avec/sans Paramètres ; ouvrez hors ligne. | Notations prises en charge en MathML statique ; source complète et avertissement pour les autres. Voir le [périmètre mathématique](MATH.md). |

**État des validations :** les pseudonymes et l’export de 1 001 participants sur Moodle 5.3 ont été confirmés manuellement avec le correctif préparatoire. La navigation concurrente et la durée affichée restent à confirmer sur les sites des testeurs avec le build publié. Les tests automatisés réussis ne remplacent pas ces essais terrain. La validation avec Compilatio réel reste attendue dans l’[issue #5](https://github.com/edunover/moodle-local_flatarchive/issues/5) ; les tests automatisés simulent cette intégration. Les retours sur les formules originales sont bienvenus dans l’[issue #6](https://github.com/edunover/moodle-local_flatarchive/issues/6).

## Vérifications générales complémentaires

Ces contrôles complètent les parcours B3-01 à B3-09. Utilisez les mêmes statuts et indiquez les types d’activités effectivement vérifiés.

| Cas | Manipulation | Résultat attendu |
|---|---|---|
| Installation neuve | Installez le ZIP via l’installateur Moodle sur une instance sans Flat Archive. | Installation terminée, version 0.3.0-beta.3, accès à Flat Archive et aux paramètres du plugin. |
| Mise à jour | Sur une autre instance de test ou une copie, mettez à jour depuis la bêta.2 ou une bêta.3 préparatoire ; vérifiez aussi la bêta.1 ou un build beta.1+fix ; conservez aussi le cas de mise à jour depuis 0.2.0 si pertinent. | Cours préservés, CSS enregistré conservé, mise à jour terminée. |
| Paramètres | Ouvrez Administration du site → Plugins → Plugins locaux → Flat archive, ou le lien administrateur de la page de sélection. | Page accessible ; certains écrans de liste des plugins locaux ne proposent pas ce lien. |
| Styles | Choisissez chacun des trois modèles, puis Aucun ; modifiez et enregistrez le CSS. Rouvrez la page. | Le choix remplit le champ ; les modifications enregistrées sont conservées ; le style s’applique aux nouvelles archives. |
| Sélection | Sélectionnez quelques activités, puis utilisez Tout sélectionner/Tout désélectionner. | Activités non prises en charge désactivées ; options du cours également sélectionnables. |
| Options du cours | Exportez avec et sans Paramètres, Participants, Notes et Rapports ; faites aussi un export limité au cours. | Les pages correspondent aux choix et aux droits. Décocher Paramètres exclut ceux du cours, des sections et des activités. |
| Sections | Utilisez une section vide, cachée, avec description et image, puis avec restriction d’accès. | Paramètres des sections accessibles, médias locaux, badges et liens de retour corrects. |
| Contenus | Essayez les modules présents dans votre cours, avec fichiers, images, liens et caractères accentués. | Contenus consultables ; limites propres à chaque module conformes au README. |
| Rapports | Comparez les données exportées avec celles accessibles dans Moodle sous le même compte. | Rapports du cours et d’activité séparés ; anonymat, groupes et restrictions de notes respectés. |
| Rôles | Répétez avec un enseignant éditeur et un compte aux droits réduits, pas seulement un administrateur. | Les droits effectifs déterminent les éléments accessibles ; un compte sans droit d’archivage est refusé. |
| Téléchargement | Cliquez deux fois sur Télécharger dans l’heure, puis changez la langue de la confirmation. | Même ZIP disponible, pas de nouvelle génération ni d’erreur liée au second téléchargement. |
| Expiration | Réessayez après une heure, ou depuis une autre session de test. | L’ancien lien n’autorise pas le téléchargement hors de sa session ou de sa période de validité. |
| Consultation hors ligne | Extrayez tout le ZIP, coupez la connexion et ouvrez index.html dans votre navigateur. | Pages, CSS et médias locaux accessibles ; seuls index.html et resources/ sont à la racine. Les liens externes ne sont pas garantis hors ligne. |
| Navigation | Parcourez index, activités, paramètres, rapports et pages imbriquées. | Liens internes et retours fonctionnels, aucune chaîne de traduction sous forme de doubles crochets. |
| Pied de page | Consultez plusieurs types de pages. | Version, build et maturité Bêta affichés dans la langue d’export. |
| Volume | Exportez progressivement des cours plus volumineux sur l’instance de test. | Notez durée, taille ZIP et éventuel message d’erreur ; aucune durée ou taille maximale n’est garantie. |

## Limites connues

- Archive de consultation, pas une sauvegarde restaurable ni un lecteur d’activités interactives. Les notes ne sont pas recalculées.
- IMS/SCORM et `mod_hvp` exclus. H5P natif : Course Presentation, Interactive Video, Question Set, Drag and Drop, Drag the Words, avec les éléments imbriqués pris en charge.
- Génération synchrone : les limites de mémoire, temps et stockage du serveur peuvent affecter les gros cours.
- Les exports autorisés demandent à Moodle sa mémoire supplémentaire (`MEMORY_EXTRA`) et un délai de 300 secondes. Les limites imposées par l’administration et l’hébergeur restent applicables. Les parcours HTML de finalisation traitent les nœuds progressivement pour éviter les listes complètes en mémoire. Les documents eux-mêmes sont encore chargés en mémoire ; un très gros rapport peut donc dépasser les ressources disponibles.
- La session du navigateur est libérée avant la génération et le transfert du ZIP : les autres onglets de la même session peuvent continuer à fonctionner. L’autorisation de téléchargement est réservée avant ce déverrouillage ; le ZIP devient disponible uniquement après sa génération complète, pendant une heure. Cela ne supprime pas la charge CPU, mémoire ou base de données du serveur.
- Paramètres documentaires sélectionnés ; options spécifiques aux formats de cours tiers exclues.
- Liens et médias externes restent dépendants de leurs fournisseurs. Les pièces jointes originales ne sont pas désinfectées.
- La maturité Bêta n’est pas une garantie de conformité réglementaire, de conservation à durée illimitée ou d’absence de vulnérabilités. Consultez [SECURITY.md](../SECURITY.md).

## Transmettre un retour

Ouvrez le [formulaire de retour bêta](https://github.com/edunover/moodle-local_flatarchive/issues/new?template=beta_feedback.yml) et remplissez les champs. Un compte GitHub est nécessaire. Le formulaire est aussi accessible depuis Issues → New issue → Beta feedback / Retour bêta. Le modèle ci-dessous reste disponible pour préparer votre retour.

```text
Version/build du plugin :
Moodle / PHP / navigateur :
Thème / format de cours / plugins concernés :
Rôle et droits particuliers (sans identifiant personnel) :
Identifiant du parcours (B3-01 à B3-09 ou R-01 à R-06) :
Statut (Réussi / Échec / Non testé / Non applicable) et motif :
Options Paramètres / Participants / Notes / Rapports :
Étapes de reproduction avec données fictives :
Résultat attendu :
Résultat obtenu :
Durée affichée / durée approximative observée / taille ZIP :
Nombre de participants / activités / résultats / périmètre de groupes :
B3-06 : navigation pendant génération / pendant téléchargement :
Message d’erreur nettoyé des données personnelles et secrets :
```

Un retour réussi est utile : indiquez également les types d’activités effectivement testés. Pour une vulnérabilité, suivez le canal privé décrit dans SECURITY.md ; ne publiez pas les détails d’exploitation dans une issue publique.
