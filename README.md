# 5:7e Festival de Films

## LaBEST Équipe
- **Parfait Wanil**
- **Layla Tamblini**
- **Alexandre Thouin-Peltier**

---

## 1. Analyse des besoins 

### Demande globale
Notre client est à la recherche d'une nouvelle identité de marque ainsi que la conception d'un site web adapté à la présentation de la programmation de leur festival et de la réservation de billets.

### Demandes spécifiques des clients
Le client et ses différentes parties prenantes ont des besoins précis en ce qui concerne la conception du site web du festival. Dans un premier temps, le département des professeurs exige que le projet soit réactif et remis d'ici la dernière journée du module, soit le 26 octobre avant minuit. 

Ensuite, le client a besoin que le site soit bien référencé et ne doit pas être conçue par l'entremise d'un CMS. Il doit aussi permettre à des admins la modification d’une liste d’administrateur et de clients. Les actions possibles seront la modification et la suppression de clients et d’admins, ainsi que la possibilité d’ajouter d’autres membres administratifs. Le tout devra expliquer à l’aide d’un didacticiel expliquant comment avoir accès à la section administrative.

En ce qui concerne le marketing du projet, Google Analytics doit être intégré aux pages du site web avant d'évaluer la quantité de visiteurs. De plus, une des pages doit contenir une carte virtuelle de l’emplacement de l'événement. En amont des demandes administratives précédemment mentionnées, une page d'actualité doit être intégrée et devra être modifiable par les admins.

Comme le projet concerne un festival, une liste contenant un minimum de 3 forfaits doit être définie et détaillée. Chaque forfait doit être réservable par le public à l'aide d'un compte connecté, doit être sauvegardé dans ce même compte et peut être annulé rétroactivement avant la date de l'évènement. Les réservations devront être affichées par date en ordre croissant dans une page administrative accessible par les admin. Ces derniers pourront annuler dans cette zone les réservations des clients si nécessaire.

Les dernières demandes concernent les activités associées au festival. Il faudra s'assurer de la présentation d'une liste d'activités ou d'attractions de manière à ce qu'elle soit plaisante visuellement. Cette liste doit être modifiable par les membres administrateurs, et l'expérience client doit primer sur le référencement de ces pages.

### Demandes additionnelles
Concernant l'identité de marque, il nous est demandé de créer le logo, le nom et la thématique du festival. Le tout devra être présenté et développé par l'entremise d'une maquette d'ici le 26 septembre.

### Public cible
Selon des statiques commissionnées par Telefilm Canada, les tranches d'âges ayant consommer le plus des films au cinéma sont les **18 - 24 ans**, **25 - 34 ans** et **35 - 45 ans** avec le profil masculin qui se démarque particulièrement (1). Nous sommes persuadé que le public cible se trouve dans la tranche d'âge de **25 à 35 ans**, ayant comme intérêt la culture cinématographique et la culture "Geek". Dans ce cadre, le festival est aussi une occasion de se retrouver pour une activité sociale entre amis, malgré l'expérience individuel qu'est de regarder un film. 

> 1. Canadian Movie Consumption : Exploring the Health of Feature Film in Canada, New-York, ERm Research, 72, p.12

---

## 2. Présentation du concept

### Nom du festival fictif : **5:7 Festival de Films**

### Thème
**5:7 Festival de Film** est un événement cinématographique qui se déroule à Montréal. Le nom 5:7 découle directement de sa thématique, qui englobe cinq genres du septième art. L'événement se déroule sur une période de cinq jours, avec les catégories **Action**, **Drame**, **Science-fiction**, **Horreur** et **Comédie**, chacune ayant une journée dédiée.

### Inspiration
Le Canada, et particulièrement le Québec, est reconnu pour sa grande panoplie de festivals uniques. En ce qui concerne l'univers cinématographique, nous trouvons de l'inspiration parmi des événements comme le **Festival Fantasia**, le **Festival SPASM** et le **FCVQ** (Festival de cinéma de la ville de Québec).

### Identité visuelle

#### Le logo 
Le logo du festival s'inspire de la pellicule cinématographique ainsi que du style visuel de la société de production et de distribution de films A24. Dans un premier temps, le logo tire sa forme directement de la pellicule, avec sa silhouette rectangulaire et ses rebords carrés. Par le fait même, ces carrés représentent les cinq genres emblématiques qui seront mis de l'avant durant le festival. La forme rectangulaire du logo, les couleurs ainsi que le côté fluide du 5:7 s'inspirent du logo d'A24, lui conférant une allure professionnelle et créative.

#### La palette de couleurs 
Comme mentionné ultérieurement, le festival regroupe 5 thématiques attribuées à 5 jours différents. De ce fait, chaque genre a une couleur qui lui est propre : comédie en jaune, drame en rose, action en rouge, science-fiction en bleu et horreur en vert. Comme le tout exige une palette de couleurs variée, ces couleurs serviront principalement à accentuer le site et à attirer l'attention du public. Le tout sera équilibré par des couleurs sobres, c'est-à-dire monochromes.

#### Les typographies
Dans le cadre de ce projet, la typographie **Karla** sera la seule utilisée. Grâce à sa lisibilité et sa simplicité, elle se distingue en contrastant avec la grande quantité de couleurs affichées. Ainsi, elle contribue à l'équilibre naturel du festival, mêlant sobriété et créativité.

---

## 3. Choix technologiques 

### Choix des technologies de développement
Pour le développement de ce projet, notre équipe a choisi d'utiliser le framework **Laravel**. **Laravel** offre un processus d'authentification, de routage et de gestion des sessions intuitif qui nous semble être parfaitement adapté aux besoins du client. Pour la partie visuelle, nous avons opté pour la librairie **Tailwind CSS** qui nous permettra d'apporter une touche très moderne au site.

