# Projet symfony -  Gestion des exigences et suivi de projet

## Expression des besoins

L'application demandée consiste en une application de gestion et de suivi des exigences d'un projet.
Les exigences correspondent aux demandes du client et résument de façon formelle le cahier des charges d'un projet.
Les chefs de projet ont besoin d'un outil permettant la saisie, la modification et le suivi des exigences.
Ce suivi devant être réalisé par l'intermédiaire de l'avancement des tâches liées aux exigences, elles même regroupées
en jalons livrables.

Les utilisateurs de l'application devront pouvoir tout d'abord gérer la liste des projets de l'équipe.
Pour chaque projet, ils devront pouvoir enregistrer

- le nom du projet
- leur associer un responsable
- gérer la liste des exigences du projet
  Le projet comporte également un identifiant (UUID), un slug créé à partir du nom, une date de création et une date de
  dernière mise à jour.

Une exigence est simplement une phrase décrivant un besoin précis du client, tel que décrit dans un cahier des charges.
Une exigence peut être du type fonctionnelle ou non fonctionnelle.
Dans ce deuxième cas, les utilisateurs doivent pouvoir en plus spécifier si l'exigence porte sur les données, les
performances, les interfaces utilisateur, la qualité ou les services.
Une exigence comporte également un identifiant (UUID), une date de création et une date de dernière mise à jour.

Le suivi du projet est centré autour des tâches à réaliser. Chaque tâche à :

- un libellé
- une description des opérations à effectuerR
- un responsable
- est associée à une ou plusieurs exigences.

À la création d'une tâche, on doit pouvoir donner une date de début théorique d'exécution de la tâche, une charge en
nombre de jours et, au besoin, une tâche précédente qui doit être terminée avant que celle-ci puisse commencer.
Notez qu'une exigence peut être réalisée par plusieurs tâches, tout comme une tâche peut réaliser plusieurs exigences.
Pour réaliser ce suivi, les tâches peuvent être démarrées (et on enregistre la date de démarrage réelle) et bien entendu
marquées comme "terminées".
Enfin, les tâches sont regroupées dans des jalons qui représentent des livraisons aux clients.
Un ensemble de tâche terminées donne une version livrable du produit, à une date donnée.
Un jalon correspond donc à un ensemble d'exigences complètement réalisées.
Un jalon d'un projet possède donc :

- un libellé
- une date de livraison prévue
- un responsable
- une liste de tâches qui doivent être terminées
- une date de livraison réelle

Ainsi, les utilisateurs peuvent suivre l'avancement des projets de plusieurs manières :

- par projet,
- en fonction des jalons terminés
- jalon par jalon
- en fonction des tâches terminées dans le jalon en cours de développement

Ils peuvent aussi consulter la date théorique calculée de fin d'un jalon ou de fin d'un projet, et les comparer aux
dates prévues.
Enfin, ils peuvent avoir une idée de l'avancement global à l'aide du taux de couverture des exigences.
Les utilisateurs auront à leur disposition une page de résumé avec les avancements et taux de couverture de chaque projet dans lequel il est impliqué ainsi qu'un planning par mois avec les diverses dates distinguées par couleur en fonction de leur type (prévue, réelle, théorique).

Un utilisateur possède :

- un email
- un mot de passe (crypté)
- un nom
- un prénom
  Il possède également un UUID et un moyen de renseigner son mot de passe en clair avant encryptage.
  Il doit se connecter à l'application via une page de login s'il souhaite :
- créer, modifier ou supprimer un projet
- créer, modifier ou supprimer une exigence
- créer, modifier ou supprimer un jalon
- créer, modifier ou supprimer une tâche
- accéder à son tableau de bord

## Contraintes fonctionnelles

- L'avancement d'un jalon, en pourcentage de sa totalité, se calcule comme suit : une tâche non démarrée est considérée
  comme terminée à 0%, une tâche démarrée est terminée à 50% et enfin une tâche peut être terminée à 100%.
- L'avancement d'un projet, en pourcentage de sa totalité, se calcule à l'aide du nombre de jalons terminés, plus l'avancement du jalon en cours.
- La date de fin théorique d'un projet se calcule en fonction de la date de fin théorique du dernier jalon à laquelle on a ajouté ou soustrait le décalage de temps de chaque jalon terminé.
- La date de fin théorique d'un jalon se calcule en fonction de la tâche qui doit se terminer en dernier, en prenant en compte la charge de la tâche et sa date de démarrage réelle ou de sa date de démarrage prévue si elle n'est pas commencée.
~~- Une fois une exigence liée à une tâche, elle ne peut être liée qu'à d'autres tâches du même jalon.~~ (supprimé donc ne pas faire)
- Le taux de couverture des exigences d'un projet, en pourcentage de la totalité du projet, se calcule à l'aide du
  nombre d'exigences complètement réalisées (pour qu'une exigence soit complètement réalisée, il faut que toutes ses
  tâches liées soient terminées).
- L'application sera prête à être traduite dans plusieurs langues
- Les utilisateurs sont créés à l'aide d'une commande console qui permettra soit de saisir l'ensemble des informations
  via des arguments, soit, pour chaque information non renseignée d'être saisie dans l'input de la commande.
- Les responsables seront notifiés par email à chaque fois qu'une tâche, un jalon, un projet lui est assigné ou à chaque fois qu'un de ses élements est terminé.
- Une API doit permettre d'accéder :
    - la liste des projets
    - le détail d'un projet
    - la liste des exigences d'un projet
    - le détail d'une exigence
    - la liste des jalons d'un projet
    - le détail d'un jalon
    - la liste des tâches d'un jalon
    - le détail d'une tâche
- Elle doit également permettre de pouvoir démarrer ou terminer une tâche.

## Contraintes scolaires

- C'est un travail à réaliser individuellement.
- L'ensemble des pages et des endpoints de l'API doit à minima avoir un test "Happy flow".
- Tous les services créés doivent être testés unitairement.
- Le code doit être écrit en anglais et "normé". Vous êtes libre de déterminer la norme mais vous devez vous y tenir.
- Le projet doit contenir un fichier README pour indiquer comment lancer le projet et ses tests.
- Le projet doit être livré soit dans un repository git, soit en zip. Il ne doit en aucun cas contenir les vendors, le
  cache et les logs. S'il s'agit d'un repository, laisser un commentaire ou un fichier texte sur teams avec l'URL du repository. 


Instructions
Une exigence est rattachée à un projet.
Toutes les exigences d'une tâche doivent avoir le même projet.
Toutes les taches d'un jalon doivent être rattachées à des exigences d'un même projet.
