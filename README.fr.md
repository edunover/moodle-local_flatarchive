# Flat Archive pour Moodle

[English](README.md) · **Français**

Flat Archive transforme les contenus sélectionnés d’un cours Moodle en une **archive HTML statique** et portable. Extrayez le ZIP généré et ouvrez `index.html` ; les autres fichiers sont dans `resources/`. Le plugin complète les sauvegardes Moodle : ce n’est ni un format de restauration, ni un lecteur permettant de rejouer le cours.

> **Bêta — essais uniquement.** Logiciel fourni en l’état, sans garantie, dans les limites du droit applicable. Utilisez une instance de test et des données fictives ou anonymisées ; effectuez une sauvegarde avant installation et vérifiez les archives produites. Les limitations de responsabilité ne suppriment pas les droits impératifs. [Avertissement complet](docs/BETA_WARNING.md#français).

## Version à tester

**0.3.0-beta.3 — build 2026120203 — Moodle 4.4 à 5.3.**

**[Télécharger le ZIP installable](https://github.com/edunover/moodle-local_flatarchive/releases/download/v0.3.0-beta.3/local_flatarchive-0.3.0-beta.3.zip)** · [Publication et empreintes de contrôle](https://github.com/edunover/moodle-local_flatarchive/releases/tag/v0.3.0-beta.3) · [Guide du testeur](docs/BETA_TESTING.fr.md)

Aucun compte GitHub n’est nécessaire au téléchargement. Utilisez `local_flatarchive-0.3.0-beta.3.zip` dans les fichiers de la publication, et non les archives « Source code » ou un ZIP de `main`. Procédez à la mise à jour avec l’installateur habituel de Moodle, sans désinstaller le plugin.

La bêta.3 comprend les sous-sections natives, les pseudonymes cohérents lorsque Participants est décoché, une finalisation HTML moins consommatrice de mémoire, la libération de la session pendant l’export/le téléchargement et l’affichage du temps de génération. Les correctifs de la bêta.2 sont conservés. L’export reste synchrone et soumis aux limites du serveur ; le contenu des pièces jointes n’est pas automatiquement anonymisé.

Le plugin principal prend en charge les **activités et ressources standard Moodle documentées**. IMS/SCORM et `mod_hvp` sont exclus ; les exporteurs d’activités tierces relèvent des extensions. Le rendu H5P statique a un périmètre documenté. La confirmation avec Compilatio réel reste attendue dans l’[issue #5](https://github.com/edunover/moodle-local_flatarchive/issues/5) ; les rapports et scores Compilatio ne sont pas exportés.

## Documentation et retours

- [README français complet de la version publiée](https://github.com/edunover/moodle-local_flatarchive/blob/v0.3.0-beta.3/README.fr.md)
- [Notes de version FR/EN](docs/RELEASE-0.3.0-beta.3.md)
- [Architecture](docs/ARCHITECTURE.md), [diagrammes UML](docs/UML.md), [dépendances](docs/DEPENDENCIES.md)
- [Politique de sécurité](SECURITY.md#français)
- [Formulaire de retour bêta](https://github.com/edunover/moodle-local_flatarchive/issues/new?template=beta_feedback.yml), ou [christophe@edunover.eu](mailto:christophe@edunover.eu)

Indiquez le build **2026120203**, les versions Moodle/PHP/navigateur, les options testées, le résultat, la durée et la taille du ZIP. Ne publiez pas d’archives réelles, de données personnelles ou de secrets.

Cette branche par défaut sert de point d’entrée au projet et à sa documentation actuelle. **[Le code correspondant à cette publication se trouve au tag v0.3.0-beta.3](https://github.com/edunover/moodle-local_flatarchive/tree/v0.3.0-beta.3)**. Les publications précédentes restent disponibles. Le code du plugin est sous GNU GPL v3 ou ultérieure.