#### Forces
- **Gratuité** : Technologies entièrement gratuites.
- **Rapidité** : Création rapide d'interfaces, augmentant la productivité.
- **Maintenabilité** : Approche modulaire facilitant la maintenance à long terme.
- **Documentation abondante** : Large communauté avec documentation et tutoriels.

#### Faiblesses
- **Pollution visuelle** : Surcharge visuelle dans le code.
- **Gestion de fichiers multiples** : Organisation essentielle en raison du nombre de fichiers générés.

### Choix et organisation des technologies de planification
Pour la planification du projet, nous avons utilisé le logiciel **Adobe XD** pour concevoir le visuel du site. En ce qui concerne la base de données, notre équipe s'est tournée vers **Draw.io** pour créer un schéma et déterminer les ressources nécessaires.

#### Forces
- **Collaboration** : Travail en temps réel et échanges de commentaires.
- **Prototypage** : Prototypage de la page d'accueil et simulation du parcours utilisateur.
- **Gratuité** : Application accessible et gratuite.

#### Faiblesses
- **Logiciel incomplet** : Quelques fonctionnalités manquantes dans Adobe XD.

### Choix et organisation des technologies de gestion
Pour faciliter l'organisation du projet, notre équipe a utilisé le système de gestion de projet **Jira**. Sur cette plateforme, nous avons dressé une liste de toutes les tâches principales à accomplir, chacune comprenant un certain nombre de sous-tâches assignées aux différents membres de l'équipe.

Pour ce qui est du partage de fichiers et de documents, nous avons organisé notre équipe sur **TEAMS** en créant différents dossiers afin de bien séparer chaque fichier par thématique.

#### Forces
- **Personnalisation** : Organisation des tâches adaptée aux besoins du projet.
- **Organisation et accessibilité** : Disponibilité sur plusieurs appareils.

#### Faiblesses
- **Surcharge d'informations** : Jira peut devenir encombré.
- **Complexité** : Courbe d'apprentissage élevée pour les utilisateurs novices.

---

## 4. Présentation de la planification du travail - Synthèse

### Liens
- **Lien vers le logiciel de gestion de projet choisi**: [Jira](https://maiwanpar.atlassian.net/jira/core/projects/LAB/board)

### Portrait global

#### Catégories
Le déroulement de notre projet s'est strcuturé en trois phases principales:

1. **La préparation**: Cette phase comprend les tâches initiales du projet où nous avons rédigé le fichier README. Ce document nous a aidés à établir les bases nécessaires pour l'exécution le projet.
2. **L'exécution**: Les tâches faisant partie de la catégorie d'exécution mènent directement à la création du site web. Ces tâches consistent à matérialiser les concepts définis lors de la préparation.
3. **La clôture**: Pour terminer, la phase de clôture englobe les tâches visant à s'assurer de la qualité et de l'exactitude du travail accompli durant l'exécution.

#### Sous-catégories/Étiquettes
En ce qui concerne les sous-catégories, nous les avons utilisées dans le but de préciser les différents types de tâches. C’est pour cette raison que nous les avons employées dans les étiquettes de Jira. Ainsi, elles permettent de mieux séparer les tâches et de faciliter la navigation au sein de notre outil organisationnel. Voici quelques exemples:

- Design
- Planification
- Programmation
- BDD
- Finalisation
- Marketing
- Solo

### Apport au travail - Synthèse de chaque membre de l’équipe
En débutant ce projet, nous n’avons pas clairement attribué de rôles précis à chacun. Toutefois, la distribution des tâches c’est fait naturellement, établissant des vocations par proxy.

Dans un premier temps, Layla a joué un rôle clé dans le design de l’identité du site en créant le logo et en développant le découpage du site pour ses différentes composantes. Elle est également une source de connaissances techniques, répondant rapidement aux questions de l’équipe.

Alexandre s’est chargé d’établir une analyse stratégique claire du projet en identifiant les besoins du client et en recherchant sur le public cible. Il s’occupe principalement du backend du site, en organisant la base de données et les contrôleurs.

Quant à Wanil, il a démontré un fort intérêt pour l’aspect marketing du festival. Il a pris en charge l’organisation des forfaits et s’occupera de l’intégration de Google Analytics. De plus, il a contribué à la recherche d'inspirations et à l’intégration web frontend.

### Rétroaction globale sur le travail d’équipe
Dans l’ensemble, le projet se déroule très bien. Nous avançons dans la bonne direction à un rythme constant. L’organisation générale du projet nous a probablement pris un peu plus de temps, mais cela nous a permis d’avoir les idées plus claires concernant l’identité du site et nos objectifs. Il est à noter que notre utilisation de Jira n’est pas constante. Nous naviguons bien dans le chaos, ce qui fait que nous le délaissons de temps à autre. Néanmoins, nous tâchons de nous rappeler son existence, ce qui est utile lorsqu'il s'agit de bien visualiser les tâches de chacun et leur accomplissement.

![Moodboard](/public/images/moodboard.png)

---

## 5. Installation du projet

1. Copier/coller le fichier ".env.example"

2. Modifier le nom du fichier pour ".env"
    - Ne pas oublier de modifier le fichier ".env"

3. Ouvrir Xampp

4. Faire les commandes:
    - composer install
    - npm install
    - npm run dev
    - php artisan serve

5. Générer une clé avec la commande:
    - php artisan key:generate

---

## 6. Générer la base de donnée

1. Faire la commande:
    - php artisan migrate:fresh --seed

