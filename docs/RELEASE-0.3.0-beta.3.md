[Français](#français) / [English](#english)

# Flat Archive 0.3.0-beta.3

## Français

Build **2026120203** · Moodle **4.4 à 5.3** · Maturité **BÊTA**

> **Bêta — essais uniquement.** Logiciel fourni en l’état, sans garantie, dans les limites du droit applicable. Utilisez une instance de test et des données fictives ou anonymisées ; effectuez une sauvegarde avant installation et vérifiez les archives produites. Les limitations de responsabilité ne suppriment pas les droits impératifs. [Avertissement complet](https://github.com/edunover/moodle-local_flatarchive/blob/v0.3.0-beta.3/docs/BETA_WARNING.md#français).

### Télécharger et installer

Installez **[local_flatarchive-0.3.0-beta.3.zip](https://github.com/edunover/moodle-local_flatarchive/releases/download/v0.3.0-beta.3/local_flatarchive-0.3.0-beta.3.zip)** (liens également en bas de page), et non les archives automatiques « Source code ». Aucun compte GitHub n’est nécessaire. Le fichier `SHA256SUMS.txt` permet de vérifier l’intégrité du ZIP ; il ne constitue pas une signature numérique.

Utilisez l’installateur habituel de Moodle, sans désinstaller le plugin. Cette version remplace la bêta.2 et les builds préparatoires de la bêta.3, fix.1 et fix.2. Vérifiez **0.3.0-beta.3 (2026120203)** dans le pied de page d’une nouvelle archive. Les archives déjà générées restent inchangées. Les releases précédentes restent disponibles.

### Évolutions incluses

- **Sous-sections natives :** sélection d’une sous-section entière ou de certaines activités, avec conservation de l’ordre du cours lorsque cette fonction existe dans Moodle.
- **Participants :** décocher Participants remplace les noms reconnus par des pseudonymes propres à l’archive, cohérents entre activités, notes et rapports. Les protections natives des activités anonymes sont conservées. Le contenu interne des pièces jointes et les autres indices d’identification restent à contrôler avant partage.
- **Grands cours :** parcours progressif des nœuds HTML pour limiter les allocations lors de la finalisation. L’export autorisé demande à Moodle sa mémoire supplémentaire et un délai de 300 secondes, sous réserve des limites administrateur/hébergeur. Ce n’est pas une garantie de taille illimitée.
- **Session :** libération du verrou avant la génération et le transfert du ZIP pour permettre de naviguer dans d’autres onglets de la même session. Le téléchargement reste réservé à l’utilisateur et à sa session, pendant une heure après la génération complète. L’export reste synchrone et consomme des ressources serveur.
- **Durée :** la confirmation affiche la taille et le temps de génération. La durée reste identique après actualisation ou changement de langue ; le ZIP n’est pas régénéré.

Les [correctifs de la bêta.2](https://github.com/edunover/moodle-local_flatarchive/blob/v0.3.0-beta.3/docs/RELEASE-0.3.0-beta.2.md) sont conservés : Leçon et Base de données avec champs `NULL`, restrictions multiples, catégories complètes, questions Composition sans appels antiplagiat et LaTeX courant converti en MathML statique.

### Tests attendus

Suivez le **[guide du testeur FR à jour](https://github.com/edunover/moodle-local_flatarchive/blob/main/docs/BETA_TESTING.fr.md)**. Révision du 3 décembre 2026 : neuf parcours **B3-01 à B3-09** avec préparation, étapes et résultats attendus — installation, sous-sections, pseudonymes, mentions/fichiers, grands cours, session, durée, téléchargement et consultation hors ligne. Les anciens correctifs sont vérifiés en non-régression avec la bêta.3.

L’export d’un cours de **1 001 participants sur Moodle 5.3** et les pseudonymes ont été validés manuellement avec le correctif préparatoire. Le déverrouillage de session et l’affichage du temps restent à confirmer sur les sites des testeurs avec ce build. La CI utilise Moodle Plugin CI, PHPUnit sur 16 combinaisons Moodle/PHP, `moodle-extra` et les contrôles JavaScript/paquet. Les résultats exacts sont disponibles dans les [exécutions GitHub](https://github.com/edunover/moodle-local_flatarchive/actions/workflows/tests.yml).

**Compilatio :** la validation réelle de l’[issue #5](https://github.com/edunover/moodle-local_flatarchive/issues/5) reste attendue. Les tests automatisés simulent cette intégration. Les rapports et scores Compilatio ne sont pas exportés. Les retours sur les formules LaTeX originales restent bienvenus.

Le plugin principal couvre les activités et ressources standard documentées. IMS/SCORM et `mod_hvp` restent exclus ; les plugins tiers relèvent des extensions.

### Transmettre un retour

Utilisez le [formulaire GitHub](https://github.com/edunover/moodle-local_flatarchive/issues/new?template=beta_feedback.yml) ou [christophe@edunover.eu](mailto:christophe@edunover.eu). Indiquez **2026120203**, Moodle/PHP/navigateur, les cas et options testés, le résultat, le nombre de participants, le temps et la taille du ZIP. Ne publiez pas de données personnelles, archives réelles ou secrets. Pour une vulnérabilité, utilisez le canal privé de la [politique de sécurité](https://github.com/edunover/moodle-local_flatarchive/blob/v0.3.0-beta.3/SECURITY.md#français).

---

## English

Build **2026120203** · Moodle **4.4–5.3** · Maturity **BETA**

> **Beta — testing only.** Provided as is, without warranty to the extent permitted by applicable law. Use a test instance and synthetic or anonymised data; back up before installation and verify generated archives. Liability limitations do not exclude mandatory legal rights. [Full warning](https://github.com/edunover/moodle-local_flatarchive/blob/v0.3.0-beta.3/docs/BETA_WARNING.md#english).

### Download and install

Install **[local_flatarchive-0.3.0-beta.3.zip](https://github.com/edunover/moodle-local_flatarchive/releases/download/v0.3.0-beta.3/local_flatarchive-0.3.0-beta.3.zip)** (also linked at the bottom), not the automatic “Source code” archives. No GitHub account is needed. `SHA256SUMS.txt` verifies ZIP integrity; it is not a digital signature.

Use Moodle’s standard plugin installer without uninstalling the plugin. This release supersedes beta.2 and preparatory beta.3, fix.1 and fix.2 builds. Check **0.3.0-beta.3 (2026120203)** in the footer of a new archive. Previously generated archives are unchanged. Earlier releases remain available.

### Included changes

- **Native subsections:** select a whole subsection or individual activities while preserving course order, on Moodle versions that provide this feature.
- **Participants:** clearing Participants replaces recognised names with archive-local pseudonyms, consistent across activities, grades and reports. Native anonymous-activity protections remain in place. Review attachment contents and other identifying clues before sharing.
- **Large courses:** incremental HTML node traversal reduces finalisation allocations. Authorised exports request Moodle’s extra memory allowance and 300 seconds, subject to administrator/hosting limits. This does not guarantee unlimited export sizes.
- **Session:** release the session lock before generation and ZIP transfer so other tabs in the same session can continue browsing. Downloads remain tied to the user and session for one hour after completed generation. Export is still synchronous and consumes server resources.
- **Duration:** confirmation displays ZIP size and generation time. Refreshing or changing language preserves the recorded duration and ZIP.

All [beta.2 corrections](https://github.com/edunover/moodle-local_flatarchive/blob/v0.3.0-beta.3/docs/RELEASE-0.3.0-beta.2.md) are retained: `NULL` Lesson/Database fields, multiple restrictions, complete category paths, Essay rendering without plagiarism callbacks and common LaTeX converted to static MathML.

### Requested checks

Follow the **[current English tester guide](https://github.com/edunover/moodle-local_flatarchive/blob/main/docs/BETA_TESTING.en.md)**. 3 December 2026 revision: nine journeys **B3-01 to B3-09**, with setup, steps and expected results — installation, subsections, pseudonyms, mentions/files, large courses, session, duration, downloads and offline viewing. Earlier fixes are regression-tested on beta.3.

Export of a course with **1,001 participants on Moodle 5.3** and participant pseudonyms were manually validated using the preparatory fix. Session unlocking and duration display still need confirmation on testers’ sites with this build. CI uses Moodle Plugin CI, PHPUnit across 16 Moodle/PHP combinations, `moodle-extra` and JavaScript/package checks. Exact results are available in [GitHub runs](https://github.com/edunover/moodle-local_flatarchive/actions/workflows/tests.yml).

**Compilatio:** real-site validation of [issue #5](https://github.com/edunover/moodle-local_flatarchive/issues/5) remains pending. Automated tests simulate this integration. Compilatio reports/scores are not exported. Feedback on the original LaTeX formulas remains welcome.

The core plugin covers documented standard Moodle activities/resources. IMS/SCORM and `mod_hvp` remain excluded; third-party plugins belong in extensions.

### Feedback

Use the [GitHub feedback form](https://github.com/edunover/moodle-local_flatarchive/issues/new?template=beta_feedback.yml) or [christophe@edunover.eu](mailto:christophe@edunover.eu). Include **2026120203**, Moodle/PHP/browser, tested cases/options, outcome, participant count, duration and ZIP size. Never publish personal data, real archives or secrets. Report vulnerabilities through the private channel in the [security policy](https://github.com/edunover/moodle-local_flatarchive/blob/v0.3.0-beta.3/SECURITY.md#english).
